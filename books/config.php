<?php
ini_set('display_errors',1); ini_set('display_startup_errors',1); error_reporting(E_ALL);
session_start();
$host='localhost'; $dbname='bookly_db'; $user='root'; $pass='';
try {
  $pdo = new PDO("mysql:host=$host;charset=utf8", $user, $pass, [
    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC
  ]);
  $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
  $pdo->exec("USE `$dbname`");
  $pdo->exec("CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), email VARCHAR(150) UNIQUE, password VARCHAR(255), is_member TINYINT(1) DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB");
  $pdo->exec("CREATE TABLE IF NOT EXISTS books (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT, book_name VARCHAR(255), author_name VARCHAR(255), filename VARCHAR(255), original_name VARCHAR(255), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB");
  $pdo->exec("CREATE TABLE IF NOT EXISTS memberships (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT, start_date DATE, end_date DATE, bank VARCHAR(150), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB");
  $pdo->exec("CREATE TABLE IF NOT EXISTS orders (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT, book_name VARCHAR(255), format_type ENUM('hardcopy','softcopy','cd') DEFAULT 'softcopy', postal_address TEXT, contact_number VARCHAR(60) DEFAULT NULL, status VARCHAR(100) DEFAULT 'on the way', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB");
} catch (PDOException $e) { die('DB error: '.$e->getMessage()); }
function is_logged_in(){ return isset($_SESSION['user_id']); }
function current_user($pdo){ if(!is_logged_in()) return null; $s=$pdo->prepare('SELECT * FROM users WHERE id=?'); $s->execute([$_SESSION['user_id']]); return $s->fetch(); }
?>