<?php
// index.php

// 1. ПІДКЛЮЧЕННЯ АВТОЗАВАНТАЖЕННЯ COMPOSER (Обов'язково для Parsedown)
require_once 'vendor/autoload.php';

// 2. ПІДКЛЮЧЕННЯ КОНТРОЛЕРА
require_once 'controllers/BlogController.php';

// 3. ІНІЦІАЛІЗАЦІЯ ТА ВИКЛИК ДІЇ
$controller = new BlogController();
$controller->showAllPosts();