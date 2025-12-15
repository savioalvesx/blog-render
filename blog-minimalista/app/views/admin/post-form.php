<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($post) ? 'Editar' : 'Novo'; ?> Post - Admin</title>
    <link rel="stylesheet" href="/blog-minimalista/public/css/admin.css">
</head>
<body>
    <div class="admin-container">
        <header class="admin-header">
            <h1 class="admin-title"><?php echo isset($post) ? 'Editar' : 'Novo'; ?> Post</h1>
            <nav class="admin-nav">
                <a href="/blog-minimalista/public/admin">Dashboard</a>
                <a href="/blog-minimalista/public/admin/posts">Todos os Posts</a>
                <a href="/blog-minimalista/public/admin/logout">Sair</a>
            </nav>
        </header>

        <main>
            <div style="background: white; padding: 40px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);">
                <form method="POST" action="/blog-minimalista/public/admin/posts/<?php echo isset($post) ? 'update' : 'create'; ?>">
                    <?php if (isset($post)): ?>
                        <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="title" class="form-label">Título *</label>
                        <input 
                            type="text" 
                            id="title" 
                            name="title" 
                            class="form-input" 
                            value="<?php echo isset($post) ? htmlspecialchars($post['title']) : ''; ?>"
                            required 
                            autofocus
                            onkeyup="generateSlug()"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="slug" class="form-label">Slug (URL) *</label>
                        <input 
                            type="text" 
                            id="slug" 
                            name="slug" 
                            class="form-input" 
                            value="<?php echo isset($post) ? htmlspecialchars($post['slug']) : ''; ?>"
                            required
                        >
                        <div class="form-hint">
                            URL do post: /post/<span id="slug-preview"><?php echo isset($post) ? htmlspecialchars($post['slug']) : 'seu-slug-aqui'; ?></span>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="excerpt" class="form-label">Resumo</label>
                        <input 
                            type="text" 
                            id="excerpt" 
                            name="excerpt" 
                            class="form-input" 
                            value="<?php echo isset($post) ? htmlspecialchars($post['excerpt']) : ''; ?>"
                            placeholder="Uma breve descrição do post"
                        >
                        <div class="form-hint">
                            Aparece na listagem de posts e meta description
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="content" class="form-label">Conteúdo (Markdown) *</label>
                        <textarea 
                            id="content" 
                            name="content" 
                            class="form-textarea" 
                            required
                        ><?php echo isset($post) ? htmlspecialchars($post['content']) : ''; ?></textarea>
                        <div class="form-hint">
                            Use Markdown: # Título, ## Subtítulo, **negrito**, *itálico*, > citação, - lista
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="form-checkbox">
                            <input 
                                type="checkbox" 
                                id="published" 
                                name="published"
                                <?php echo (isset($post) && $post['published']) ? 'checked' : ''; ?>
                            >
                            <label for="published" class="form-label" style="margin: 0;">
                                Publicar post
                            </label>
                        </div>
                        <div class="form-hint">
                            Posts não publicados ficam como rascunho
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 10px; margin-top: 30px;">
                        <button type="submit" class="btn btn-primary">
                            <?php echo isset($post) ? 'Atualizar' : 'Criar'; ?> Post
                        </button>
                        <a href="/blog-minimalista/public/admin/posts" class="btn btn-secondary">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        function generateSlug() {
            const title = document.getElementById('title').value;
            const slug = title
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/[\s-]+/g, '-')
                .replace(/^-+|-+$/g, '');
            
            document.getElementById('slug').value = slug;
            document.getElementById('slug-preview').textContent = slug || 'seu-slug-aqui';
        }
        
        document.getElementById('slug').addEventListener('input', function() {
            document.getElementById('slug-preview').textContent = this.value || 'seu-slug-aqui';
        });
    </script>
</body>
</html>
