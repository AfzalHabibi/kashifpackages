<?php

class RoleController extends BaseController
{
    private $roleModel;
    private $permissionModel;
    private $auditLog;

    public function __construct()
    {
        $this->roleModel = $this->model('Role');
        $this->permissionModel = $this->model('Permission');
        $this->auditLog = $this->model('AuditLog');
    }

    public function index()
    {
        $this->tryCatch(function () {
            $roles = $this->roleModel->getAll();
            $this->view('roles/index', ['roles' => $roles]);
        });
    }

    public function create()
    {
        $this->tryCatch(function () {
            $this->view('roles/create');
        });
    }

    public function store()
    {
        $this->tryCatch(function () {
            // Validate input data
            $rules = [
                'roleName' => [
                    'required' => true,
                    'message' => 'Role name is required.',
                ],
            ];

            $errors = $this->validate($rules, $_POST);

            if (!empty($errors)) {
                $this->view('roles/create', ['errors' => $errors]);
                return;
            }

            $roleName = $_POST['roleName'];
            $existedRole = $this->roleModel->getByRoleName($roleName);

            if ($existedRole) {
                $errors['roleName'] = "Role already exists.";
                $this->view('roles/create', ['errors' => $errors]);
                return;
            }

            $data = [
                'name' => $_POST['roleName'],
                'description' => $_POST['description'],
            ];

            $rowId = $this->roleModel->create($data);

            // Log the action
            $this->auditLog->log(
                'roles',
                $rowId,
                'create',
                $_SESSION['user_id'],
                null,
                $data
            );

            $_SESSION['success_message'] = 'Role created successfully!';
            $this->redirect('/roles/view');
        });
    }

    public function getById($id)
    {
        $this->tryCatch(function () use ($id) {
            $role = $this->roleModel->getById($id["id"]);
            echo json_encode($role);
            exit;
        });
    }

    public function edit($id)
    {
        $this->tryCatch(function () use ($id) {
            $role = $this->roleModel->getById($id["id"]);
            
            // Prevent editing admin role
            if (strtolower($role['name']) === 'admin') {
                $_SESSION['error_message'] = 'Admin role cannot be modified!';
                $this->redirect('/roles/view');
                return;
            }

            $this->view('roles/edit', ['role' => $role]);
        });
    }

    public function update($id)
    {
        $this->tryCatch(function () use ($id) {
            $role = $this->roleModel->getById($id["id"]);
            
            // Prevent updating admin role
            if (strtolower($role['name']) === 'admin') {
                $_SESSION['error_message'] = 'Admin role cannot be modified!';
                $this->redirect('/roles/view');
                return;
            }

            // Validate input data
            $rules = [
                'name' => [
                    'required' => true,
                    'message' => 'Role Name is required.',
                ],
            ];

            $errors = $this->validate($rules, $_POST);

            if (!empty($errors)) {
                $role = $this->roleModel->getById($id["id"]);
                $this->view('roles/edit', ['role' => $role, 'errors' => $errors]);
                return;
            }

            $data = [
                'name' => $_POST['name'],
                'description' => $_POST['description'],
            ];

            $this->roleModel->update($id["id"], $data);

            // Log the action
            $newData = $this->roleModel->getById($id["id"]);
            $this->auditLog->log(
                'roles',
                $id["id"],
                'update',
                $_SESSION['user_id'],
                $this->roleModel->getById($id["id"]),
                $newData
            );

            $_SESSION['success_message'] = 'Role updated successfully!';
            $this->redirect('/roles/view');
        });
    }

    public function delete($id)
    {
        $this->tryCatch(function () use ($id) {
            $role = $this->roleModel->getById($id["id"]);
            
            // Check if trying to delete admin role
            if (strtolower($role['name']) === 'admin') {
                $_SESSION['error_message'] = 'Admin role cannot be deleted!';
                $this->redirect('/roles/view');
                return;
            }

            // Check if role is assigned to any user
            if ($this->roleModel->isRoleInUse($id["id"])) {
                $_SESSION['error_message'] = 'Cannot delete role because it is assigned to one or more users!';
                $this->redirect('/roles/view');
                return;
            }

            $this->roleModel->delete($id["id"]);

            // Log the action
            $this->auditLog->log(
                'roles',
                $id["id"],
                'delete',
                $_SESSION['user_id'],
                $role,
                null
            );

            $_SESSION['success_message'] = 'Role deleted successfully!';
            $this->redirect('/roles/view');
        });
    }

    public function assignPermissions($roleid)
    {
        $this->tryCatch(function () use ($roleid) {
            $roleId = $roleid["id"];

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $permissions = $_POST['permissions'] ?? [];
                $this->roleModel->assignPermissionsToRole($roleId, $permissions);

                $_SESSION['success_message'] = 'Permissions assigned successfully!';
                $this->redirect('/roles/view');
                return;
            }

            // Load the static permissions array
            $staticPermissions = require_once __DIR__ . '/../../config/permissions.php';

            $role = $this->roleModel->getById($roleId);
            $allPermissions = $this->getGroupedPermissions($this->permissionModel->getAllPermissions());
            
            $assignedPermissions = $this->roleModel->getPermissionsByRoleId($roleId);

            $this->view('roles/assignPermissions', [
                'role' => $role,
                'allPermissions' => $allPermissions,
                'assignedPermissions' => $assignedPermissions,
                'staticPermissions' => $staticPermissions, // Pass static permissions to the view
            ]);
        });
    }

    public function getGroupedPermissions($permissions)
    {
        $groupedPermissions = [
            'crud' => [],
            'nonCrud' => [],
        ];

        foreach ($permissions as $permission) {
            if (!isset($permission['name']) || !is_string($permission['name'])) {
                continue; // Skip invalid entries
            }
            // Check if permission follows the CRUD pattern (module_action)
            if (preg_match('/^(\w+?)_(create|edit|delete|view|detail|print|inventoryLogs|execution|executionList|ledger|mark|report|slip|pay|generate|create_challan)$/', $permission['name'], $matches)) {
                $module = $matches[1];
                $action = $matches[2];

                if (!isset($groupedPermissions['crud'][$module])) {
                    $groupedPermissions['crud'][$module] = [];
                }

                // Prevent duplicate actions
                if (!in_array($action, $groupedPermissions['crud'][$module])) {
                    $groupedPermissions['crud'][$module][] = $action;
                }
            } else {
                // If permission doesn't match CRUD pattern, add it to nonCrud
                $groupedPermissions['nonCrud'][$permission['name']] = true;
            }
        }

        return $groupedPermissions;
    }
}
