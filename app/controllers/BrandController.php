<?php

class BrandController extends BaseController
{
    private $brandModel;
    private $auditLog;
    private $BaseModel;

    public function __construct()
    {
        $this->brandModel = $this->model('Brand');
        $this->auditLog = $this->model('AuditLog');
        $this->BaseModel = new BaseModel;
    }

    public function index()
    {
        $this->tryCatch(function () {
            $brands = $this->brandModel->getAll();
            $this->view('brands/index', ['brands' => $brands]);
        });
    }

    public function create()
    {
        $this->tryCatch(function () {
            $this->view('brands/create');
        });
    }
    public function store()
    {
        
            $rules = [
                'brandName' => [
                    'required' => true,
                    'message' => 'Brand Name is required.',
                    'unique' => [
                        'model' => 'Brand',
                        'method' => 'getByName',
                        'message' => 'Brand Name already exists.',
                    ],
                ],
            ];

            $errors = $this->validate($rules, $_POST);

            if (!empty($errors)) {
                // Store form data and errors in the session
                $_SESSION['form_data'] = $_POST; // Save the submitted form data
                $_SESSION['errors'] = $errors;   // Save the validation errors
                // Redirect back to the form page
                $this->redirectBack();
                return;
            }

            // If validation passes, proceed with database insertion
            $data = [
                'brandName' => $_POST['brandName'],
                'created_by' => $_SESSION['user_id'],
            ];
            
            // Use tryCatch to handle database errors
            $this->tryCatch(function () use ($data) {
                $rowId = $this->BaseModel->GenericGetRowId("brands");
                $this->brandModel->create($data);
                 // Log the action
                 $this->auditLog->log(
                    'brands',
                    $rowId,
                    'create',
                    $_SESSION['user_id'],
                    null,
                    $data
                );
                $_SESSION['success_message'] = 'Product created successfully!';
                unset($_SESSION['form_data']);
                unset($_SESSION['errors']);
                $this->redirect('/brands/view');
            });
    }

    public function singleBrand($id)
    {
        $this->tryCatch(function () use ($id) {
            $brand = $this->brandModel->getById($id["id"]);
            echo json_encode($brand);
            exit;
        });
    }

    public function edit($id)
    {
        $this->tryCatch(function () use ($id) {
            $brand = $this->brandModel->getById($id["id"]);
            $this->view('brands/edit', ['brand' => $brand]);
        });
    }

    public function update($id)
    {
        $rules = [
            'brandName' => [
                'required' => true,
                'message' => 'Brand Name is required.',
                'unique' => [
                    'model' => 'Brand',
                    'method' => 'getByName',
                    'exclude_id' => $id["id"],
                    'message' => 'Brand Name already exists.',
                ],
            ],
        ];

        $errors = $this->validate($rules, $_POST);

        if (!empty($errors)) {
            // Pass errors back to the form
            $_SESSION['form_data'] = $_POST;
            $_SESSION['errors'] = $errors;
            $this->redirectBack();
            return;
        }

        $this->tryCatch(function () use ($id) {
            $prevData = $this->brandModel->getById($id["id"]);
            $data = [
                'brandName' => $_POST['brandName'],
                'updated_by' => $_SESSION['user_id'],
            ];

            $this->brandModel->update($id["id"], $data);

            // Log the action
            $newData = $this->brandModel->getById($id["id"]);
            $this->auditLog->log(
                'brands',
                $id["id"],
                'update',
                $_SESSION['user_id'],
                $prevData,
                $newData,
            );

            $_SESSION['success_message'] = 'Brand updated successfully!';
            unset($_SESSION['form_data']);
            unset($_SESSION['errors']);
            $this->redirect('/brands/view');
        });
    }

    public function delete($id)
    {
        $this->tryCatch(function () use ($id) {
            $prevData = $this->brandModel->getById($id["id"]);
            $this->brandModel->delete($id["id"]);

            // Log the action
            $this->auditLog->log(
                'brands',
                $id["id"],
                'delete',
                $_SESSION['user_id'],
                $prevData,
                null,
            );

            $_SESSION['success_message'] = 'Brand deleted successfully!';
            $this->redirect('/brands/view');
        });
    }
}
