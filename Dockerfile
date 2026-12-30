# Multi-stage image of the static site. Stages, in order:
#   base     Node + Corepack (shared by deps, dev and build)
#   deps     production and development dependencies (yarn install --immutable)
#   dev      Astro dev server with HMR (sources come from the compose bind mount)
#   build    astro build + header generation, output in /app/dist and /app/.generated
#   e2e      Playwright image with the test sources (compose service `test`)
#   runtime  unprivileged nginx serving dist/ with the same security headers as production
# The last stage is the default target: `docker build .` produces the runtime image.
#
# Every FROM is pinned as tag@sha256 with a literal image name (no ARG), so Dependabot
# can update tag and digest together. scripts/check-consistency.ts checks the Node major
# against .nvmrc.

FROM node:26.15.1-alpine3.25@sha256:5f34ae846dc28d3666d2929d94301a3cf79ca946c36f467525ee869dfb171e33 AS base
# LEFTHOOK=0 and CI=1 keep the root postinstall hook from running in a build without .git.
# COREPACK_HOME is a fixed, writable-by-node place so Yarn is downloaded once per image.
ENV LEFTHOOK=0 \
    CI=1 \
    COREPACK_HOME=/opt/corepack \
    COREPACK_ENABLE_DOWNLOAD_PROMPT=0 \
    ASTRO_TELEMETRY_DISABLED=1
# Node 25 and later no longer ship Corepack. It is installed here only to provide Yarn,
# never for project dependencies. Bump it together with the Playwright stage (e2e).
RUN npm install --global corepack@0.37.0 \
    && corepack enable \
    && mkdir /app /opt/corepack \
    && chown node:node /app /opt/corepack
WORKDIR /app
USER node

FROM base AS deps
COPY --chown=node:node package.json yarn.lock .yarnrc.yml ./
RUN yarn install --immutable \
    && yarn cache clean

FROM deps AS dev
ENV HOST=0.0.0.0
EXPOSE 4321
HEALTHCHECK --interval=15s --timeout=3s --start-period=40s --retries=5 \
    CMD ["wget", "-q", "--spider", "http://127.0.0.1:4321/"]
CMD ["yarn", "astro", "dev", "--host", "0.0.0.0"]

FROM deps AS build
COPY --chown=node:node . .
RUN yarn build

FROM mcr.microsoft.com/playwright:v1.66.1-noble@sha256:6e51ecafc37cbc4a35e851b5610767561f89e7f0de7d2e91032b74a24f854199 AS e2e
# The image tag must equal the @playwright/test version (checked by scripts/check-consistency.ts):
# the browsers baked into the image are the ones that exact version drives.
# The compose service runs this stage with the host uid; only the output folders are mounted.
ENV LEFTHOOK=0 \
    CI=1 \
    COREPACK_HOME=/opt/corepack \
    COREPACK_ENABLE_DOWNLOAD_PROMPT=0 \
    ASTRO_TELEMETRY_DISABLED=1
# The image ships Yarn 1 as /usr/local/bin/yarn, which would collide with the Corepack shim.
RUN rm -f /usr/local/bin/yarn /usr/local/bin/yarnpkg \
    && npm install --global corepack@0.37.0 \
    && corepack enable \
    && mkdir /app /opt/corepack
WORKDIR /app
COPY package.json yarn.lock .yarnrc.yml ./
RUN yarn install --immutable \
    && yarn cache clean
COPY config/ ./config/
COPY src/lib/ ./src/lib/
COPY src/i18n/ ./src/i18n/
COPY e2e/ ./e2e/
COPY playwright.config.ts lighthouserc.json tsconfig.json ./
USER pwuser
HEALTHCHECK NONE
CMD ["yarn", "playwright", "test"]

FROM nginxinc/nginx-unprivileged:1.30.6-alpine@sha256:f5116ed4606f3eb015dd4a8e28cb9b351476dc0ad4bc6e9f93b19cec130cdf03 AS runtime
LABEL org.opencontainers.image.title="team-df.org preview" \
      org.opencontainers.image.description="Static Team [*DF*] site served by unprivileged nginx with the production security headers" \
      org.opencontainers.image.source="https://github.com/donaldinou/team-df.org" \
      org.opencontainers.image.licenses="MIT"
# The upstream image is rebuilt rarely (1.30.6, October) while Alpine publishes security
# fixes for nginx, OpenSSL, BusyBox and others in between: apply them, so the Trivy gate of
# ci.yml (HIGH and CRITICAL with a fix) measures this image and not the age of its base.
# The base stays pinned by digest; this layer is the only moving part. The image pins nginx
# and four dynamic modules to one exact version, and the modules (from nginx.org, not in
# the Alpine repository) require that exact nginx: this site loads none of them, so they
# are removed, which also unblocks the nginx upgrade and drops libxml2 and libxslt.
USER root
RUN apk del --no-cache nginx-module-geoip nginx-module-image-filter nginx-module-njs nginx-module-xslt \
    && sed -i 's/^nginx=.*$/nginx/' /etc/apk/world \
    && apk upgrade --no-cache
COPY docker/nginx/nginx.conf /etc/nginx/nginx.conf
COPY --from=build /app/.generated/nginx/ /etc/nginx/snippets/
COPY --from=build /app/dist/ /usr/share/nginx/site/
USER 101
EXPOSE 8080
HEALTHCHECK --interval=15s --timeout=3s --start-period=5s --retries=3 \
    CMD ["wget", "-q", "--spider", "http://127.0.0.1:8080/"]
# The base entrypoint only runs template and IPv6 scripts that write to /etc/nginx,
# which is read-only here. Start nginx directly.
ENTRYPOINT []
CMD ["nginx", "-g", "daemon off;"]
