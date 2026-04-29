ARG NODE_VERSION=20-alpine

FROM node:${NODE_VERSION} AS base

WORKDIR /app

COPY package*.json ./

FROM base AS development

ENV NODE_ENV=development

RUN npm install

EXPOSE 3000

CMD ["npx", "nuxi", "dev", "--host", "0.0.0.0", "--port", "3000"]

FROM base AS build

ENV NODE_ENV=production

COPY package*.json ./
RUN npm ci --only=production

COPY . .

RUN npx nuxi build

FROM node:${NODE_VERSION} AS production

WORKDIR /app

ENV NODE_ENV=production
ENV HOST=0.0.0.0
ENV PORT=3000

COPY --from=build /app/.output ./

EXPOSE 3000

CMD ["node", "server/index.mjs"]