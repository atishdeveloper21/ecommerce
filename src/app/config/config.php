<?php

define("DB_HOST", "ecommerce_db");
define("DB_NAME", "ecommerce");
define("DB_USER", "root");
define("DB_PASS", "root");

spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/../core/' . $class . '.php',
        __DIR__ . '/../controllers/' . $class . '.php',
        __DIR__ . '/../models/' . $class . '.php'
    ];

    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
        }
    }
});
