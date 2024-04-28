<?php
namespace src\Controller;


class UserController extends \Core\Controller
{
    
    public function registerAction()
    {
        $cmdp = password_hash($_POST['password'], PASSWORD_DEFAULT);
        echo 'yes';
        \Model\UserModel::insert_user($_POST['email'], $cmdp);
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
