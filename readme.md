# ServiceHub

Sistema de gerenciamento de companhias, projetos e tickets técnicos.

## Funcionalidades
- Cadastro e listagem de companhias
- Cadastro e listagem de projetos
- Cadastro, edição e listagem de tickets
- Cadastro de detalhes técnicos do ticket (incluindo upload de arquivo JSON)
- Filtros e busca por projetos e tickets
- Relacionamento entre tickets e projetos
- Cadastro de usuários com perfil (telefone, cargo)
- Edição de perfil do usuário
- Processamento automático de arquivos JSON anexados aos tickets (via schedule)

## Tecnologias
- PHP 8.4 (Laravel)
- Node.js (Vite, Vue 3, Inertia.js)
- PostgreSQL
- Docker

## Instalação
1. Clone o repositório:
   ```sh
   git clone <repo-url>
   cd teste-vaga
   ```
2. Copie o arquivo de exemplo de ambiente e configure:
   ```sh
   cp .env.example .env
   # Edite as variáveis conforme necessário
   ```
3. Suba os containers:
   ```sh
   docker-compose up --build
   ```
4. Instale as dependências (caso não use Docker):
   ```sh
   cd workspace/ServiceHub
   composer install
   npm install
   npm run build
   ```
5. Rode as migrations:
   ```sh
   php artisan migrate
   ```
6. (Opcional) Rode o schedule do Laravel:
   ```sh
   php artisan schedule:work
   ```

## Uso
- Acesse `http://localhost:8000` para utilizar o sistema.
- Cadastre companhias, projetos e tickets normalmente.
- Para anexar um arquivo JSON ao ticket, utilize o campo "Arquivo JSON" no cadastro.
- O sistema processa automaticamente os arquivos JSON anexados e preenche os campos do detalhe técnico.

## Estrutura
- `workspace/ServiceHub/app/Models` — Models do sistema
- `workspace/ServiceHub/app/Http/Controllers` — Controllers
- `workspace/ServiceHub/resources/js/pages` — Telas Vue.js
- `workspace/ServiceHub/database/migrations` — Migrations

## Comandos Úteis
- Processar arquivos JSON manualmente:
  ```sh
  php artisan tickets:process-json
  ```
- Rodar schedule manualmente:
  ```sh
  php artisan schedule:run
  ```

## Licença
MIT
