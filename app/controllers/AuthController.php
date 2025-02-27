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
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['user_name'] = $user['user_name'];
                $_SESSION['role_id'] = $user['role_id'];

                // Save last login date
                $userModel->updateLastLogin($user['user_id'], date('Y-m-d H:i:s'));

                // Capture IP address and user agent
                $ip_address = $_SERVER['REMOTE_ADDR'];
                $user_agent = $_SERVER['HTTP_USER_AGENT'];
                // Insert login history
                $_SESSION['login_history_id'] = $userModel->recordLogin($user['user_id'], $ip_address, $user_agent);
                // Store permissions in session
                $roleModel = new Role();
                $_SESSION['permissions'] = $roleModel->getPermissionsByRoleId($user['role_id']);
                
                // Redirect to dashboard
                header("Location: $this->base_url/dashboard");
                exit();
            } else {
                $_SESSION['error'] = "Invalid username or password.";
                header("Location: $this->base_url/login");
                exit();
            }
        }
    }
    public function logout()
    {
        if (isset($_SESSION['user_id']) && isset($_SESSION['login_history_id'])) {
            $userModel = new User();
            $userModel->recordLogout($_SESSION['login_history_id']);
        }
        session_unset();
        session_destroy();
        header("Location: $this->base_url/login");
        exit();
    }



}
