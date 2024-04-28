<?php
namespace Core;

class Controller
{
    public $_render;
    public static function indexAction()
    {
    }
    protected function render($view)
    {
        // header('Location: src/View/index.php');
        // extract($scope);
        preg_match('/([^\/]+)Controller$/', basename(get_class($this)), $matches);
        $f = str_replace('\\Controller\\', '/View/', $matches[1]) . '/' . $view . '.php';
        if (file_exists($f)) {
            ob_start () ;
            include ( $f ) ;
            $view = ob_get_clean ();
            ob_start () ;
            include ('src/View/index.php');
            // self :: $_render = ob_get_clean () ;
            // echo self::$_render;
        }
    }
}