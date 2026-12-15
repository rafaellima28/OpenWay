
# Perfil do usuário — OpenWay

## O que foi implementado

- Acesso a **Meu perfil** no menu lateral para usuários autenticados.
- A tela do perfil substitui o conteúdo central por navegação assíncrona (Fetch API), sem recarregar a página inteira.
- Edição de nome, sobrenome, vínculo com IFPE, deficiências, preferências de rota e contato de emergência opcional.
- Foto opcional JPG/PNG/WebP até 2 MB. O arquivo fica em `storage/uploads/perfil`, fora da pasta pública.
- Alteração de senha mediante conferência da senha atual.
- Exclusão de conta mediante confirmação de senha.
- Operações protegidas por sessão e token CSRF; consultas preparadas via PDO.

## Banco de dados

Para um banco novo, execute `database/schema.sql` atualizado.

Para um banco já criado, execute uma única vez `database/migracao_perfil_2026_12.sql` no banco `openway`.

Essa migração adiciona:

- `sobrenome`
- `preferencias_rota`
- `foto_perfil`
- `contato_emergencia_nome`
- `contato_emergencia_telefone`

## Observações

- O e-mail é exibido, mas não pode ser alterado pela tela de perfil.
- As preferências de rota são armazenadas no banco, mas só terão efeito nas recomendações quando o algoritmo de trajetos passar a consumi-las.
- O contato de emergência é opcional e ainda não é publicado nem acionado por uma função de emergência.
- A exclusão física pode ser bloqueada por chaves estrangeiras caso a conta tenha registros associados que o banco não permita apagar.
- O arquivo `.env` não deve ser compartilhado nem enviado ao Git.
