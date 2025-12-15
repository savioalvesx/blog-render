<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin</title>
    <link rel="stylesheet" href="/blog-minimalista/public/css/admin.css">
</head>
<body>
    <div class="admin-container">
        <header class="admin-header">
            <h1 class="admin-title">Dashboard</h1>
            <nav class="admin-nav">
                <a href="/blog-minimalista/public/">Ver Site</a>
                <a href="/blog-minimalista/public/admin/posts">Posts</a>
                <a href="/blog-minimalista/public/admin/logout">Sair</a>
            </nav>
        </header>

        <main>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value"><?php echo count($posts); ?></div>
                    <div class="stat-label">Total</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-value"><?php echo count(array_filter($posts, function($p) { return $p['published']; })); ?></div>
                    <div class="stat-label">Publicados</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-value"><?php echo count(array_filter($posts, function($p) { return !$p['published']; })); ?></div>
                    <div class="stat-label">Rascunhos</div>
                </div>
            </div>
            
            <div class="actions">
                <a href="/blog-minimalista/public/admin/posts/new" class="btn btn-primary">Novo Post</a>
                <a href="/blog-minimalista/public/admin/posts" class="btn btn-secondary">Ver Todos</a>
            </div>
        </main>
    </div>
</body>
</html>
