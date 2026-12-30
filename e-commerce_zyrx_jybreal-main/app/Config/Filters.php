<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseConfig
{
    public array $aliases = [
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'admin'         => \App\Filters\AdminFilter::class,
        'owner'         => \App\Filters\OwnerFilter::class,
        'pegawai'       => \App\Filters\PegawaiFilter::class,
        'customer'      => \App\Filters\CustomerFilter::class,
    ];

    // CSRF tetap aktif secara global, tapi kita kecualikan route AJAX keranjang
    public array $globals = [
        'before' => [
            'csrf' => [
                'except' => [
                    'api/*',
                    'customer/update-cart',
                    'customer/remove-from-cart-ajax',
                    'customer/add-to-cart',
                    'midtrans/notification',
    
                    // INI YANG PALING BENAR DI CI4 4.6.3
                    'pegawai/transactions/update-delivery',
                    'pegawai/transactions/update-delivery/*',
                    'pegawai/transactions/update-delivery/(*)'  // tambah ini juga biar aman
                ]
            ],
        ],
        'after' => [
            'toolbar',
            'secureheaders',
        ],
    ];
    public array $filters = [
        'admin'    => ['before' => ['admin/*']],
        'owner'    => ['before' => ['owner/*']],
        'pegawai'  => ['before' => ['pegawai/*']],
        'customer' => ['before' => ['customer/*']],
    ];
}