<?php
declare(strict_types=1);

/**
 * Configuração geral.
 *
 * Para rodar na raiz com `php -S localhost:4800 -t .`, mantenha BASE_URL vazio.
 * Em uma subpasta do Apache, use por exemplo: '/ksa-scrubs'.
 */
const APP_NAME = 'KSA Scrubs';
const BASE_URL = '';
const MAX_IMAGE_SIZE = 5 * 1024 * 1024;
const MAX_IMAGES_PER_SCRUB = 10;
const ALLOWED_IMAGE_MIMES = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
];

date_default_timezone_set('America/Fortaleza');
