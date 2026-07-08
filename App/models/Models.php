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

public function connection(){
        $this->connection = new mysqli($this->db_host, $this->db_user, $this->db_pass, $this->db_name);

        if(!$this->connection){
            die('Error de conexion: ' . $this->connection->connect_error);
        }
    }

    public function query(){
        
    }
}

