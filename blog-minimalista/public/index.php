<?php
session_start();

// Autoloader simples
spl_autoload_register(function ($class) {
    $paths = [
        '../app/controllers/',
        '../app/models/',
        '../config/'
    ];
    
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});



// Roteamento simples
$request = $_SERVER['REQUEST_URI'];
$base = '/blog-minimalista/public';
$request = str_replace($base, '', $request);
$request = strtok($request, '?');

// Remover trailing slash
$request = rtrim($request, '/');
if (empty($request)) {
    $request = '/';
}

// Rotas
switch (true) {
    // Rotas públicas
    case $request === '/' || $request === '':
        $controller = new PostController();
        $controller->index();
        break;
    
    case preg_match('/^\/post\/(.+)$/', $request, $matches):
        $controller = new PostController();
        $controller->show($matches[1]);
        break;
    
    // Rotas admin
    case $request === '/admin':
        $controller = new AdminController();
        $controller->index();
        break;
    
    case $request === '/admin/login':
        $controller = new AdminController();
        $controller->login();
        break;
    
    case $request === '/admin/logout':
        $controller = new AdminController();
        $controller->logout();
        break;
    
    case $request === '/admin/posts':
        $controller = new AdminController();
        $controller->posts();
        break;
    
    case $request === '/admin/posts/new':
        $controller = new AdminController();
        $controller->newPost();
        break;
    
    case $request === '/admin/posts/create':
        $controller = new AdminController();
        $controller->createPost();
        break;
    
    case preg_match('/^\/admin\/posts\/edit\/(\d+)$/', $request, $matches):
        $controller = new AdminController();
        $controller->editPost($matches[1]);
        break;
    
    case $request === '/admin/posts/update':
        $controller = new AdminController();
        $controller->updatePost();
        break;
    
    case preg_match('/^\/admin\/posts\/delete\/(\d+)$/', $request, $matches):
        $controller = new AdminController();
        $controller->deletePost($matches[1]);
        break;
    
    default:
        http_response_code(404);
        echo '<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Página não encontrada</title>
    <link rel="stylesheet" href="/blog-minimalista/public/css/style.css">
</head>
<body>
    <div class="container">
        <h1>404</h1>
        <p>Página não encontrada.</p>
        <a href="/blog-minimalista/public/">Voltar ao início</a>
    </div>
</body>
</html>';
        break;
}
