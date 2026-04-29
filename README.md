# WP + Nuxt Projeto

Este projeto contém um backend WordPress e um frontend Nuxt 3 em um único repositório.
O objetivo é rodar com Docker usando `docker compose up`, com o backend WordPress montado e o frontend Nuxt configurado como SPA.

## Estrutura principal

- `docker-compose.yml` – define os containers `mysql`, `wordpress` e `nuxt`
- `src/wp-back-end/` – código do backend WordPress, incluindo `themes`, `plugins`, `mu-plugins` e `uploads`
- `src/nuxt-front-end/` – frontend Nuxt 3
- `src/nuxt-front-end/Dockerfile` – Dockerfile do frontend Nuxt
- `.env` – variáveis de ambiente usadas pelo Docker Compose

## Pré-requisitos

- Docker instalado
- Docker Compose instalado
- Node.js/npm instalado (apenas se quiser rodar o frontend localmente sem Docker)

## Configuração

1. Certifique-se de que o Docker está rodando.
2. Verifique o arquivo `.env` na raiz:

```env
MYSQL_ROOT_PASSWORD=toor
MYSQL_DATABASE=crud_db
MYSQL_USER=crud_user
MYSQL_PASSWORD=crud_toor

WP_ORIGIN=http://localhost:8080
WP_FUNCIONARIO_API=http://localhost:8081/wp-json/wp/v2/funcionarios
WP_API_URL=http://wordpress/wp-json

NODE_ENV=development
```

> O `docker-compose.yml` lê estas variáveis. Não altere o host do WordPress dentro do container (`http://wordpress/wp-json`) a menos que você saiba o que está fazendo.

## Rodando com Docker

Na raiz do projeto, execute:

```bash
docker compose up --build
```

Isso vai:

- subir `mysql` como banco de dados
- subir `wordpress` com o backend e arquivos montados de `src/wp-back-end`
- construir e subir `nuxt` usando `src/nuxt-front-end/Dockerfile`

### Acessos esperados

- WordPress: `http://localhost:8081`
- Nuxt: `http://localhost:3000`

### Scripts disponíveis no frontend

- `npm run dev` — inicia o Nuxt em desenvolvimento
- `npm run build` — faz o build de produção
- `npm run preview` — preview do build
- `npm run generate` — gera arquivos estáticos

## Observações importantes

- O frontend Nuxt está configurado como SPA (`ssr: false` em `src/nuxt-front-end/nuxt.config.ts`).
- O backend WordPress está disponível no container e usa o diretório `src/wp-back-end` como código fonte.
- O projeto contempla integração entre WordPress + ACF + Nuxt e usa endpoints REST do WordPress.
- Há validação de inputs no back-end
- Decidi não fazer autenticações

## Comandos úteis

```bash
docker compose up --build
```

```bash
docker compose down
```

```bash
docker compose logs -f
```

```bash
cd src/nuxt-front-end
npm install
npm run dev
```

## Observação final

Este projeto foi preparado para ser executado de forma simples com Docker e manter o backend WordPress disponível para avaliação de código.
