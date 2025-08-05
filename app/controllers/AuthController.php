<?php
require_once 'app/models/User.php';

class AuthController {
    public function login() {
        session_start();

        $user = new User();
        $email = $_POST['correo'] ?? '';
        $password = $_POST['contrasena'] ?? '';

        if ($user->login($email, $password)) {
            $_SESSION['user_logged_in'] = true;
            $_SESSION['email'] = $email;
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error con el usuario']);
        }
    }
    
}