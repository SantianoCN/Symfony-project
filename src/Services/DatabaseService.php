<?php

namespace App\Services;

use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use PDO;
use PDOException;


class DatabaseService {
    private string $host;
    private string $dbName;
    private string $username;
    private string $password;

    public function __construct(private ParameterBagInterface $params) 
    {
        $this->host = $this->params->get('db_host');
        $this->username = $this->params->get('db_user');
        $this->password = $this->params->get('db_pass');
        $this->dbName = $this->params->get('db_name');
    }

    function connectDatabase(): PDO
    {
        $dsn = "mysql:host=$this->host;dbname=$this->dbName;charset=utf8mb4";
        $pdo = new PDO($dsn, $this->username, $this->password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo; 
    }
}