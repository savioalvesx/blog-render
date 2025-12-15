<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Posts - Admin</title>
    <link rel="stylesheet" href="/blog-minimalista/public/css/admin.css">
</head>
<body>
    <div class="admin-container">
        <header class="admin-header">
            <h1 class="admin-title">Gerenciar Posts</h1>
            <nav class="admin-nav">
                <a href="/blog-minimalista/public/admin">Dashboard</a>
                <a href="/blog-minimalista/public/">Ver Site</a>
                <a href="/blog-minimalista/public/admin/logout">Sair</a>
            </nav>
        </header>

        <main>
            <div class="actions-bar">
                <h2>Todos os Posts</h2>
                <a href="/blog-minimalista/public/admin/posts/new" class="btn btn-primary">
                    + Novo Post
                </a>
            </div>

            <?php if (empty($posts)): ?>
                <div class="empty-state">
                    <h3>Nenhum post encontrado</h3>
                    <p>Comece criando seu primeiro post!</p>
                    <a href="/blog-minimalista/public/admin/posts/new" class="btn btn-primary" style="margin-top: 20px;">
                        Criar Primeiro Post
                    </a>
                </div>
            <?php else: ?>
                <div class="admin-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Status</th>
                                <th>Data</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($posts as $post): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($post['title']); ?></strong>
                                        <br>
                                        <small style="color: #6b7280;">
                                            /post/<?php echo htmlspecialchars($post['slug']); ?>
                                        </small>
                                    </td>
                                    <td>
                                        <?php if ($post['published']): ?>
                                            <span class="status-badge status-published">Publicado</span>
                                        <?php else: ?>
                                            <span class="status-badge status-draft">Rascunho</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php 
                                            $date = new DateTime($post['created_at']);
                                            echo $date->format('d/m/Y');
                                        ?>
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <?php if ($post['published']): ?>
                                                <a href="/blog-minimalista/public/post/<?php echo htmlspecialchars($post['slug']); ?>" 
                                                   class="btn btn-secondary btn-small" 
                                                   target="_blank">
                                                    Ver
                                                </a>
                                            <?php endif; ?>
                                            <a href="/blog-minimalista/public/admin/posts/edit/<?php echo $post['id']; ?>" 
                                               class="btn btn-primary btn-small">
                                                Editar
                                            </a>
                                            <a href="/blog-minimalista/public/admin/posts/delete/<?php echo $post['id']; ?>" 
                                               class="btn btn-danger btn-small"
                                               onclick="return confirm('Tem certeza que deseja deletar este post?')">
                                                Deletar
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
