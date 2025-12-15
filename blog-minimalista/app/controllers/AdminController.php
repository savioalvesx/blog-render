<?php

class AdminController {
    
    // Dashboard admin
    public function index() {
        AdminUser::requireAuth();
        
        $postModel = new Post();
        $posts = $postModel->getAll();
        
        require_once '../app/views/admin/dashboard.php';
    }
    
    // Página de login
    public function login() {
        if (AdminUser::isLoggedIn()) {
            header('Location: /blog-minimalista/public/admin');
            exit();
        }
        
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $adminModel = new AdminUser();
            $user = $adminModel->authenticate($username, $password);
            
            if ($user) {
                AdminUser::login($user);
                header('Location: /blog-minimalista/public/admin');
                exit();
            } else {
                $error = 'Usuário ou senha incorretos.';
            }
        }
        
        require_once '../app/views/admin/login.php';
    }
    
    // Logout
    public function logout() {
        AdminUser::logout();
        header('Location: /blog-minimalista/public/admin/login');
        exit();
    }
    
    // Lista de posts (admin)
    public function posts() {
        AdminUser::requireAuth();
        
        $postModel = new Post();
        $posts = $postModel->getAll();
        
        require_once '../app/views/admin/posts.php';
    }
    
    // Formulário de novo post
    public function newPost() {
        AdminUser::requireAuth();
        require_once '../app/views/admin/post-form.php';
    }
    
    // Criar post
    public function createPost() {
        AdminUser::requireAuth();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'title' => $_POST['title'] ?? '',
                'slug' => $_POST['slug'] ?? Post::generateSlug($_POST['title'] ?? ''),
                'content' => $_POST['content'] ?? '',
                'excerpt' => $_POST['excerpt'] ?? '',
                'published' => isset($_POST['published']) ? 1 : 0
            ];
            
            $postModel = new Post();
            
            if ($postModel->create($data)) {
                header('Location: /blog-minimalista/public/admin/posts');
                exit();
            }
        }
        
        header('Location: /blog-minimalista/public/admin/posts/new');
        exit();
    }
    
    // Formulário de edição de post
    public function editPost($id) {
        AdminUser::requireAuth();
        
        $postModel = new Post();
        $post = $postModel->getById($id);
        
        if (!$post) {
            header('Location: /blog-minimalista/public/admin/posts');
            exit();
        }
        
        require_once '../app/views/admin/post-form.php';
    }
    
    // Atualizar post
    public function updatePost() {
        AdminUser::requireAuth();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? 0;
            
            $data = [
                'title' => $_POST['title'] ?? '',
                'slug' => $_POST['slug'] ?? Post::generateSlug($_POST['title'] ?? ''),
                'content' => $_POST['content'] ?? '',
                'excerpt' => $_POST['excerpt'] ?? '',
                'published' => isset($_POST['published']) ? 1 : 0
            ];
            
            $postModel = new Post();
            
            if ($postModel->update($id, $data)) {
                header('Location: /blog-minimalista/public/admin/posts');
                exit();
            }
        }
        
        header('Location: /blog-minimalista/public/admin/posts');
        exit();
    }
    
    // Deletar post
    public function deletePost($id) {
        AdminUser::requireAuth();
        
        $postModel = new Post();
        $postModel->delete($id);
        
        header('Location: /blog-minimalista/public/admin/posts');
        exit();
    }
}
