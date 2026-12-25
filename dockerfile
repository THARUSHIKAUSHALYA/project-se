FROM dunglas/frankenphp:1-php8.4-alpine

WORKDIR /app

RUN docker-php-ext-install mysqli pdo_mysql

COPY Caddyfile /etc/caddy/Caddyfile

COPY . /app/

ENV PORT=80

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
