<?php 
namespace Model;
include '..\Core\Database.php';
use Core\Database;
class UserModel{
    static function insert_user($mail, $mdp)
    {

        $in = new Database();
        $in->setQuery("insert into users (email , password)
        values ('" . $mail. " ' , '" . $mdp . "')");
        $in->result();
        echo 'inscription réussie';
        return 1;
    }

}