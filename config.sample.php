<?php
/**
 * Konfigurasi SMART SCHOOL.
 *
 * File ini dibuat otomatis oleh install.php menjadi `config.php`.
 * Bila memasang secara manual (impor database/smart_school.sql lewat phpMyAdmin),
 * salin file ini menjadi `config.php` lalu isi bagian `db` sesuai database di aaPanel.
 */
return [
    'app_name' => 'SMART SCHOOL',
    'timezone' => 'Asia/Jakarta',
    'debug'    => false,

    'db' => [
        'host'     => '127.0.0.1',
        'port'     => 3306,
        'database' => 'smart_school',
        'username' => 'smart_school',
        'password' => '',
        'charset'  => 'utf8mb4',
    ],
];
