<?php
$pdo = new PDO(
    "mysql:host=my-site.local;dbname=rgr_gainullina_news;charset=utf8mb4",
    "root",
    "root",
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
