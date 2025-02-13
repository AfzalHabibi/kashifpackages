<?php

class UserController extends BaseController
{
    private $userModel;
    private $roleModel;
    private $auditLogModel;

    public function __construct()
    {
        $this->userModel = $this->model('User');
        $this->roleModel = $this->model('Role');
        $this->auditLogModel = $this->model('AuditLog');
    }

    public function index()
    {
        $this->tryCatch(function () {
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = PAGINATION_LIMIT; // Use PAGINATION_LIMIT constant
            $offset = ($page - 1) * $limit;

            $users = $this->userModel->getPaginated($limit, $offset);
            $totalUsers = $this->userModel->getTotalCount();
            $totalPages = ceil($totalUsers / $limit);

            $this->view('users/index', [
                'users' => $users,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        });
    }

    public function create()
    {
        $this->tryCatch(function () {
            $roles = $this->roleModel->getAll();
            $this->view('users/create', ['roles' => $roles]);
        });
    }

    public function store()
    {
        $this->tryCatch(function () {
            // Validate input data
            $rules = [
                'user_name' => [
                    'required' => true,
                    'message' => 'User Name is required.',
                ],
                'password' => [
                    'required' => true,
                    'message' => 'Password is required.',
                ],
                'confirmPassword' => [
                    'required' => true,
                    'message' => 'Confirm Password is required.',
                    'match' => 'password',
                ],
            ];

            $errors = $this->validate($rules, $_POST);

            if (!empty($errors)) {
                $roles = $this->roleModel->getAll();
                $this->view('users/create', ['errors' => $errors, 'roles' => $roles]);
                return;
            }

            // Check if the username already exists
            if ($this->userModel->findByUsername($_POST['user_name'])) {
                $errors['user_name'] = 'User Name already exists.';
                $roles = $this->roleModel->getAll();
                $this->view('users/create', ['errors' => $errors, 'roles' => $roles]);
                return;
            }

            // Hash the password
            $hashedPassword = password_hash($_POST['password'], PASSWORD_BCRYPT);

            // Prepare data for insertion
            $data = [
                'user_name' => $_POST['user_name'],
                'password' => $hashedPassword,
                'role_id' => intval($_POST['role_id']),
                'email' => $_POST['email'],
                'active' => intval($_POST['active']),
                'created_by' => $_SESSION['user_id'],
            ];

            $rowId = $this->userModel->create($data);

            // Log the action
            $this->auditLogModel->log(
                'users',
                $rowId,
                'create',
                $_SESSION['user_id'],
                null,
                $data
            );

            $_SESSION['success_message'] = 'User created successfully!';
            $this->redirect('/users/view');
        });
    }

    public function single($id)
    {
        $this->tryCatch(function () use ($id) {
            $user = $this->userModel->getById($id["id"]);
            echo json_encode($user);
            exit;
        });
    }

    public function getById($id)
    {
        $this->tryCatch(function () use ($id) {
            return $this->userModel->getById($id["id"]);
        });
    }

    public function edit($id)
    {
        $this->tryCatch(function () use ($id) {
            $roles = $this->roleModel->getAll();
            $currentuser  = $this->userModel->getById($id["id"]);
            $this->view('users/edit', ['currentuser' => $currentuser , 'roles' => $roles]);
        });
    }

    public function update($id)
    {
        $this->tryCatch(function () use ($id) {
            // Validate input data
            $rules = [
                'user_name' => [
                    'required' => true,
                    'message' => 'User Name is required.',
                ],
            ];

            $errors = $this->validate($rules, $_POST);

            // Check if the username already exists
            $existingUser = $this->userModel->findByUsername($_POST['user_name']);
            if ($existingUser && $existingUser['user_id'] != $id["id"]) {
                $errors['user_name'] = 'User Name already exists.';
            }

            // Validate password if provided
            if (!empty($_POST['oldpassword']) || !empty($_POST['newpassword']) || !empty($_POST['confirmPassword'])) {
                $storedPassword = $this->userModel->getById($id["id"])['password'];

                if (empty($_POST['oldpassword']) || !password_verify($_POST['oldpassword'], $storedPassword)) {
                    $errors['oldpassword'] = 'Incorrect old password.';
                }

                if ($_POST['newpassword'] !== $_POST['confirmPassword']) {
                    $errors['confirmPassword'] = 'New password and confirmation do not match.';
                }
            }

            if (!empty($errors)) {
                $_SESSION["errors"] = $errors;
                $this->redirect('/users/edit/' . $id["id"]);
                return;
            }

            // Use the new password if provided, otherwise keep the old one
            $finalPassword = !empty($_POST['newpassword']) 
                ? password_hash($_POST['newpassword'], PASSWORD_BCRYPT) 
                : $this->userModel->getById($id["id"])['password'];

            // Prepare data for update
            $data = [
                'user_name' => $_POST['user_name'],
                'password' => $finalPassword,
                'role_id' => intval($_POST['role_id']),
                'email' => $_POST['email'],
                'active' => intval($_POST['active']),
                'updated_by' => $_SESSION['user_id'],
            ];

            $this->userModel->update($id["id"], $data);

            // Log the action
            $newData = $this->userModel->getById($id["id"]);
            $this->auditLogModel->log(
                'users',
                $id["id"],
                'update',
                $_SESSION['user_id'],
                $this->userModel->getById($id["id"]),
                $newData);

            $_SESSION['success_message'] = 'User updated successfully!';
            $this->redirect('/users/view');
        });
    }

    public function delete($id)
    {
        $this->tryCatch(function () use ($id) {
            $user = $this->userModel->getById($id["id"]);
            $this->userModel->delete($id["id"]);

            // Log the action
            $this->auditLogModel->log(
                'users',
                $id["id"],
                'delete',
                $_SESSION['user_id'],
                $user,
                null);

            $_SESSION['success_message'] = 'User deleted successfully!';
            $this->redirect('/users/view');
        });
    }
    public function logs()
    {
    
        $this->tryCatch(function () {
            // Fetch logs for orders, products, and purchases
            // $usersLogs = $this->auditLogModel->getLogsByTable('users');
            $external_usersLogs = $this->auditLogModel->getLogsByTable('external_users');
    
            // Combine all logs into a  single array
            $Logs = array_merge($external_usersLogs);
    
            // Sort logs by created_at timestamp (most recent first)
            usort($Logs, function ($a, $b) {
                return strtotime($b['created_at']) - strtotime($a['created_at']);
            });
            // Pass logs to the view
            $this->view('users/logs', ['logs' => $Logs]);
        });
    }
}