<?php
class Middleware
{
    protected $baseUrl;
    public static function auth()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: ".BASE_URL."/login");
            exit();
        }
    }

    public static function role($role)
    {
        if ($_SESSION['role'] !== $role) {
            header("Location: ".BASE_URL."/unauthorized");
            exit();
        }
    }
}