<?php
namespace Model;

include '..\Core\Database.php';
use Core\Database;

class UserModel
{
    static function save($mail, $mdp)
    {

        $in = new Database();
        $in->setQuery("insert into users (email , password)
        values ('" . $mail . " ' , '" . $mdp . "')");
        $in->result();
        echo 'inscription réussie';
        return 1;
    }

    static function login($mail, $mdp)
    {
        $log = new Database();
        $log->setQuery('select password from users where email like "%' . $mail . '%"');
        $pass = $log->result();
        return password_verify($mdp, $pass[0]['password']);
    }

}