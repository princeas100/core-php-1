FROM php:8.3-apache

# copy app
COPY --chown=www-data:www-data index.php /var/www/html/

# install curl for healthchecks (keeps image small)
RUN apt-get update \
  && apt-get install -y --no-install-recommends curl \
  && rm -rf /var/lib/apt/lists/*

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=5s --retries=3 \
  CMD curl -fsS http://localhost/health || exit 1