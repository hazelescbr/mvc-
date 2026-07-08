<?php

namespace App\Models;

use mysqli;

class Contact{
    protected $db_host = 'localhost';
    protected $db_user = 'root';
    protected $db_pass = '1234';
    protected $db_name = 'mvc';

    public function connection(){
    new mysqli($this->db_host, $this->db_user, $this->db_pass, $this->db_name);
    }
} 