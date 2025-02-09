<?php

class App
{
    protected $controller = 'HomeController';
    protected $method = 'index';
    protected $params = [];
    protected $routes = [];
    protected $baseUrl = BASE_URL;
    protected $roleModel;

    public function __construct()
    {
        // Initialize params as an empty array
        $this->params = [];
        
        // Load routes
        $this->routes = require_once __DIR__ . '/../routes/web.php';
        require_once __DIR__ . '/../app/models/Permission.php';
        require_once __DIR__ . '/../app/models/Role.php';
        require_once __DIR__ . '/Gate.php';
        require_once __DIR__ . '/Middleware.php';
        $this->roleModel = new Role();
    
        // Parse the requested URL
        $requestedUrl = $this->getRequestedUrl();
        $routeFound = false;
        // Check if the requested URL exists in the defined routes
        if (isset($this->routes[$requestedUrl])) {
            $route = $this->routes[$requestedUrl];
            
            
            $this->authenticateRoute($route);
            
            $this->controller = $route['controller'];
            
            
            $this->method = $route['method'];
           
            $routeFound = true;
            
        } else {
            // Route not found, check for dynamic routes
            foreach ($this->routes as $routePattern => $route) {
               
                $pattern = '#^' . str_replace(['{id}'], ['(\d+)'], $routePattern) . '$#';
                if (preg_match($pattern, $requestedUrl, $matches)) {
                    
                    $this->authenticateRoute($route);
                    
                    $this->controller = $route['controller'];
                    $this->method = $route['method'];
                    $this->params = ['id' => $matches[1]]; // Set dynamic params
                    $routeFound = true;
                    break;
                }
            }
        }
    
        if (!$routeFound) {
            // Show 404 error page if route is not defined
            require_once __DIR__ . '/../app/views/error_pages/err_404.php';
            exit();
        }
    
        // Load the controller
        
        require_once __DIR__ . '/../app/controllers/' . $this->controller . '.php';
        
        $this->controller = new $this->controller;
        

        // Merge route params with $_GET params
        $allParams = array_merge($this->params, $_GET);

        // Call the method with parameters (if any)
        call_user_func_array([$this->controller, $this->method], [$allParams]);
    }

    private function getRequestedUrl()
    {
        // Get the full request URL, excluding the base URL (e.g., /pos_inventory_system)
        $url = isset($_SERVER['REQUEST_URI']) ? rtrim($_SERVER['REQUEST_URI'], '/') : '/';
        
        // Remove the base path if it exists
        if (strpos($url, $this->baseUrl) === 0) {
            $url = substr($url, strlen($this->baseUrl));
           
        }

        // Check if there's a query string and append it to the URL
        if (strpos($url, '?') !== false) {
            $url = substr($url, 0, strpos($url, '?'));
        }
        
        return $url === '' ? '/' : $url;

    }

    private function authenticateRoute($route)
    {
        // Define public routes
        $publicRoutes = ['/login', '/logout', '/authenticate', '/unauthorized', '/error_404'];
        
        // Get the requested URL
        $requestedUrl = $this->getRequestedUrl();
        

        // Skip middleware and permission checks for public routes
        if (in_array($requestedUrl, $publicRoutes)) {
            return; // Allow access without checks
        }

        // Apply middleware for protected routes
        if (isset($route['middleware'])) {
            
            foreach ($route['middleware'] as $middleware) {
                
                if ($middleware === 'auth') {
                    Middleware::auth(); // Ensure the user is authenticated
                }
            }
        }
        // Load the static permissions array
        $permissions = require_once __DIR__ . '/../config/permissions.php';
       
        // Get the permission name for the requested route
        $permissionName = $this->getPermissionNameForRoute($requestedUrl, $permissions);
       
       
        if ($permissionName) {
            
            // Check if the user has the 'allowAll' permission
            // if (Gate::allows('allowAll')) {
            //     var_dump("hj");
            //     die;
            //     return; // Allow access without further checks
            // }

            // Check if the user has the permission to access the route
            // if (!Gate::allows($permissionName)) {
                
                // $allowedPermissions = $this->roleModel->getPermissionsByRoleId($_SESSION['role_id']);
                // if ($allowedPermissions) {
                //     echo "<script>
                //     alert('You are not allowed to this Route. Redirecting to Dashboard.');
                //     window.location.href = '$this->baseUrl/dashboard';
                // </script>";
                //     exit();
                // }
                // header("Location: $this->baseUrl/unauthorized");
                // exit();
            // }
        }
    }

    private function getPermissionNameForRoute($requestedUrl, $permissions)
    {
        // Check if the requested URL exists in the permissions array
        if (isset($permissions[$requestedUrl])) {
            return $permissions[$requestedUrl];
        }
        // Check for dynamic routes (e.g., routes with {id})
        foreach ($permissions as $routePattern => $permissionName) {
            $pattern = '#^' . str_replace(['{id}'], ['(\d+)'], $routePattern) . '$#';
            if (preg_match($pattern, $requestedUrl, $matches)) {
                return $permissionName;
            }
        }

        return null;
    }
}