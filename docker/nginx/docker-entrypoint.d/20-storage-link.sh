#!/bin/sh
# Point public/storage at the (shared, read-only) storage volume so avatars and
# other public uploads are served by nginx. Runs before nginx starts.
ln -sfn /var/www/html/storage/app/public /var/www/html/public/storage
