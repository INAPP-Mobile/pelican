FROM ghcr.io/pelican/panel:v1.0.0@sha256:cda1dd6fd0382b7711d0c1ded756ee68575353254718804c9b289a0ab391971d

USER root

# Force cache invalidation: change this value to bust the build cache
ARG CACHE_BUST=20261214-v100

COPY docker-entrypoint.sh /entrypoint.sh
COPY create-admin.php /create-admin.php
RUN chmod +x /entrypoint.sh
ENTRYPOINT ["/entrypoint.sh"]

EXPOSE 8080
ENV PORT=8080
