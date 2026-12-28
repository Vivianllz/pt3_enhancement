<?php

class AuthController extends Controller
{
    private $model;

    public function __construct()
    {
        $this->model = $this->model("authmodel");
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    // 向 Cloudflare 验证 CAPTCHA token
    private function verifyTurnstile($token)
    {
        if (empty($token)) {
            return false;
        }

        $ch = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query([
                'secret'   => TURNSTILE_SECRET_KEY,
                'response' => $token,
                'remoteip' => $_SERVER['REMOTE_ADDR'] ?? ''
            ]),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 10
        ]);

        $result = curl_exec($ch);
        curl_close($ch);

        $json = json_decode($result, true);

        return !empty($json['success']);
    }


    public function index()
    {
        $error = $_SESSION['login_error'] ?? null;
        unset($_SESSION['login_error']);
        $this->view("login", ["error" => $error]);
    }

    public function login()
    {
        $staffNum = trim($_POST['staff_num'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$this->verifyTurnstile($_POST['cf-turnstile-response'] ?? '')) {
            $_SESSION['login_error'] = 'CAPTCHA verification failed. Please tick the box and try again.';
            header("Location: " . BASE_URL . "authcontroller");
            exit;
        }


        $staff = $this->model->findByNum($staffNum);

        if (!$staff || empty($staff['fld_staff_password']) || $staff['fld_staff_password'] !== md5($password)) {
            $_SESSION['login_error'] = 'Invalid staff number or password.';
            header("Location: " . BASE_URL . "authcontroller");
            exit;
        }

        $_SESSION['staff'] = [
            'num'   => $staff['fld_staff_num'],
            'name'  => $staff['fld_staff_name'],
            'email' => $staff['fld_staff_email'],
            'role'  => $staff['fld_staff_role']
        ];

        header("Location: " . BASE_URL);
        exit;
    }

    public function logout()
    {
        $_SESSION = array();
        session_destroy();
        header("Location: " . BASE_URL . "authcontroller");
        exit;
    }
}
