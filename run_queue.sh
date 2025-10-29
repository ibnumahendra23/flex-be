#!/bin/bash

# Tentukan direktori kerja proyek Laravel Anda
cd /htdocs/api.flexavi.bmsservices.id/flexavi-be

# Jalankan perintah queue:work
php artisan queue:work
