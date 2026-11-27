<?php
spl_autoload_register(function ($class) {
    $baseDir = __DIR__;
    $paths = [
        $baseDir . '/utils/' . $class . '.php',
        $baseDir . '/persistence/' . $class . '.php',
        $baseDir . '/persistence/entity/' . $class . '.php',
        $baseDir . '/persistence/repository/' . $class . '.php',
        $baseDir . '/controller/' . $class . '.php',
        $baseDir . '/' . $class . '.php',
    ];

    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});