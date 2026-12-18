<?php
if (file_exists(__DIR__ . "/config.local.php")) {
    require_once __DIR__ . "/config.local.php";
} else {
    define("HOST", "sql205.infinityfree.com");
    define("DATABASE", "bookstore");
    define("USERNAME", "if0_43724345");
    define("PASSWORD", "y9BPM1Lk5Z");
}