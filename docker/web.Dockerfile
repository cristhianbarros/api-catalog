# docker/web.Dockerfile
FROM nginx:1.27-alpine
COPY docker/nginx.conf /etc/nginx/conf.d/default.conf
WORKDIR /var/www/html
# Solo logs a stdout/stderr
