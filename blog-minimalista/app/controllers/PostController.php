<?php

class PostController {
    
    // Página inicial - lista de posts
    public function index() {
        $postModel = new Post();
        $posts = $postModel->getPublished();
        
        require_once '../app/views/public/index.php';
    }
    
    // Página de post individual
    public function show($slug) {
        $postModel = new Post();
        $post = $postModel->getBySlug($slug);
        
        if (!$post) {
            http_response_code(404);
            echo '<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Post não encontrado</title>
    <link rel="stylesheet" href="/blog-minimalista/public/css/style.css">
</head>
<body>
    <div class="container">
        <h1>404</h1>
        <p>Post não encontrado.</p>
        <a href="/blog-minimalista/public/">Voltar ao início</a>
    </div>
</body>
</html>';
            return;
        }
        
        require_once '../app/views/public/post.php';
    }
}
