<?php
include '..\Core\Controller.php';
include '..\Model\UserModel.php';

Class UserController extends Controller{
    
    public function register($mail , $mdp){
        $cmdp = crypt($mdp);
        UserModel::insert_user($mail, $cmdp);
    }
}