<?php 
namespace Model;
include '..\Core\Database.php';
use Core\Query;
class UserModel{
    static function insert_user($mail, $mdp)
    {
        $in = new Query();
        $in->setQuery("insert into users (email , password)
        values ('" . $mail. " ' , '" . $mdp . "')");
        $in->result();
    }

}