FROM nginx:stable-alpine
COPY --chmod=644 docker/nginx.conf /etc/nginx/conf.d/default.conf
COPY public/ /var/www/html/public/
RUN chmod -R a+rX /var/www/html/public
