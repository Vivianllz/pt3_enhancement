<?php

class Controller {
    
    protected function model($model) {
        require_once "models/$model.php";
        return new $model();
    }

    protected function view($view, $data = []) {
        extract($data);
        require "views/$view.php";
    }

    // 门禁一：必须已登录，否则踢回登录页
    protected function requireLogin() {
        if (!isset($_SESSION['staff'])) {
            header("Location: " . BASE_URL . "authcontroller");
            exit;
        }
    }

    // 门禁二：必须已登录，且角色在允许名单里
    protected function requireRole($allowedRoles) {
        $this->requireLogin();

        $role = $_SESSION['staff']['role'] ?? '';

        if (!in_array($role, $allowedRoles, true)) {
            $_SESSION['flash'] = [
                'message' => 'You do not have permission to access this page.',
                'context' => 'danger'
            ];
            header("Location: " . BASE_URL);
            exit;
        }
    }
}
