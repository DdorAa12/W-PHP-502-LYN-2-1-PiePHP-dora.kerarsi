<?php
spl_autoload_register(function ($className) {
    $dirs = [
        '',
        'Core/',
        'src/',
        'Core/Model/',
        'Core/Controller/',
        'Core/View/'
    ];

    foreach ($dirs as $dir) {
        $filePath = __DIR__ . '/' . $dir . str_replace('\\', '/', $className) . '.php';

        if (file_exists($filePath)) {
            require_once $filePath;
            return;
        }
    }
});
