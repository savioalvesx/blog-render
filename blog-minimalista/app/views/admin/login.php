<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Admin</title>
    <link rel="stylesheet" href="/blog-minimalista/public/css/admin.css">
</head>
<body>
    <div class="login-container">
        <h1 class="login-title">Login Admin</h1>
        
        <?php if (isset($error) && $error): ?>
            <div class="form-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="/blog-minimalista/public/admin/login">
            <div class="form-group">
                <label for="username" class="form-label">Usuário</label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    class="form-input" 
                    required 
                    autofocus
                >
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label">Senha</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="form-input" 
                    required
                >
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">
                Entrar
            </button>
        </form>
        
        <p style="margin-top: 20px; text-align: center; color: #6b7280; font-size: 14px;">
            Usuário padrão: <strong>admin</strong> / Senha: <strong>admin123</strong>
        </p>
    </div>
</body>
</html>
