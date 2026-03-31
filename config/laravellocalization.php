<?php

return [
 
    'supportedLocales' => [
        'ar'          => ['name' => 'Arabic',                 'script' => 'Arab', 'native' => 'العربية', 'regional' => 'ar_AE'],
        'en'          => ['name' => 'English',                'script' => 'Latn', 'native' => 'English', 'regional' => 'en_GB'],
    ], 

    'useAcceptLanguageHeader' => true,
    'negotiateLocale' => true,
  
    'hideDefaultLocaleInURL' => false,
    'localesOrder' => [],
    
 
    'localesMapping' => [],
 
    'utf8suffix' => env('LARAVELLOCALIZATION_UTF8SUFFIX', '.UTF-8'),
 
    'urlsIgnored' => [
        '/admin',
        '/admin/*',
        '/Adminloginpage',
        '/logout',
        '/clear-cache',
        '/paymob/*',
        '/payment/*',
        '/checkout-direct',
        '/quick-order',
        '/_debugbar/*', // إذا كنت تستخدم debugbar
        '/api/*',       // إذا كان لديك APIs خارج Localization
    ],

    'httpMethodsIgnored' => ['POST', 'PUT', 'PATCH', 'DELETE'],
];
