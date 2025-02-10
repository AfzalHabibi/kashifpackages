<?php
// app/core/BaseController.php

class BaseController
{
    /**
     * Render a view with optional data.
     *
     * @param string $view
     * @param array $data
     */
    public function view($view, $data = [])
    {
        $viewFile = __DIR__ . '/../app/views/' . $view . '.php';

        // Check if the view file exists
        if (!file_exists($viewFile)) {
            $this->handleError("View '$view' does not exist.");
            return;
        }

        // Extract data for the view
        if (!empty($data)) {
            extract($data);
        }

        // Include the view file
        require_once $viewFile;
    }

    /**
     * Load a model.
     *
     * @param string $model
     * @return object
     */
    public function model($model)
    {
        $modelFile = __DIR__ . '/../app/models/' . $model . '.php';

        // Check if the model file exists
        if (!file_exists($modelFile)) {
            $this->handleError("Model '$model' does not exist.");
            return null;
        }

        // Include the model file and create an instance
        require_once $modelFile;
        return new $model();
    }

    /**
     * Redirect to a specific URL.
     *
     * @param string $url
     */
    protected function redirect($url)
    {
        header("Location: " . BASE_URL . $url);
        exit;
    }

    /**
     * Validate input data against rules.
     *
     * @param array $rules
     * @param array $data
     * @return array
     */
    protected function validate($rules, $data)
    {
        $errors = [];

        foreach ($rules as $field => $rule) {
            $value = $data[$field] ?? null;

            // Check for required fields
            if (isset($rule['required']) && $rule['required'] && empty($value)) {
                $errors[$field] = $rule['message'] ?? "{$field} is required.";
            }

            // Check for unique fields
            if (isset($rule['unique']) && !empty($value)) {
                $model = $this->model($rule['unique']['model']);
                $method = $rule['unique']['method'];
                $existingRecord = $model->$method($value);

                if ($existingRecord) {
                    $errors[$field] = $rule['unique']['message'] ?? "{$field} already exists.";
                }
            }

            // Add more validation rules as needed (e.g., min_length, max_length, etc.)
        }

        return $errors;
    }

    /**
     * Handle exceptions and errors.
     *
     * @param string $message
     */
    protected function handleError($message)
    {
        // Log the error
        error_log($message);

        // Set an error message for the user
        $_SESSION['error_message'] = $message;

        // Redirect to the dashboard
        $this->redirect('/dashboard');
    }

    /**
     * Redirect the user back to the previous page.
     */
    protected function redirectBack()
    {
        // Check if the HTTP_REFERER header is set
        if (isset($_SERVER['HTTP_REFERER'])) {
            // Redirect to the previous page
            header("Location: " . $_SERVER['HTTP_REFERER']);
        } else {
            // Fallback to the dashboard if HTTP_REFERER is not set
            $this->redirect('/dashboard');
        }
        exit;
    }

    /**
     * Execute a callback within a try-catch block for error handling.
     *
     * @param callable $callback
     * @param array $params
     * @return mixed
     */
    protected function tryCatch(callable $callback, array $params = [])
    {
        try {
            // Execute the callback and pass any parameters
            return call_user_func_array($callback, $params);
        } catch (Exception $e) {
            // Log the exception
            print_r($e->getMessage());
            die();
            error_log($e->getMessage());

            // Set an error message in the session for the view
            // $_SESSION['errors'] = $e->getMessage();
            $_SESSION['errors'] = [$e->getMessage()]; // Wrap the message in an array


            // Handle the exception (redirect back or show a custom error page)
            $this->handleError($e->getMessage());
        }
    }
}