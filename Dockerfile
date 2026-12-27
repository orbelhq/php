# syntax=docker/dockerfile:1

# The image of the API: `dev` for `orbel up`, `prod` for a server. PHP_VERSION is that of .env, 8.4 to 8.6.
ARG PHP_VERSION=8.4

FROM dunglas/frankenphp:1-php${PHP_VERSION}-trixie AS base
WORKDIR /app
# The images of PHP 8.6 no longer have mbstring. Composer would say nothing: a slower polyfill takes its place.
RUN install-php-extensions @composer opcache apcu intl mbstring zip pgsql sockets pdo_mysql
ENV SERVER_NAME=:8000
EXPOSE 8000
# A read of MySQL that nothing answers is given up, on a connection that the project opens itself. Orbel sets the time of
# its own ones: DATABASE_TIMEOUT and 5 seconds, and none for a command, whose migrations are long. PHP counts the time of
# a statement in that of the request, and its limit stops the worker: it is above DATABASE_TIMEOUT and 10 seconds.
RUN install --directory --mode=0700 /run/orbel \
    && printf '%s\n' 'mysqlnd.net_read_timeout = 8' 'max_execution_time = 60' > "$PHP_INI_DIR/conf.d/orbel.ini"
# Two sites of Caddy, so that no client holds a worker. The first one speaks to the clients: it reads the whole request
# before a worker takes it, and keeps the whole answer for a client that reads it slowly. It hands the request to the
# second one, which runs PHP, on a socket that nothing else opens, and names the client in X-Orbel-*, always its own.
# - REQUEST_BODY_MAX is never above post_max_size of PHP. An API that takes files raises it. A body sent without its
#   length answers 411: too long or cut on its way, it would look complete.
# - An answer larger than RESPONSE_BUFFER_MAX holds its worker until the client has read the rest.
# - Caddy holds both in memory for each client: give the container a limit of memory that fits, some 3 MiB for each body
#   of 1 MiB sent at once, and restart it when it stops.
# - A request that no worker takes within REQUEST_WAIT_MAX answers 503, instead of waiting for ever.
# - The socket has its own `servers`, which takes nothing from the one above, and no limit of time: the first site
#   already has the whole request. A limit that ended there would cancel the requests that come after on the same
#   connection.
# - REPLICA_POOL=reserved gives workers of their own to the routes of REPLICA_PATHS, those that read DATABASE_READ_URL:
#   a replica that no longer answers then holds these, and never those of the other routes. Without paths, no route has
#   them.
COPY <<'CADDY' /etc/frankenphp/Caddyfile
{
	{$CADDY_GLOBAL_OPTIONS}

	servers {
		timeouts {
			read_header 5s
			read_body {$REQUEST_BODY_TIMEOUT:30s}
			write {$RESPONSE_TIMEOUT:60s}
			idle 2m
		}
		{$CADDY_SERVER_OPTIONS}
	}

	servers unix//run/orbel/api.sock|0600 {
		protocols h1
	}

	frankenphp {
		max_wait_time {$REQUEST_WAIT_MAX:5s}
		worker {
			file ./public/index.php
			num {$FRANKENPHP_WORKERS:2}
			{$FRANKENPHP_WORKER_WATCH}
		}
	}
}

(shared) {
}

(reserved) {
	worker {
		name replica
		file ./public/index.php
		num {$REPLICA_WORKERS:2}
		match {$REPLICA_PATHS:/no-path-is-set}
		{$FRANKENPHP_WORKER_WATCH}
	}
}

{$SERVER_NAME::8000} {
	encode gzip
	map {http.request.header.X-Forwarded-Proto} {forwarded_proto} {
		"" {scheme}
		default {http.request.header.X-Forwarded-Proto}
	}
	map {scheme} {https} {default_port} {
		https on 443
		default "" 80
	}
	route {
		request_body {
			max_size {$REQUEST_BODY_MAX:1MiB}
		}
		@unsized {
			not header Content-Length *
			not vars {http.request.body} ""
		}
		respond @unsized 411
		@cut `{http.request.header.Content-Length} != "" && string(size(bytes({http.request.body}))) != {http.request.header.Content-Length}`
		respond @cut 400
		reverse_proxy unix//run/orbel/api.sock {
			response_buffers {$RESPONSE_BUFFER_MAX:1MiB}
			header_down -Server
			header_down -Via
			header_up X-Forwarded-For {http.request.header.X-Forwarded-For}
			header_up X-Forwarded-Host {http.request.header.X-Forwarded-Host}
			header_up X-Forwarded-Proto {forwarded_proto}
			header_up X-Orbel-Address {remote_host}
			header_up X-Orbel-Address-Port {remote_port}
			header_up X-Orbel-Scheme {scheme}
			header_up X-Orbel-Https {https}
			header_up X-Orbel-Port {default_port}
		}
	}
	header -Server
	header -Via
}

