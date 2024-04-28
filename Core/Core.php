<?php
namespace Core;

// include 'Router.php';

class Core
{
    public $details;
    public function run()
    {
        // echo __CLASS__ . " [ OK ] " . PHP_EOL;
        require_once (__DIR__ . '/../src/routes.php');
        $this->details = \Router::get($_SERVER['REQUEST_URI']);

        //routeur static 
        // if ($this->details) {
        //     $controller = ucfirst($this->details['controller']) . 'Controller';
        //     $methode = $this->details['action'] . 'Action';
        //     $controllerpath = '\\src\\Controller\\' . $controller;
        //     echo $controllerpath;
        //     $rurl = new $controllerpath;
        //     $rurl->$methode();
        // }

        //routeur dynamique/hybride 

        $url = $_SERVER['REQUEST_URI'];
        $params = explode("/", $url);

        if (isset($_GET['c']) && isset($_GET['a'])) {
            $controller = ucfirst($_GET['c']) . 'Controller';
            $methode = $_GET['a'] . 'Action';
        } elseif (isset($_POST['c']) && isset($_POST['a'])) {
            $controller = ucfirst($_POST['c']) . 'Controller';
            $methode = $_POST['a'] . 'Action';
        } elseif (count($params) > 2) {
            $controller = ucfirst($params[1]) . 'Controller';
            $methode = $params[2] . 'Action';
        } else {
            $route = \Router::get($url);
            if (isset($route['action'])) {
                $controller = ucfirst($route['controller']) . 'Controller';
                $methode = $route['action'] . 'Action';
            }
            //  elseif (!(isset($route['action']))) {
            //     $controller = ucfirst($route['controller']) . 'Controller';
            //     $methode = 'indexAction';
            // } 
            else {
                echo $route;
            }
        }
        $controllerpath = '\\src\\Controller\\' . $controller;
        $rurl = new $controllerpath;
        $rurl->$methode();
    }
}
