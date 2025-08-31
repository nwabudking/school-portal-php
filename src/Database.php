<?php
class Database {
  private $pdo;
  public function __construct($config) {
    $dsn = "mysql:host={$config['db']['host']};dbname={$config['db']['name']};charset={$config['db']['charset']}";
    $this->pdo = new PDO($dsn, $config['db']['user'], $config['db']['pass'], [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
  }
  public function pdo() { return $this->pdo; }
}
