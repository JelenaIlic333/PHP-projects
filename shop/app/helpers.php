<?php

function asset($path) {
    // Prilagodi BASE_URL ako nije root
    $base_url = '/shop/'; // ako ti je projekat u npr. /shop, onda stavi '/shop/'

    // Uklanjamo višak kosih crta
    return rtrim($base_url, '/') . '/' . ltrim($path, '/');
}