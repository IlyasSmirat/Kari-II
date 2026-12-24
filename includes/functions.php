<?php

require_once __DIR__ . '/../config/db.php';

function db(){
    global $pdo;

    return $pdo;
}

function redirect($url){
    header("location: $url");
    exit;
}

function e($value){
    return htmlspecialchars($value, ENT_QUOTES, 'utf-8');
}