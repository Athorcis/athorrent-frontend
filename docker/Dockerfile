#syntax=docker/dockerfile:1.7-labs

ARG YARN_SWITCH_VERSION=6.0.0-rc.24
ARG YARN_SWITCH_SHA256=466e500aeedc4f911cdc16e5f6385b692072e3f5763bb03f5b4f71a16b748649
ARG APP_VERSION=dev
ARG GIT_REVISION=unknown
ARG IMAGE_CREATED=unknown

ARG UID=33
ARG GID=33
ARG RUN_USER=$UID:$GID

ARG BUILD_DIR=/build
ARG RUN_DIR=/var/www/athorrent

ARG SYMFONY_APP_ENV=prod
ARG COMPOSER_ARGS="--no-dev"

FROM docker.io/mlocati/php-extension-installer:2.13.4@sha256:584fcc217b94a10187367552f6571cd8680ee4bf22bd752f1087a7d55e35e7de AS pei

FROM docker.io/composer:2.11.3@sha256:7300b1d7254fa3d1db0d6b30f006f7898fc768f28db6720607cb66e59566032f AS composer

FROM docker.io/node:26.15.0-slim@sha256:d1bc497dd8ceb2b022365a924f667bca16d1cfe64079911ede70f426a8346818 AS node

ARG YARN_SWITCH_VERSION
ARG YARN_SWITCH_SHA256

RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends ca-certificates curl unzip; \
    rm -rf /var/lib/apt/lists/*; \
    curl --fail --location --silent --show-error \
        "https://repo.yarnpkg.com/releases/${YARN_SWITCH_VERSION}/x86_64-unknown-linux-musl" \
        --output /tmp/yarn.zip; \
    echo "$YARN_SWITCH_SHA256  /tmp/yarn.zip" | sha256sum --check --strict -; \
    unzip -p /tmp/yarn.zip yarn > /usr/local/bin/yarn; \
    chmod 0755 /usr/local/bin/yarn; \
    rm /tmp/yarn.zip

FROM docker.io/php:8.5.13-fpm@sha256:d553ecd923f2c205b416b0823015d9dc1553ac6f45cc9eda534eccb5fa7fd1d9 AS base

RUN --mount=type=bind,from=pei,source=/usr/bin/install-php-extensions,target=/install-php-extensions \
    /install-php-extensions \
      apcu intl pcntl pdo_mysql pdo_pgsql pdo_sqlite sockets sysvsem uuid

RUN --mount=type=cache,target=/var/cache/apt \
    --mount=type=cache,target=/var/lib/apt \
    apt-get update && apt-get install -y --no-install-recommends zip

COPY docker/conf/php/base.ini /usr/local/etc/php/conf.d/
COPY docker/conf/php/zz-fpm-base.ini /usr/local/etc/php-fpm.d/

ARG RUN_USER
RUN set -xeuo pipefail ;\
    mkdir -p /var/lib/php/session ;\
    chown $RUN_USER /var/lib/php/session
VOLUME ["/var/lib/php/session"]

ARG RUN_DIR
RUN set -xeuo pipefail ;\
    mkdir -p "$RUN_DIR/var/lib" "$RUN_DIR/var/user" ;\
    chown $RUN_USER -R $RUN_DIR
VOLUME ["$RUN_DIR/var/lib", "$RUN_DIR/var/user"]

FROM base AS builder

COPY --from=composer /usr/bin/composer /usr/local/bin/composer

RUN --mount=type=cache,target=/var/cache/apt \
    --mount=type=cache,target=/var/lib/apt \
    apt-get install -y --no-install-recommends \
        unzip

COPY --from=node /usr/local/bin/node /usr/local/bin/node
COPY --from=node /usr/local/bin/yarn /usr/local/bin/yarn

ARG RUN_USER
USER $RUN_USER

ARG BUILD_DIR
WORKDIR $BUILD_DIR

FROM builder AS composer-build

ARG BUILD_DIR
COPY composer.json composer.lock $BUILD_DIR/

ARG UID
ARG GID
ARG COMPOSER_ARGS
RUN --mount=type=cache,uid=$UID,gid=$GID,target=/var/www/.composer/ \
    set -xeuo pipefail ;\
    composer validate ;\
    composer install ${COMPOSER_ARGS} --no-scripts

COPY --parents src $BUILD_DIR/

RUN composer dump-autoload --classmap-authoritative

FROM builder AS lint

ARG RUN_USER
ARG BUILD_DIR
COPY --chown=$RUN_USER composer.json composer.lock $BUILD_DIR/

ARG UID
ARG GID
RUN --mount=type=cache,uid=$UID,gid=$GID,target=/var/www/.composer/ \
    composer install --no-scripts

COPY --chown=$RUN_USER --parents assets/icons bin config public src templates translations .env .php-cs-fixer.dist.php .twig-cs-fixer.dist.php phpstan.dist.neon phpstan-baseline.neon $BUILD_DIR/

RUN set -xeuo pipefail ;\
    APP_ENV=dev php bin/console cache:warmup -v ;\
    APP_ENV=dev composer lint ;\
    touch $BUILD_DIR/.lint-ok

FROM builder AS php-build

ARG RUN_USER
USER $RUN_USER

ARG RUN_DIR
WORKDIR $RUN_DIR

COPY --chown=$RUN_USER --parents assets/icons bin config public src templates translations .env $RUN_DIR/

ARG BUILD_DIR
COPY --chown=$RUN_USER --from=composer-build $BUILD_DIR/vendor $RUN_DIR/vendor

ARG SYMFONY_APP_ENV
RUN set -xeuo pipefail ;\
    # If we don't create the database first warmup doesn't create all metadata cache \
    APP_SECRET=dummy php bin/console doctrine:schema:create --env=$SYMFONY_APP_ENV -v ;\
    php bin/console cache:warmup --env=$SYMFONY_APP_ENV -v;\
    rm -rf "var/lib/"* "var/log/"*

FROM builder AS yarn-build

ARG RUN_USER
ARG BUILD_DIR
ARG RUN_DIR
COPY --chown=$RUN_USER --parents .yarn .yarnrc.yml package.json yarn.lock $BUILD_DIR/
COPY --from=composer-build $BUILD_DIR/vendor/symfony/ux-translator/assets $BUILD_DIR/vendor/symfony/ux-translator/assets

ARG UID
ARG GID
RUN --mount=type=cache,uid=$UID,gid=$GID,target=/var/www/.cache \
    --mount=type=cache,uid=$UID,gid=$GID,target=/var/www/.yarn \
    yarn install --immutable

COPY --chown=$RUN_USER --parents assets .browserlistrc .postcssrc.json .stylelintrc.json eslint.config.ts tsconfig.json webpack.config.mjs $BUILD_DIR/
COPY --from=php-build $RUN_DIR/var/translations $BUILD_DIR/var/translations

RUN --mount=type=cache,uid=$UID,gid=$GID,target=/var/www/.cache \
    --mount=type=cache,uid=$UID,gid=$GID,target=/var/www/.yarn \
    yarn build

FROM builder AS full-build

ARG RUN_USER
USER $RUN_USER

ARG RUN_DIR
WORKDIR $RUN_DIR

ARG BUILD_DIR
COPY --chown=$RUN_USER --from=php-build $RUN_DIR $RUN_DIR

RUN --mount=type=bind,source=composer.json,target=$RUN_DIR/composer.json \
    --mount=type=bind,source=package.json,target=$RUN_DIR/package.json \
    --mount=type=bind,source=scripts,target=$RUN_DIR/scripts \
    composer check:linked-package-versions

COPY --chown=$RUN_USER --from=yarn-build $BUILD_DIR/public/build $RUN_DIR/public/build

RUN --mount=type=bind,from=lint,source=$BUILD_DIR/.lint-ok,target=/tmp/.lint-ok \
    test -f /tmp/.lint-ok

FROM builder AS dev

USER 0

RUN --mount=type=bind,from=pei,source=/usr/bin/install-php-extensions,target=/install-php-extensions \
    /install-php-extensions spx xdebug

RUN apt-get update && apt-get install -y --no-install-recommends git ca-certificates

RUN cat <<EOF > /usr/local/etc/php/conf.d/xdebug.ini
xdebug.mode=develop,debug
xdebug.idekey=PHPSTORM
xdebug.start_with_request=trigger
xdebug.log=/tmp/xdebug.log
xdebug.log_level=3
xdebug.client_port=9003
xdebug.client_host=172.27.0.1
EOF

# Allow root to write xdebug.log
RUN touch /tmp/xdebug.log && chmod 0666 /tmp/xdebug.log

ARG RUN_DIR
WORKDIR $RUN_DIR

FROM base AS php

ARG APP_VERSION
ARG GIT_REVISION
ARG IMAGE_CREATED
LABEL org.opencontainers.image.title="Athorrent PHP" \
      org.opencontainers.image.description="PHP application runtime for Athorrent" \
      org.opencontainers.image.source="https://github.com/athorcis/athorrent-frontend" \
      org.opencontainers.image.vendor="Athorcis" \
      org.opencontainers.image.licenses="Apache-2.0" \
      org.opencontainers.image.version="${APP_VERSION}" \
      org.opencontainers.image.revision="${GIT_REVISION}" \
      org.opencontainers.image.base.name="docker.io/php:8.5.12-fpm" \
      org.opencontainers.image.created="${IMAGE_CREATED}"

COPY docker/conf/php/prod.ini /usr/local/etc/php/conf.d/
COPY docker/conf/php/zz-fpm-prod.ini /usr/local/etc/php-fpm.d/

ARG RUN_USER
USER $RUN_USER

ARG RUN_DIR
WORKDIR $RUN_DIR

COPY --chown=$RUN_USER --from=full-build $RUN_DIR $RUN_DIR

VOLUME ["$RUN_DIR/var/user"]

FROM docker.io/nginx:1.31.11-alpine-slim@sha256:16e1ee2677b0d3bd86f318c5d92e53e77fd84ee60a51313f712b805367059865 AS nginx-base
COPY docker/conf/nginx/nginx.conf /etc/nginx/conf.d/default.conf
RUN mkdir -p /var/cache/nginx/qb_assets && chown nginx:nginx /var/cache/nginx/qb_assets
VOLUME ["/var/cache/nginx/qb_assets"]

FROM nginx-base AS nginx

ARG APP_VERSION
ARG GIT_REVISION
ARG IMAGE_CREATED
LABEL org.opencontainers.image.title="Athorrent Nginx" \
      org.opencontainers.image.description="Nginx web server for Athorrent" \
      org.opencontainers.image.source="https://github.com/athorcis/athorrent-frontend" \
      org.opencontainers.image.vendor="Athorcis" \
      org.opencontainers.image.licenses="Apache-2.0" \
      org.opencontainers.image.version="${APP_VERSION}" \
      org.opencontainers.image.revision="${GIT_REVISION}" \
      org.opencontainers.image.base.name="docker.io/nginx:1.31.9-alpine-slim" \
      org.opencontainers.image.created="${IMAGE_CREATED}"

ARG RUN_DIR
WORKDIR $RUN_DIR

ARG RUN_USER
COPY --chown=$RUN_USER --from=full-build $RUN_DIR/public $RUN_DIR/public
