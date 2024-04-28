<?php
namespace src\Controller;


class UserController extends \Core\Controller
{

    public function registerAction()
    {
        $cmdp = password_hash($_POST['password'], PASSWORD_DEFAULT);
        // \Model\UserModel::insert_user($_POST['email'], $cmdp);
        $reg = \Model\UserModel::save($_POST['email'], $cmdp);
        if ($reg == 1) {
            $this->render('login');
        } else {
            echo 'un problème est survenue, veuillez réesseyez';
        }
    }

    public function addAction()
    {
        // echo 'User Controller ,methode add';
        $this->render('register');
    }

    public function loginAction()
    {
        if(\Model\UserModel::login($_POST['lemail'], $_POST['lpassword'])){
           echo  $_POST['lemail'] . ' connexion réussie';
        }else{
            echo "une erreur c'est produite lors de votre connexion";
        };

    }
    // public function indexAction(){
    //     echo 'indexAction du UserController';
    // }
}
