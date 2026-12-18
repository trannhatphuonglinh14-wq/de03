<?php
if (file_exists(__DIR__ . "/config.local.php")) {
    require_once __DIR__ . "/config.local.php";
} else {
    define("HOST", "localhost");
    define("DATABASE", "bookstore");
    define("USERNAME", "root");
    define("PASSWORD", "");
}