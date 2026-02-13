FROM php:8.2-cli-alpine AS builder

WORKDIR /app
COPY . .

RUN find . -name "*.php" -exec php -l {} \;

FROM php:8.2-apache

WORKDIR /var/www/html

COPY --from=builder /app/index.php .

RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=3s \
  CMD curl -f http://localhost/ || exit 1

CMD ["apache2-foreground"]
