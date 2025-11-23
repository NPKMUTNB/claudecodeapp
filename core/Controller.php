<?php

class Controller {

    protected function view($view, $data = []) {
        extract($data);

        $viewPath = __DIR__ . '/../app/views/' . $view . '.php';

        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            die("View not found: " . $view);
        }
    }

    protected function redirect($path) {
        header("Location: " . BASE_URL . $path);
        exit();
    }

    protected function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    protected function requireAuth() {
        if (!$this->isLoggedIn()) {
            $this->redirect('/auth/login');
        }
    }
}
