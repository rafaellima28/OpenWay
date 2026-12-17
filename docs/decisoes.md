# Decisões técnicas

## Tela "Cadastro do feedback" (issue #2)

- **Uma única página com 6 etapas.** As etapas 1 a 4 ficam dentro de um `<form>` e a navegação (Próximo/Voltar) é feita em JavaScript; o envio acontece só na etapa 4, via `fetch` para `index.php?pagina=feedback/salvar`, que responde em JSON.
- **Etapas 5 e 6** são mostradas depois do envio com sucesso. A etapa 5 avança sozinha para a 6 após alguns segundos (`TEMPO_AGRADECIMENTO` em `feedback.js`).
- **Acessibilidade:** campos são `radio`/`checkbox` reais (funcionam com teclado e leitor de tela), foco vai para o título a cada etapa, barra de progresso com `role="progressbar"` e animações respeitam `prefers-reduced-motion`.
- **Banco:** tabela `feedbacks` (veja `database/schema.sql`). Os pontos marcados são guardados como JSON.
- **Foto:** opcional, JPG/PNG/WebP até 2 MB, salva em `storage/uploads/feedback/` (fora da pasta pública) com nome aleatório.
- **Segurança:** token CSRF na sessão, PDO com prepared statements, whitelist dos pontos permitidos e validação no servidor.
- **Pendências:** `URL_INICIO` e `URL_MAPA` em `config/config.php` ainda estão como `#` e a rota exibida (Centro → Museu de Arte) é fixa no `FeedbackController`; trocar quando as telas de início e de mapa existirem.



## Banco de dados (schema de 13/12/2026)

- **Um único banco, `openway`, com 11 tabelas** em `database/schema.sql`. Ele substitui a tabela `feedbacks` e o `tables_BD.sql` (banco `acessibilidade`, que nenhum código usava).
- **Importar:** `mysql -u root < database/schema.sql` (ou phpMyAdmin > Importar). Pode ser repetido: usa `IF NOT EXISTS`, renomeia `feedbacks` para `feedbacks_legado` se ela existir e acrescenta `ocorrencias.usuario_id` se faltar.
- **Dados de teste:** `database/seed.sql` (tudo marcado com `[TESTE]`, sem medidas nem fotos inventadas). `database/seed_limpar.sql` remove só o que é `[TESTE]`. Os dados reais virão do levantamento de campo.
- **Primeiro administrador:** `php scripts/criar_admin.php` (senha perguntada no terminal, guardada só como hash).
- **Desvio do documento de 3/12:** o documento dizia que não haveria cadastro de usuário comum no MVP. O grupo decidiu ter a tabela `usuarios` (login pelo e-mail) e `ocorrencias.usuario_id` opcional. Quem não tem conta continua podendo avisar um problema, sem foto e com limite de envios (regra aplicada no servidor). `deficiencia` é dado sensível (LGPD): opcional, e falta ainda uma caixa de consentimento no cadastro.
- **Listas validadas no PHP, não no banco:** `recursos.categoria` (`config/categorias.php`), `ocorrencias.tipo_problema` (`config/problemas.php`) e `locais.tipo` (minúsculo e sem acento: `bloco`, `sala`, `area_externa`, `portaria`; a busca filtra por `bloco` e `sala`).
- **Fotos:** o banco guarda só o nome (32 hex + extensão, no máximo 40 caracteres).
- **Código ligado ao banco:** `Local` (busca), `Aviso` e `Ocorrencia` (tela inicial: faixa de avisos e "Atividade recente"). `Ocorrencia::criar` e `validarOcorrencia()` já estão prontos para a tela 5.
- **Tela antiga de feedback desativada:** rotas `feedback/*` comentadas em `config/rotas.php`; os arquivos ficam como base da tela 5 e devem ser apagados depois dela.


## Preferências de exibição (decisão de 16/12/2026)

- **Não implementadas na v1.** O foco da primeira versão é pessoas com baixa mobilidade e cadeirantes, e o prazo de entrega termina em 17/12/2026. O tempo foi priorizado para trajetos, aviso de problemas e integração com o banco.
- **Previsto para a v2:** controle de tamanho do texto (A− / A+) e alto contraste, guardados no `localStorage` para funcionar também sem conta.
- **O que já atende a acessibilidade na v1:** fontes em `rem`, zoom liberado, foco visível, respeito a `prefers-reduced-motion`, botões com área de toque de 44 a 48 px e estados indicados por ícone e texto, não só por cor.
- **Ajustes rápidos feitos na revisão de CSS:** áreas de toque mínimas nos links "Voltar" e nos botões de fechar, contraste dos links azuis e das cores de texto secundário, e fontes mínimas no mobile.
- **Pendências conhecidas:** fontes em `calc(N * var(--u))` nas telas de login e cadastro não acompanham o tamanho de texto do usuário.


## Mapa lendo do banco (decisão de 17/12/2026)

- **Os pontos do mapa agora vêm do banco.** Cada ponto é um `recurso` ligado a um `local`, e a posição na planta fica em `locais.pos_x` e `pos_y` (escala da planta, 2089 x 1669). O mapa e a prévia da home usam `Local::pontosDoMapa()`.
- **Reserva:** se o banco falhar ou não tiver nenhum ponto com posição, o mapa usa os pontos de `config/mapa.php`, para a tela nunca ficar vazia.
- **O que continua em `config/mapa.php`:** tamanho e imagem da planta, as camadas (cores e ícones), as passarelas e os caminhos passo a passo (`nos`, `trechos`, `destinos`).
- **Carga dos 21 pontos já existentes:** `php scripts/importar_mapa.php` (com `--limpar` apaga antes os dados `[TESTE]`). O arquivo `database/mapa_pontos.sql` pode ser importado várias vezes sem duplicar.
- **Extras do desenho (raio, área de piso, alerta)** ficam em `recursos.medidas`, na chave `_mapa`. A ficha do recurso ignora essa chave.
- **Novas categorias** em `config/categorias.php`: `escada`, `atencao` e `piso_areia` (sem atalho na home), para esses pontos também existirem como recurso e poderem receber avisos.
- **Tudo nasce como "não verificado":** os pontos foram lidos no desenho, não medidos em campo. Ao medir, atualizar `status_oficial`, `verificado_em`, `piso` e `medidas`.
- **Avisos aparecem no mapa:** o pin de um recurso com aviso aberto ou em análise (`ocorrencias.status`) ganha aro vermelho e contador. Quando a gestão resolver ou descartar o aviso, o pin volta ao normal sozinho.
- **Busca por recurso:** além do nome e do bloco, a busca acha o local pelo nome do recurso e pela categoria (ex.: "rampa", "banheiros"). "Ver no mapa" (busca) e "Ver o ponto no mapa" (aviso enviado) abrem o mapa com o ponto já selecionado (`?local=` e `?ponto=`).
