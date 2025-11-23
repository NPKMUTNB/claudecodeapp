<?php

class AuthController extends Controller {

    public function login() {
        // If already logged in, redirect to home
        if ($this->isLoggedIn()) {
            $this->redirect('/home');
        }

        $data = [
            'title' => 'Login',
            'error' => '',
            'username' => '',
        ];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Sanitize POST data
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $username = trim($_POST['username']);
            $password = trim($_POST['password']);

            $data['username'] = $username;

            // Validate inputs
            if (empty($username) || empty($password)) {
                $data['error'] = 'Please fill in all fields';
                $this->view('auth/login', $data);
                return;
            }

            // Attempt login
            $userModel = new User();
            $user = $userModel->login($username, $password);

            if ($user) {
                // Create session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];

                $this->redirect('/home');
            } else {
                $data['error'] = 'Invalid username or password';
            }
        }

        $this->view('auth/login', $data);
    }

    public function register() {
        // If already logged in, redirect to home
        if ($this->isLoggedIn()) {
            $this->redirect('/home');
        }

        $data = [
            'title' => 'Register',
            'error' => '',
            'success' => '',
            'username' => '',
            'email' => '',
        ];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Sanitize POST data
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $username = trim($_POST['username']);
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);
            $confirmPassword = trim($_POST['confirm_password']);

            $data['username'] = $username;
            $data['email'] = $email;

            // Validate inputs
            if (empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
                $data['error'] = 'Please fill in all fields';
                $this->view('auth/register', $data);
                return;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $data['error'] = 'Invalid email format';
                $this->view('auth/register', $data);
                return;
            }

            if (strlen($password) < 6) {
                $data['error'] = 'Password must be at least 6 characters';
                $this->view('auth/register', $data);
                return;
            }

            if ($password !== $confirmPassword) {
                $data['error'] = 'Passwords do not match';
                $this->view('auth/register', $data);
                return;
            }

            // Attempt registration
            $userModel = new User();
            if ($userModel->register($username, $email, $password)) {
                $data['success'] = 'Registration successful! You can now login.';
                $data['username'] = '';
                $data['email'] = '';
            } else {
                $data['error'] = 'Username or email already exists';
            }
        }

        $this->view('auth/register', $data);
    }

    public function logout() {
        // Destroy session
        session_unset();
        session_destroy();

        $this->redirect('/auth/login');
    }
}