http:// {
	bind unix//run/orbel/api.sock|0600
	root * public/
	php_server {
		import {$REPLICA_POOL:shared}
		env REMOTE_ADDR {http.request.header.X-Orbel-Address}
		env REMOTE_PORT {http.request.header.X-Orbel-Address-Port}
		env REQUEST_SCHEME {http.request.header.X-Orbel-Scheme}
		env HTTPS {http.request.header.X-Orbel-Https}
		env SERVER_PORT {http.request.header.X-Orbel-Port}
	}
}
CADDY

# Development: the code is mounted as a volume and workers restart on every change.
FROM base AS dev
ENV APP_ENV=local APP_DEBUG=true FRANKENPHP_WORKER_WATCH=watch
RUN cp "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"

# Production, prepared: dependencies without dev tools, optimised autoloader, and the packages of Debian whose libraries
# PHP and FrankenPHP load.
FROM base AS build
COPY . .
RUN composer install --no-dev --prefer-dist --no-interaction --classmap-authoritative \
    && find /usr/local/bin/frankenphp /usr/local/bin/php /usr/local/lib -type f \( -name '*.so*' -o -perm -u=x \) \
        -exec ldd {} + 2>/dev/null | awk '$3 ~ "^/(usr/)?lib/" { print $3 }' | sort -u | xargs realpath \
        | xargs dpkg --search | cut -d: -f1 | sort -u > /packages

# Production: what the API runs and nothing else, neither a compiler, make nor Composer, and no root, nor a program that
# runs as another user than its caller. Its Debian is that of the image above.
FROM debian:trixie-slim AS prod
WORKDIR /app
ENV APP_ENV=production APP_DEBUG=false SERVER_NAME=:8000 HEALTH_URL=http://localhost:8000/health
ENV PHP_INI_DIR=/usr/local/etc/php XDG_CONFIG_HOME=/config XDG_DATA_HOME=/data GODEBUG=cgocheck=0
RUN --mount=from=build,source=/packages,target=/packages apt-get update \
    && apt-get install --yes --no-install-recommends ca-certificates $(cat /packages) \
    && rm -rf /var/lib/apt/lists/* \
    && useradd --no-create-home orbel \
    && install --directory --owner=orbel --group=orbel /data/caddy /config/caddy \
    && install --directory --owner=orbel --group=orbel --mode=0700 /run/orbel \
    && find / -xdev -type f -perm /6000 -exec chmod a-s {} +
COPY --from=build /usr/local/bin/docker-php-entrypoint /usr/local/bin/frankenphp /usr/local/bin/php /usr/local/bin/
COPY --from=build /usr/local/lib/lib*.so* /usr/local/lib/
COPY --from=build /usr/local/lib/php/extensions /usr/local/lib/php/extensions
COPY --from=build /usr/local/etc/php /usr/local/etc/php
COPY --from=build /etc/frankenphp /etc/frankenphp
COPY --from=build /app .
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" && ldconfig && chown -R orbel:orbel storage
EXPOSE 8000
USER orbel
# The database of SQLite, the cache and the files of the clients outlive the container. The socket of Caddy is
# written even with `docker run --read-only`; Kubernetes needs an `emptyDir` there.
VOLUME /app/storage /run/orbel
# A worker answers it: set HEALTH_URL with SERVER_NAME.
HEALTHCHECK --interval=10s --timeout=3s --start-period=10s \
    CMD ["php", "-r", "exit(@file_get_contents((string) getenv('HEALTH_URL')) === false ? 1 : 0);"]
ENTRYPOINT ["docker-php-entrypoint"]
CMD ["--config", "/etc/frankenphp/Caddyfile", "--adapter", "caddyfile"]
