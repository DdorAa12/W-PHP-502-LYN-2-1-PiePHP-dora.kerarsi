<?php
namespace src\Controller;


class UserController extends \Core\Controller
{
    public function register($mail, $mdp)
    {
        $cmdp = crypt($mdp);
        \Model\UserModel::insert_user($mail, $cmdp);
    }

    public function addAction()
    {
        // echo 'User Controller ,methode add';
        $this->render('register');
    }

    // public function indexAction(){
    //     echo 'indexAction du UserController';
    // }
}
