<?php
// app/config/db.php

class DB {
  private static $instance = null;

  public static function connect() {
    if (!self::$instance) {
      $env = require __DIR__ . "/env.php";

      $host = $env["DB_HOST"];
      $dbname = $env["DB_NAME"];
      $user = $env["DB_USER"];
      $pass = $env["DB_PASS"];

      try {
        self::$instance = new PDO(
          "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
          $user,
          $pass,
          [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
          ]
        );
      } catch (PDOException $e) {
        die("DB Error: " . $e->getMessage());
      }
    }

    return self::$instance;
  }
}
