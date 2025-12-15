<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?> - Blog Minimalista</title>
    <meta name="description" content="<?php echo htmlspecialchars($post['excerpt'] ?? substr(strip_tags($post['content']), 0, 160)); ?>">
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
            <article class="post">
                <header class="post-header">
                    <h1><?php echo htmlspecialchars($post['title']); ?></h1>
                    <div class="post-meta">
                        <?php 
                            $date = new DateTime($post['created_at']);
                            echo $date->format('d \d\e F \d\e Y');
                        ?>
                    </div>
                </header>

                <div class="post-content">
                    <?php echo Post::markdownToHtml($post['content']); ?>
                </div>

                <a href="/blog-minimalista/public/" class="back-link">← Voltar para todos os posts</a>
            </article>
        </main>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Blog Minimalista. Todos os direitos reservados.</p>
        </footer>
    </div>
</body>
</html>
