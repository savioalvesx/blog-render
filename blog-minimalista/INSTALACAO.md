# Guia Rápido de Instalação

## Pré-requisitos

Certifique-se de ter instalado:
- PHP 7.4 ou superior
- MySQL 8.0 ou superior  
- Apache com mod_rewrite

## Instalação em 5 Passos

### 1. Extrair o Projeto

Extraia o arquivo `blog-minimalista.zip` no diretório do seu servidor web:

```bash
# Para Apache no Ubuntu/Debian
unzip blog-minimalista.zip
sudo mv blog-minimalista /var/www/html/

# Para XAMPP/WAMP no Windows
# Extraia para C:\xampp\htdocs\blog-minimalista
```

### 2. Configurar Permissões (Linux/Mac)

```bash
sudo chown -R www-data:www-data /var/www/html/blog-minimalista
sudo chmod -R 755 /var/www/html/blog-minimalista
```

### 3. Criar Banco de Dados

Execute o script SQL fornecido:

```bash
# Via linha de comando
mysql -u root -p < /var/www/html/blog-minimalista/config/schema.sql

# Ou via phpMyAdmin
# 1. Acesse phpMyAdmin
# 2. Clique em "Importar"
# 3. Selecione o arquivo config/schema.sql
# 4. Clique em "Executar"
```

Isso criará:
- Banco de dados `blog_minimalista`
- Tabelas `posts` e `admin_users`
- Usuário admin padrão
- 3 posts de exemplo

### 4. Configurar Conexão (Opcional)

Se suas credenciais MySQL forem diferentes, edite `config/database.php`:

```php
private $host = 'localhost';      // Host do MySQL
private $db_name = 'blog_minimalista';  // Nome do banco
private $username = 'root';       // Usuário MySQL
private $password = '';           // Senha MySQL (vazio por padrão)
```

### 5. Habilitar mod_rewrite (Apache)

```bash
# Ubuntu/Debian
sudo a2enmod rewrite
sudo systemctl restart apache2

# Para XAMPP, o mod_rewrite já vem habilitado
```

## Acessar o Blog

### Área Pública
```
http://localhost/blog-minimalista/public/
```

### Área Administrativa
```
http://localhost/blog-minimalista/public/admin/login
```

**Credenciais padrão:**
- Usuário: `admin`
- Senha: `admin123`

## Solução de Problemas

### Erro 403 Forbidden

Verifique as permissões do diretório:
```bash
sudo chmod -R 755 /var/www/html/blog-minimalista
sudo chmod 755 /home/seu_usuario  # Se aplicável
```

### Erro de Conexão com MySQL

1. Verifique se o MySQL está rodando:
   ```bash
   sudo systemctl status mysql
   ```

2. Teste a conexão:
   ```bash
   mysql -u root -p
   ```

3. Verifique as credenciais em `config/database.php`

### URLs não funcionam (404)

1. Verifique se o mod_rewrite está habilitado:
   ```bash
   apache2ctl -M | grep rewrite
   ```

2. Verifique se o `.htaccess` está presente em `public/`

3. Certifique-se de que `AllowOverride All` está configurado no Apache

### Página em branco

1. Ative a exibição de erros no PHP:
   ```bash
   sudo nano /etc/php/7.4/apache2/php.ini
   # Altere: display_errors = On
   sudo systemctl restart apache2
   ```

2. Verifique os logs do Apache:
   ```bash
   sudo tail -f /var/log/apache2/error.log
   ```

## Próximos Passos

1. **Altere a senha padrão**:
   - Faça login no admin
   - Ou gere um novo hash e atualize no banco:
   ```bash
   php -r "echo password_hash('sua_nova_senha', PASSWORD_DEFAULT);"
   mysql -u root -p
   USE blog_minimalista;
   UPDATE admin_users SET password = 'hash_gerado' WHERE username = 'admin';
   ```

2. **Personalize o blog**:
   - Edite os textos em `app/views/public/`
   - Ajuste cores e fontes em `public/css/style.css`

3. **Crie seu primeiro post**:
   - Acesse o admin
   - Clique em "Criar Novo Post"
   - Escreva seu conteúdo em Markdown

## Estrutura de URLs

```
/                                    → Página inicial (lista de posts)
/post/{slug}                         → Post individual
/admin/login                         → Login administrativo
/admin                               → Dashboard
/admin/posts                         → Gerenciar posts
/admin/posts/new                     → Criar novo post
/admin/posts/edit/{id}               → Editar post
/admin/logout                        → Sair
```

## Suporte

Consulte o arquivo `README.md` para documentação completa.

---

**Dica**: Para ambientes de produção, lembre-se de:
- Alterar credenciais padrão
- Desabilitar exibição de erros PHP
- Configurar backups automáticos do banco de dados
- Usar HTTPS
