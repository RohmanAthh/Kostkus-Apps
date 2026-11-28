#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/public"

PHP_BIN="/Applications/MAMP/bin/php/php8.4.27/bin/php"
OPCACHE_EXT="/Applications/MAMP/bin/php/php8.4.27/lib/php/extensions/no-debug-non-zts-20240924/opcache.so"

if [ ! -S /Applications/MAMP/tmp/mysql/mysql.sock ]; then
    /Applications/MAMP/Library/bin/mysqld_safe \
        --port=8889 \
        --socket=/Applications/MAMP/tmp/mysql/mysql.sock \
        --datadir=/Applications/MAMP/db/mysql80 \
        --pid-file=/Applications/MAMP/tmp/mysql/mysql.pid >/dev/null 2>&1 &
    sleep 2
fi

export PHP_CLI_SERVER_WORKERS=12

# shortcut: PHP built-in multi-worker + OPcache SHM untuk jaringan lokal kost; gunakan FrankenPHP/Nginx-FPM di produksi publik
exec "$PHP_BIN" \
    -d "zend_extension=$OPCACHE_EXT" \
    -d opcache.enable=1 \
    -d opcache.enable_cli=1 \
    -d opcache.memory_consumption=128 \
    -d opcache.interned_strings_buffer=16 \
    -d opcache.max_accelerated_files=10000 \
    -d opcache.validate_timestamps=1 \
    -d opcache.revalidate_freq=2 \
    -d opcache.jit=1255 \
    -d opcache.jit_buffer_size=64M \
    -S 0.0.0.0:8000 \
    ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
