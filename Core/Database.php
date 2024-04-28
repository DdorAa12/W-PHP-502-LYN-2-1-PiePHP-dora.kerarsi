<?php

namespace Core;

use PDO;
use PDOException;

class Database
{
    public const M = 'Pie';
    private $query;
    private $db;

    public function setQuery($query)
    {
        $this->query = $query;
    }

    public function getQuery()
    {
        return $this->query;
    }
    public function connect()
    {
        try {
            $this->db = new PDO("mysql:host=localhost;dbname=" . self::M, "dorak", "dora");
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "database indisponible" . $e->getMessage();
        }
    }
    public function result()
    {
        $this->connect();
        return ($this->db->query($this->query)->fetchALL(PDO::FETCH_ASSOC));
    }
}

// $db = new Database();
// $db->connect();
// $db->setQuery('select * from users');
// print_r($db->result());