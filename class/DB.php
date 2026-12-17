<?php

namespace App;

class DB
{
    private $host = "localhost";
    private $username = "root";
    private $password = "root";
    private $database = "todo_list";

    public $connection;

    public function __construct()
    {
        $this->connection = new \mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->database,
            8889 
        );
    }
    public function check(){
        if ($this->connection->connect_error) {
            die("Connection failed");
        }

        echo "Connected successfully";
    }
}