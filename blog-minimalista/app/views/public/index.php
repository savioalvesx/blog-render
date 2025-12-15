<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Minimalista</title>
    <meta name="description" content="Um blog pessoal minimalista focado em tipografia e conteúdo de qualidade.">
    <link rel="stylesheet" href="/blog-minimalista/public/css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1 class="site-title">
                <a href="/blog-minimalista/public/">Blog Minimalista</a>
            </h1>
            <p class="site-description">Pensamentos, reflexões e ideias sobre design, tecnologia e vida.</p>
        </header>

        <main>
            <?php if (empty($posts)): ?>
                <p>Nenhum post publicado ainda.</p>
            <?php else: ?>
                <div class="post-list">
                    <?php foreach ($posts as $post): ?>
                        <article class="post-item">
                            <h2 class="post-title">
                                <a href="/blog-minimalista/public/post/<?php echo htmlspecialchars($post['slug']); ?>">
                                    <?php echo htmlspecialchars($post['title']); ?>
                                </a>
                            </h2>
                            <div class="post-meta">
                                <?php 
                                    $date = new DateTime($post['created_at']);
                                    echo $date->format('d \d\e F \d\e Y');
                                ?>
                            </div>
                            <?php if ($post['excerpt']): ?>
                                <div class="post-excerpt">
                                    <?php echo htmlspecialchars($post['excerpt']); ?>
                                </div>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Blog Minimalista. Todos os direitos reservados.</p>
        </footer>
    </div>
</body>
</html>
