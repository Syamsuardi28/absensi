<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Load Configuration
require_once '../app/config/config.php';

// Class Autoloader
spl_autoload_register(function($className) {
    if (file_exists('../app/core/' . $className . '.php')) {
        require_once '../app/core/' . $className . '.php';
    } elseif (file_exists('../app/models/' . $className . '.php')) {
        require_once '../app/models/' . $className . '.php';
    }
});

// Initialize Router
$app = new App();
