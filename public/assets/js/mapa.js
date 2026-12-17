/* OpenWay - mapa do campus: zoom, filtros, detalhes e caminho passo a passo. */
(function () {
    'use strict';

    var svg = document.getElementById('mapa-svg');
    var quadro = document.getElementById('mapa-quadro');
    var brutos = document.getElementById('mapa-dados');
    if (!svg || !quadro || !brutos) { return; }

    var D;
    try { D = JSON.parse(brutos.textContent); } catch (e) { return; }

    // O mapa só fica transparente durante sua inicialização.
    quadro.classList.add('mapa-inicializando');

    function revelarMapa() {
        quadro.classList.remove('mapa-inicializando');
        quadro.classList.add('mapa-pronto');
    }

    // Se ocorrer um erro durante a inicialização, não deixa o mapa escondido.
    window.addEventListener('error', revelarMapa, { once: true });

    var NS = 'http://www.w3.org/2000/svg';
    var W = D.largura, H = D.altura;
    var MIN_W = 320;                                 // zoom máximo (largura visível, em unidades)
    var view = { cx: W / 2, cy: H / 2, w: W };
    var pontosEl = Array.prototype.slice.call(svg.querySelectorAll('.pt'));
    var rotulosEl = Array.prototype.slice.call(svg.querySelectorAll('.rot'));
    var camadaCaminhos = document.getElementById('camada-caminhos');
    var camadaRota = document.getElementById('camada-rota');
    var camadaExtremos = document.getElementById('camada-extremos');
    var rotaAtual = null;                            // { nos: [...], extremos }
    var selecionado = null;
    var agendado = false;
    var movimentoReduzido = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Entrada dos pins: ordena pela coordenada X para começar à esquerda.
    function animarPontos() {
        if (movimentoReduzido) { return; }

        var ordenados = pontosEl.slice().sort(function (a, b) {
            return Number(a.dataset.x) - Number(b.dataset.x);
        });

        ordenados.forEach(function (g, i) {
            var visual = g.querySelector('.pt-visual');
            if (!visual || typeof visual.animate !== 'function') { return; }

            visual.animate([
                { opacity: 0, transform: 'translateY(-24px) scale(0.94)' },
                { opacity: 1, transform: 'translateY(0) scale(1)' }
            ], {
                duration: 560,
                delay: i * 42,
                easing: 'cubic-bezier(0.2, 0.75, 0.25, 1)',
                fill: 'both'
            });
        });
    }

    function el(nome, attrs) {
        var n = document.createElementNS(NS, nome);
        Object.keys(attrs || {}).forEach(function (k) { n.setAttribute(k, attrs[k]); });
        return n;
    }
    function limitar(v, a, b) { return Math.max(a, Math.min(b, v)); }
    function caixa() { return quadro.getBoundingClientRect(); }
    function maxW() {
        var r = caixa();
        return Math.max(W, H * r.width / Math.max(1, r.height));
    }

    /* ---------- Vista (viewBox) ---------- */
    function aplicar() {
        agendado = false;
        var r = caixa();
        if (!r.width || !r.height) { return; }
        view.w = limitar(view.w, MIN_W, maxW());
        var h = view.w * r.height / r.width;
        // Mantém a vista dentro da planta (se a vista for maior que a planta, centraliza)
        view.cx = view.w >= W ? W / 2 : limitar(view.cx, view.w / 2, W - view.w / 2);
        view.cy = h >= H ? H / 2 : limitar(view.cy, h / 2, H - h / 2);
        svg.setAttribute('viewBox', (view.cx - view.w / 2) + ' ' + (view.cy - h / 2) + ' ' + view.w + ' ' + h);

        // Ícones e rótulos mantêm tamanho constante na tela
        var k = view.w / r.width;
        var pequena = r.width < 600 ? 0.75 : 1;           // ícones menores em tela estreita
        pontosEl.forEach(function (g) {
            var s = k * 0.92 * pequena;
            g.setAttribute('transform', 'translate(' + g.dataset.x + ' ' + g.dataset.y + ') scale(' + s.toFixed(4) + ')');
        });
        rotulosEl.forEach(function (g) {
            g.setAttribute('transform', 'translate(' + g.dataset.x + ' ' + g.dataset.y + ') scale(' + (k * 0.95 * pequena).toFixed(4) + ')');
            g.style.display = k > 3.6 ? 'none' : '';      // muito afastado: os rótulos atrapalham
        });
        Array.prototype.forEach.call(camadaExtremos.children, function (g) {
            g.setAttribute('transform', 'translate(' + g.dataset.x + ' ' + g.dataset.y + ') scale(' + (k * 0.95 * pequena).toFixed(4) + ')');
        });
    }
    function pedirAplicar() {
        if (!agendado) { agendado = true; requestAnimationFrame(aplicar); }
    }
    function paraMapa(px, py) {
        var r = caixa(), p = r.width / view.w;
        return { x: view.cx + (px - r.left - r.width / 2) / p, y: view.cy + (py - r.top - r.height / 2) / p };
    }
    function zoomEm(fator, px, py) {
        var r = caixa();
        var antes = paraMapa(px, py);
        view.w = limitar(view.w * fator, MIN_W, maxW());
        var p = r.width / view.w;
        view.cx = antes.x - (px - r.left - r.width / 2) / p;
        view.cy = antes.y - (py - r.top - r.height / 2) / p;
        pedirAplicar();
    }
    function zoomCentro(fator) {
        var r = caixa();
        zoomEm(fator, r.left + r.width / 2, r.top + r.height / 2);
    }
    function verTudo() { view.cx = W / 2; view.cy = H / 2; view.w = maxW(); aplicar(); }
    function enquadrar(xs, ys, folga) {
        var r = caixa();
        var x0 = Math.min.apply(null, xs) - folga, x1 = Math.max.apply(null, xs) + folga;
        var y0 = Math.min.apply(null, ys) - folga, y1 = Math.max.apply(null, ys) + folga;
        view.cx = (x0 + x1) / 2;
        view.cy = (y0 + y1) / 2;
        view.w = Math.max(x1 - x0, (y1 - y0) * r.width / r.height);
        aplicar();
    }
    function centrar(x, y) {
        view.cx = x; view.cy = y;
        if (view.w > W * 0.55) { view.w = W * 0.4; }
        aplicar();
    }

    document.getElementById('zoom-mais').addEventListener('click', function () { zoomCentro(0.7); });
    document.getElementById('zoom-menos').addEventListener('click', function () { zoomCentro(1 / 0.7); });
    document.getElementById('zoom-tudo').addEventListener('click', verTudo);

    quadro.addEventListener('wheel', function (ev) {
        ev.preventDefault();
        zoomEm(Math.exp(ev.deltaY * 0.0015), ev.clientX, ev.clientY);
    }, { passive: false });

    quadro.addEventListener('keydown', function (ev) {
        if (ev.target !== quadro) { return; }
        var passo = view.w * 0.15;
        var usado = true;
        if (ev.key === 'ArrowLeft') { view.cx -= passo; }
        else if (ev.key === 'ArrowRight') { view.cx += passo; }
        else if (ev.key === 'ArrowUp') { view.cy -= passo; }
        else if (ev.key === 'ArrowDown') { view.cy += passo; }
        else if (ev.key === '+' || ev.key === '=') { zoomCentro(0.7); }
        else if (ev.key === '-' || ev.key === '_') { zoomCentro(1 / 0.7); }
        else if (ev.key === '0') { verTudo(); }
        else { usado = false; }
        if (usado) { ev.preventDefault(); pedirAplicar(); }
    });

    /* Arrastar (um dedo) e pinça (dois dedos) */
    var dedos = {};
    var arrasto = { moveu: false, dist: 0 };
    function contar() { return Object.keys(dedos).length; }
    function distancia() {
        var v = Object.keys(dedos).map(function (k) { return dedos[k]; });
        return Math.hypot(v[0].x - v[1].x, v[0].y - v[1].y);
    }
    quadro.addEventListener('pointerdown', function (ev) {
        dedos[ev.pointerId] = { x: ev.clientX, y: ev.clientY };
        arrasto.moveu = false;
        if (contar() === 2) { arrasto.dist = distancia(); }
    });
    quadro.addEventListener('pointermove', function (ev) {
        var d = dedos[ev.pointerId];
        if (!d) { return; }
        var r = caixa(), p = r.width / view.w;
        if (contar() === 1) {
            var dx = ev.clientX - d.x, dy = ev.clientY - d.y;
            if (!arrasto.moveu && Math.hypot(dx, dy) < 5) { return; }
            if (!arrasto.moveu) { try { quadro.setPointerCapture(ev.pointerId); } catch (e) { } }
            arrasto.moveu = true;
            view.cx -= dx / p; view.cy -= dy / p;
            d.x = ev.clientX; d.y = ev.clientY;
            pedirAplicar();
        } else if (contar() === 2) {
            d.x = ev.clientX; d.y = ev.clientY;
            var nova = distancia();
            var v = Object.keys(dedos).map(function (k) { return dedos[k]; });
            if (arrasto.dist > 0) { zoomEm(arrasto.dist / nova, (v[0].x + v[1].x) / 2, (v[0].y + v[1].y) / 2); }
            arrasto.dist = nova;
            arrasto.moveu = true;
        }
    });
    function soltar(ev) {
        delete dedos[ev.pointerId];
        arrasto.dist = 0;
        setTimeout(function () { arrasto.moveu = false; }, 0);
    }
    quadro.addEventListener('pointerup', soltar);
    quadro.addEventListener('pointercancel', soltar);
    window.addEventListener('resize', pedirAplicar);

    /* ---------- Rótulos dos blocos: largura do fundo conforme o texto ---------- */
    rotulosEl.forEach(function (g) {
        var t = g.querySelector('.rot-texto'), f = g.querySelector('.rot-fundo');
        var w = (t.getComputedTextLength ? t.getComputedTextLength() : t.textContent.length * 7) + 20;
        f.setAttribute('width', w);
        f.setAttribute('x', -w / 2);
    });

    /* ---------- Filtros por camada ---------- */
    var chips = Array.prototype.slice.call(document.querySelectorAll('.mapa-chip[data-camada]'));
    function atualizarCamadas() {
        var ativas = {};
        chips.forEach(function (c) { ativas[c.dataset.camada] = c.getAttribute('aria-pressed') === 'true'; });
        pontosEl.forEach(function (g) { g.classList.toggle('oculto', !ativas[g.dataset.camada]); });
        Array.prototype.forEach.call(svg.querySelectorAll('.area'), function (a) {
            a.style.display = ativas[a.dataset.camada] ? '' : 'none';
        });
    }
    chips.forEach(function (c) {
        c.addEventListener('click', function () {
            c.setAttribute('aria-pressed', c.getAttribute('aria-pressed') === 'true' ? 'false' : 'true');
            atualizarCamadas();
        });
    });
    // Se a URL pediu uma camada só, as outras começam desligadas
    if (D.filtro) {
        chips.forEach(function (c) { c.setAttribute('aria-pressed', c.dataset.camada === D.filtro ? 'true' : 'false'); });
    }
    atualizarCamadas();

    var chipCaminhos = document.querySelector('[data-caminhos]');
    chipCaminhos.addEventListener('click', function () {
        var ligado = chipCaminhos.getAttribute('aria-pressed') !== 'true';
        chipCaminhos.setAttribute('aria-pressed', ligado ? 'true' : 'false');
        camadaCaminhos.style.display = ligado ? '' : 'none';
    });

    /* ---------- Detalhes do ponto ---------- */
    var corpo = document.getElementById('ponto-corpo');
    function texto(tag, cls, conteudo) {
        var n = document.createElement(tag);
        if (cls) { n.className = cls; }
        n.textContent = conteudo;
        return n;
    }
    function mostrarPonto(id, mover) {
        var p = D.pontos[id];
        if (!p) { return; }
        var camada = D.camadas[p.camada];
        pontosEl.forEach(function (g) {
            var sel = g.dataset.ponto === id;
            g.classList.toggle('pt--sel', sel);
            g.setAttribute('aria-pressed', sel ? 'true' : 'false');
        });
        selecionado = id;

        corpo.textContent = '';
        var tag = texto('span', 'mapa-tag', camada.rotulo);
        tag.style.setProperty('--cor', camada.cor);
        corpo.appendChild(tag);
        corpo.appendChild(texto('h3', 'mapa-ponto-nome', p.nome));
        corpo.appendChild(texto('p', 'mapa-ponto-local', p.local));
        corpo.appendChild(texto('p', '', p.texto));

        var dl = document.createElement('dl');
        dl.className = 'mapa-dados';
        var situacao = (D.status && D.status[p.status]) || 'Não verificado';
        var linhas = [['Piso', p.piso || 'Não informado na planta'], ['Situação oficial', situacao]];
        if (p.avisos > 0) {
            linhas.push(['Avisos da comunidade', p.avisos + (p.avisos === 1 ? ' aviso de problema aberto' : ' avisos de problema abertos')]);
        }
        linhas.forEach(function (par) {
            dl.appendChild(texto('dt', '', par[0]));
            dl.appendChild(texto('dd', '', par[1]));
        });
        corpo.appendChild(dl);

        if (p.alerta) {
            var a = texto('p', 'mapa-alerta', p.alerta);
            corpo.appendChild(a);
        }
        var link = texto('a', 'ini-btn ini-btn--contorno', 'Avisar um problema aqui');
        link.href = D.urlAvisar;
        corpo.appendChild(link);

        if (mover) { centrar(p.x, p.y); }
    }
    pontosEl.forEach(function (g) {
        g.addEventListener('click', function () { if (!arrasto.moveu) { mostrarPonto(g.dataset.ponto, false); } });
        g.addEventListener('keydown', function (ev) {
            if (ev.key === 'Enter' || ev.key === ' ') { ev.preventDefault(); mostrarPonto(g.dataset.ponto, false); }
        });
    });

    /* ---------- Pesquisa dos pontos fixos já cadastrados no mapa ---------- */
    var campoPesquisa = document.getElementById('mapa-pesquisa-campo');
    var resultadosPesquisa = document.getElementById('mapa-pesquisa-resultados');

    function normalizarBusca(valor) {
        return String(valor || '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLocaleLowerCase('pt-BR')
            .trim();
    }

    function rotuloCamada(chave) {
        return D.camadas[chave] ? D.camadas[chave].rotulo : chave;
    }

    function desenharResultados(termo) {
        resultadosPesquisa.textContent = '';
        var busca = normalizarBusca(termo);

        if (!busca) {
            resultadosPesquisa.hidden = true;
            campoPesquisa.setAttribute('aria-expanded', 'false');
            return [];
        }

        var encontrados = Object.keys(D.pontos).map(function (id) {
            return { id: id, ponto: D.pontos[id] };
        }).filter(function (item) {
            var p = item.ponto;
            var alvo = normalizarBusca([
                p.nome,
                p.local,
                rotuloCamada(p.camada),
                p.texto
            ].join(' '));
            return alvo.indexOf(busca) !== -1;
        }).sort(function (a, b) {
            return a.ponto.nome.localeCompare(b.ponto.nome, 'pt-BR');
        });

        resultadosPesquisa.hidden = false;
        campoPesquisa.setAttribute('aria-expanded', 'true');

        if (!encontrados.length) {
            var vazio = document.createElement('p');
            vazio.className = 'mapa-pesquisa__sem-resultado';
            vazio.textContent = 'Nenhum ponto fixo encontrado. Tente outro nome ou categoria.';
            resultadosPesquisa.appendChild(vazio);
            return encontrados;
        }

        encontrados.slice(0, 8).forEach(function (item) {
            var botao = document.createElement('button');
            botao.type = 'button';
            botao.className = 'mapa-pesquisa__resultado';
            botao.setAttribute('role', 'option');
            botao.appendChild(texto('strong', '', item.ponto.nome));
            botao.appendChild(texto('small', '', rotuloCamada(item.ponto.camada) + ' · ' + (item.ponto.local || 'Campus')));
            botao.addEventListener('click', function () {
                // A pesquisa pode encontrar pontos mesmo quando sua camada está desligada.
                chips.forEach(function (chip) {
                    var ativa = chip.dataset.camada === item.ponto.camada;
                    chip.setAttribute('aria-pressed', ativa ? 'true' : 'false');
                });
                atualizarCamadas();
                mostrarPonto(item.id, true);
                resultadosPesquisa.hidden = true;
                campoPesquisa.setAttribute('aria-expanded', 'false');
                campoPesquisa.value = item.ponto.nome;
            });
            resultadosPesquisa.appendChild(botao);
        });

        return encontrados;
    }

    if (campoPesquisa && resultadosPesquisa) {
        campoPesquisa.addEventListener('input', function () {
            desenharResultados(campoPesquisa.value);
        });
        campoPesquisa.addEventListener('keydown', function (evento) {
            if (evento.key === 'Escape') {
                resultadosPesquisa.hidden = true;
                campoPesquisa.setAttribute('aria-expanded', 'false');
            } else if (evento.key === 'Enter') {
                var primeiro = resultadosPesquisa.querySelector('.mapa-pesquisa__resultado');
                if (primeiro) {
                    evento.preventDefault();
                    primeiro.click();
                }
            }
        });
        document.addEventListener('click', function (evento) {
            if (!evento.target.closest('.mapa-pesquisa')) {
                resultadosPesquisa.hidden = true;
                campoPesquisa.setAttribute('aria-expanded', 'false');
            }
        });
    }

    /* ---------- Caminhos (grafo das passarelas) ---------- */
    var no = D.nos;
    function dist(a, b) { return Math.hypot(no[a][0] - no[b][0], no[a][1] - no[b][1]); }
    var viz = {};
    D.trechos.forEach(function (t, i) {
        [[t[0], t[1], t[2]], [t[1], t[0], t[3] || t[2]]].forEach(function (par) {
            (viz[par[0]] = viz[par[0]] || []).push({ para: par[1], texto: par[2], aviso: t[4], i: i });
        });
    });

    // Rede completa (sempre visível, linha tracejada)
    D.trechos.forEach(function (t) {
        camadaCaminhos.appendChild(el('line', {
            x1: no[t[0]][0], y1: no[t[0]][1], x2: no[t[1]][0], y2: no[t[1]][1], 'class': 'rede'
        }));
    });

    function menorCaminho(de, para) {
        var d = {}, ant = {}, aberto = Object.keys(no);
        aberto.forEach(function (n) { d[n] = Infinity; });
        d[de] = 0;
        while (aberto.length) {
            aberto.sort(function (a, b) { return d[a] - d[b]; });
            var u = aberto.shift();
            if (d[u] === Infinity || u === para) { break; }
            (viz[u] || []).forEach(function (e) {
                var alt = d[u] + dist(u, e.para);
                if (alt < d[e.para]) { d[e.para] = alt; ant[e.para] = { de: u, e: e }; }
            });
        }
        if (d[para] === Infinity) { return null; }
        var passos = [], n = para;
        while (n !== de) { passos.unshift({ de: ant[n].de, para: n, e: ant[n].e }); n = ant[n].de; }
        return passos;
    }

    function lado(a, b, p) {      // lado do ponto p em relação ao trecho a→b (y cresce para baixo)
        var cruz = (no[b][0] - no[a][0]) * (p.y - no[a][1]) - (no[b][1] - no[a][1]) * (p.x - no[a][0]);
        return cruz > 0 ? 'à direita' : 'à esquerda';
    }
    function distSegmento(a, b, p) {
        var ax = no[a][0], ay = no[a][1], bx = no[b][0], by = no[b][1];
        var dx = bx - ax, dy = by - ay, t = ((p.x - ax) * dx + (p.y - ay) * dy) / (dx * dx + dy * dy);
        t = limitar(t, 0, 1);
        return Math.hypot(p.x - (ax + t * dx), p.y - (ay + t * dy));
    }
    function giro(a, b, c) {      // virada entre os trechos a→b e b→c
        var v1x = no[b][0] - no[a][0], v1y = no[b][1] - no[a][1];
        var v2x = no[c][0] - no[b][0], v2y = no[c][1] - no[b][1];
        var ang = Math.atan2(v1x * v2y - v1y * v2x, v1x * v2x + v1y * v2y) * 180 / Math.PI;
        if (Math.abs(ang) < 40) { return ''; }
        return ang > 0 ? 'Vire à direita. ' : 'Vire à esquerda. ';
    }
    function arredondar(m) { return m < 20 ? Math.max(1, Math.round(m)) : Math.round(m / 5) * 5; }

    var selDe = document.getElementById('rota-de');
    var selPara = document.getElementById('rota-para');
    var resumo = document.getElementById('rota-resumo');
    var avisos = document.getElementById('rota-avisos');
    var lista = document.getElementById('rota-passos');

    function desenharRota() {
        camadaRota.textContent = '';
        camadaExtremos.textContent = '';
        avisos.textContent = '';
        lista.textContent = '';
        rotaAtual = null;

        var deId = selDe.value, paraId = selPara.value;
        if (deId === paraId) {
            resumo.textContent = 'Escolha dois lugares diferentes.';
            return;
        }
        var nDe = D.destinos[deId][1], nPara = D.destinos[paraId][1];
        var passos = menorCaminho(nDe, nPara);
        if (!passos) { resumo.textContent = 'Ainda não há caminho cadastrado entre esses lugares.'; return; }

        var seq = [nDe].concat(passos.map(function (p) { return p.para; }));
        var pts = seq.map(function (n) { return no[n][0] + ',' + no[n][1]; }).join(' ');
        var cascaRota = el('polyline', { points: pts, 'class': 'rota-casca' });
        var linhaRota = el('polyline', { points: pts, 'class': 'rota-linha' });
        camadaRota.appendChild(cascaRota);
        camadaRota.appendChild(linhaRota);

        // Desenha a rota progressivamente, do ponto A até o ponto B.
        if (!movimentoReduzido && typeof linhaRota.animate === 'function') {
            var comprimento = linhaRota.getTotalLength();
            [cascaRota, linhaRota].forEach(function (linha) {
                linha.style.strokeDasharray = comprimento;
                linha.style.strokeDashoffset = comprimento;
                var animacao = linha.animate([
                    { strokeDashoffset: comprimento },
                    { strokeDashoffset: 0 }
                ], {
                    duration: limitar(comprimento * 0.22, 700, 1600),
                    easing: 'ease-in-out',
                    fill: 'forwards'
                });
                animacao.onfinish = function () {
                    linha.style.strokeDashoffset = '0';
                };
            });
        }

        [[nDe, 'A'], [nPara, 'B']].forEach(function (x) {
            var g = el('g', { 'class': 'extremo', 'data-x': no[x[0]][0], 'data-y': no[x[0]][1] });
            g.appendChild(el('circle', { r: 17 }));
            var t = el('text', { x: 0, y: 6, 'text-anchor': 'middle' });
            t.textContent = x[1];
            g.appendChild(t);
            camadaExtremos.appendChild(g);
        });

        var total = 0, avisosUnicos = [], jaCitados = {};
        passos.forEach(function (p, i) {
            var m = dist(p.de, p.para) * D.metros;
            total += m;
            var li = document.createElement('li');
            var prefixo = i > 0 ? giro(passos[i - 1].de, p.de, p.para) : '';
            li.appendChild(texto('span', 'mapa-passo-txt', prefixo + p.e.texto));
            li.appendChild(texto('span', 'mapa-passo-m', arredondar(m) + ' m'));

            // Pontos que ficam junto deste trecho
            var perto = [];
            Object.keys(D.pontos).forEach(function (id) {
                var pt = D.pontos[id];
                if (pt.camada === 'piso_areia' || jaCitados[id]) { return; }
                var dp = distSegmento(p.de, p.para, pt);
                // Pontos em cima do caminho (a menos de 30 unidades) não têm lado: ficam de fora
                if (dp >= 30 && dp <= (pt.raio || 90)) { perto.push(pt); jaCitados[id] = true; }
            });
            if (perto.length) {
                var ul = document.createElement('ul');
                ul.className = 'mapa-perto';
                perto.forEach(function (pt) {
                    var c = D.camadas[pt.camada];
                    var item = texto('li', '', c.rotulo + ': ' + pt.nome + ' (' + lado(p.de, p.para, pt) + ')');
                    item.style.setProperty('--cor', c.cor);
                    ul.appendChild(item);
                });
                li.appendChild(ul);
            }
            if (p.e.aviso && avisosUnicos.indexOf(p.e.aviso) < 0) { avisosUnicos.push(p.e.aviso); }
            lista.appendChild(li);
        });

        var minutos = Math.max(1, Math.round(total / 0.8 / 60));
        resumo.textContent = 'Cerca de ' + arredondar(total) + ' m, uns ' + minutos + ' min em ritmo lento (0,8 m/s), por passarelas.';
        avisosUnicos.forEach(function (a) {
            var p = texto('p', 'mapa-alerta', a);
            avisos.appendChild(p);
        });

        rotaAtual = { xs: seq.map(function (n) { return no[n][0]; }), ys: seq.map(function (n) { return no[n][1]; }) };
        enquadrar(rotaAtual.xs, rotaAtual.ys, 190);
    }

    selDe.addEventListener('change', desenharRota);
    selPara.addEventListener('change', desenharRota);
    document.getElementById('rota-inverter').addEventListener('click', function () {
        var t = selDe.value; selDe.value = selPara.value; selPara.value = t;
        desenharRota();
    });

    requestAnimationFrame(function () {
    try {
        verTudo();
        animarPontos();
        desenharRota();
        // Veio da busca ou de um aviso enviado: abre já com o ponto escolhido em destaque.
        if (D.selecionado && D.pontos[D.selecionado]) { mostrarPonto(D.selecionado, true); }
    } finally {
        // Revela o mapa mesmo se o cálculo da rota falhar.
        requestAnimationFrame(revelarMapa);
    }
});
})();
