<?php

session_start();

// PDO Connection with SQLite3
$pdo = null;
try {
  $pdo = new PDO("sqlite:database/database.db");
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  echo $e->getMessage();
  exit();
}
//$pdo = null;

$pdo->exec("CREATE TABLE IF NOT EXISTS users(id INTEGER PRIMARY KEY, name TEXT, email TEXT UNIQUE, password TEXT)");
