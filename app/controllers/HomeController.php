<?php

class HomeController extends Controller {

    public function index() {
        // Require authentication
        $this->requireAuth();

        $userModel = new User();
        $user = $userModel->getUserById($_SESSION['user_id']);

        $data = [
            'title' => 'Dashboard',
            'user' => $user,
        ];

        $this->view('home/index', $data);
    }
}
