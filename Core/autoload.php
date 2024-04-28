<?php

spl_autoload_register(function ($class) {
    $file = str_replace('\\', DIRECTORY_SEPARATOR, $class).'.php';
    $directories = [
        '',
        'Core/',
        'src/',
        'src/Controller/',
        'src/Model/',
        'src/View/'
    ];
    foreach ($directories as $directory){
        $fullPath = $directory . $file;
        if(file_exists($fullPath)){
            require_once $fullPath;
            break;
        }
    }
});
 