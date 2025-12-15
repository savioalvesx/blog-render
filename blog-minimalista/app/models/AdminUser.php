<?php

class AdminUser {
    private $conn;
    private $table = 'admin_users';

    public $id;
    public $username;
    public $password;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Autenticar usuário
    public function authenticate($username, $password) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE username = :username 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        
        return false;
    }

    // Verificar se está logado
    public static function isLoggedIn() {
        return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
    }

    // Fazer login
    public static function login($user) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_username'] = $user['username'];
    }

    // Fazer logout
    public static function logout() {
        session_destroy();
    }

    // Middleware de autenticação
    public static function requireAuth() {
        if (!self::isLoggedIn()) {
            header('Location: /blog-minimalista/public/admin/login');
            exit();
        }
    }
}
