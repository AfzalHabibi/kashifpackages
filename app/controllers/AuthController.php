<?php
require_once __DIR__ . '/../models/User.php';

class AuthController extends Controller
{
    private $base_url = BASE_URL;
    public function login()
    {

        if (isset($_SESSION['user_id'])) {
            header("Location: $this->base_url/dashboard");
            exit();
        }

        $this->view("auth/login");
    }

    public function authenticate()
    {
        $userModel = new User();


        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['user_name']);
            $password = trim($_POST['password']);
            // Validate input

            if (empty($username) || empty($password)) {
                $_SESSION['error'] = "Username and password are required.";
                header("Location: $this->base_url/login");
                exit();
            }

            // Find user by username
            $user = $userModel->findByUsername($username);
            // Check if user exists and passwords match
            if ($user && password_verify($password, $user['password']) && $user['active'] == 1) {

                // Set session variables
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['user_name'] = $user['user_name'];
                $_SESSION['role_id'] = $user['role_id']; // Store user role in session
                
                //save last login date
                $userModel->updateLastLogin($user['user_id'], ['last_login_date' => date('Y-m-d H:i:s')]);

                // Redirect to dashboard based on role
                header("Location: $this->base_url/dashboard");
                exit();
            } else {
                // Redirect back with an error message
                $_SESSION['error'] = "Invalid username or password.";
                header("Location: $this->base_url/login");
                exit();
            }
        }
    }

    public function logout()
    {
        // Clear session and redirect to login page
        session_unset();
        session_destroy();
        header("Location: $this->base_url/login");
        exit();
    }
}
