<?php
 
class ProductController extends Controller {
    private $model;
 
    public function __construct() {
        $this->model = $this->model("productmodel");
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->requireLogin();
    }

    // Set a one-shot flash message for the next page load
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

     // Handle image upload: returns new filename on success, null if no file, false on error
    private function uploadProductImage(&$error) {
        $error = null;

        if (empty($_FILES['product_image']['name'])) {
            return null;
        }

        $file = $_FILES['product_image'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $error = 'Image upload failed. Please try again.';
            return false;
        }

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp'
        ];

        $info = @getimagesize($file['tmp_name']);

        if ($info === false || !isset($allowed[$info['mime']])) {
            $error = 'Only image files (JPG, PNG, GIF, WEBP) are allowed.';
            return false;
        }

        $newName = uniqid('p_') . '.' . $allowed[$info['mime']];
        $target  = __DIR__ . '/../images/' . $newName;

        if (!move_uploaded_file($file['tmp_name'], $target)) {
            $error = 'Could not save the uploaded image.';
            return false;
        }

        return $newName;
    }

 
    public function index() {
        $records = $this->model->readAll();
        // Pull and clear the flash message, if any
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
 
        $this->view("products", [
            "products" => $records,
            "flash" => $flash
        ]);
    }
    
    public function save() {
        $this->requireRole(['Admin']);
        $data = $_POST;

        $imageError = null;
        $imageName = $this->uploadProductImage($imageError);

        if ($imageName === false) {
            $this->flash($imageError, 'danger');
            $this->index();
            return;
        }

        if ($imageName !== null) {
            $data['product_image'] = $imageName;
        }

        $this->model->create($data);
        $this->flash('Product created successfully.', 'success');
        $this->index();
    }


    public function edit($id) {
    $this->requireRole(['Admin']);
    $aproduct = $this->model->readById($id);
 
    if (!$aproduct) {
        exit;
    }
 
    $this->view("products", [
        "aproduct" => $aproduct,
        "products" => $this->model->readAll()
    ]);
    }

    public function update() {
        $this->requireRole(['Admin']);

        $data = $_POST;

        $imageError = null;
        $imageName = $this->uploadProductImage($imageError);

        if ($imageName === false) {
            $this->flash($imageError, 'danger');
            $this->index();
            return;
        }

        if ($imageName !== null) {
            $data['product_image'] = $imageName;
        } else {
            $existing = $this->model->readById($data['original_product_num']);
            $data['product_image'] = $existing['fld_product_image'] ?? '';
        }

        $this->model->update($data);
        $this->flash('Product updated successfully.', 'success');
        $this->index();
    }


    public function delete($id) {
    $this->requireRole(['Admin']);
    $aproduct = $this->model->readById($id);
    if (!$aproduct) {
        exit;
    }
    
    $this->model->delete($id);
    $this->flash('Product deleted successfully.', 'danger');
    $this->index();
    }

}
 
?>