<?php
class App {
    protected $controller = 'AuthController';
    protected $method = 'login';
    protected $params = [];

    public function __construct() {
        $url = $this->parseUrl();

        if (empty($url)) {
            // Default routing based on user session
            if (isset($_SESSION['user_id'])) {
                if ($_SESSION['user_role'] === 'admin') {
                    $this->controller = 'AdminController';
                    $this->method = 'dashboard';
                } else {
                    $this->controller = 'EmployeeController';
                    $this->method = 'dashboard';
                }
            } else {
                $this->controller = 'AuthController';
                $this->method = 'login';
            }
        } else {
            $controllerName = ucfirst($url[0]) . 'Controller';
            if (file_exists('../app/controllers/' . $controllerName . '.php')) {
                $this->controller = $controllerName;
                unset($url[0]);
            } else {
                // If controller doesn't exist, route to ErrorController
                $this->controller = 'ErrorController';
                $this->method = 'index';
            }
        }

        // Require and instantiate controller
        if (file_exists('../app/controllers/' . $this->controller . '.php')) {
            require_once '../app/controllers/' . $this->controller . '.php';
        } else {
            require_once '../app/controllers/ErrorController.php';
            $this->controller = 'ErrorController';
            $this->method = 'index';
        }

        $this->controller = new $this->controller;

        // Process method
        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            } else {
                // Route to error index if method not found
                require_once '../app/controllers/ErrorController.php';
                $this->controller = new ErrorController();
                $this->method = 'index';
            }
        }

        // Params
        $this->params = $url ? array_values($url) : [];

        // Run
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    private function parseUrl() {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
        return [];
    }
}
