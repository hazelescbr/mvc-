<?php

namespace App\Models;

use PDO;
use PDOException;

class Model
{
    protected $db_host = 'localhost';
    protected $db_user = 'root';
    protected $db_pass = '1234';
    protected $db_name = 'mini_framework';
    protected $connection;

    public function __construct()
    {
        $this->connection();
    }

    public function connection()
    {
        $connectionString = "mysql:host={$this->db_host};dbname={$this->db_name};charset=utf8";
        
        try {
            $this->connection = new PDO($connectionString, $this->db_user, $this->db_pass);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Error de conexión: " . $e->getMessage();
        }
    }
}