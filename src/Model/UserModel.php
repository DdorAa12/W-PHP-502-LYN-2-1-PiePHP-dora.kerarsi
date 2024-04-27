<?php 
namespace Model;
include '..\Core\Database.php';
use Db\Query;
class UserModel{
    static function insert_user($mail, $mdp)
    {
        $in = new Query();
        $in->setQuery("insert into user (nom, prenom, dn , ville , mail , status)
        values ('" . $mail. " ' , '" . $mdp . "')");
        $in->result();
    }

}