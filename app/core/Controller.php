<?php
class Controller {
    // Render view file
    public function view($view, $data = []) {
        // Extract data array elements into local variables
        if (!empty($data)) {
            extract($data);
        }

        $viewPath = '../app/views/' . $view . '.php';
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            die("View $view not found.");
        }
    }

    // Load model class
    public function model($model) {
        $modelPath = '../app/models/' . $model . '.php';
        if (file_exists($modelPath)) {
            require_once $modelPath;
            return new $model();
        } else {
            die("Model $model not found.");
        }
    }

    // JSON response helper
    public function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    // Redirect helper
    public function redirect($path) {
        header('Location: ' . BASEURL . '/' . ltrim($path, '/'));
        exit;
    }
}
