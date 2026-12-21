# php-api
# one stage: the image that runs is the image that is read

FROM php:8.4.29-cli
WORKDIR /app
COPY index.php router.php ./
EXPOSE 8080
CMD ["php", "-S", "0.0.0.0:8080", "router.php"]
