# BeznLink nginx image — serves the Laravel public dir and proxies php-fpm
# to the `app` service (FastCGI hostname resolved via the compose network).
#
# Built assets (public/build) are published by the app container onto the
# shared storage volume and served via an alias (see default.conf), so this
# image only carries the static public files from the build context.
FROM nginx:1.27-alpine

COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY docker/nginx/docker-entrypoint.d/20-storage-link.sh /docker-entrypoint.d/20-storage-link.sh
RUN chmod +x /docker-entrypoint.d/20-storage-link.sh

# Static entry point files (index.php, favicon, robots.txt, ...). public/build
# is excluded via .dockerignore; public/storage is recreated at boot as a
# symlink into the shared storage volume.
COPY public /var/www/html/public
RUN rm -rf /var/www/html/public/build /var/www/html/public/storage
