# Blog Minimalista

Um blog pessoal minimalista com design focado em tipografia, desenvolvido com PHP, MySQL e arquitetura MVC.

## Características

### Design
- **Minimalista e elegante**: Layout limpo focado no conteúdo
- **Tipografia refinada**: Uso de fontes serifadas (Georgia) para leitura confortável
- **Responsivo**: Adapta-se perfeitamente a diferentes tamanhos de tela
- **Type-driven design**: Hierarquia visual clara através da tipografia

### Funcionalidades

#### Área Pública
- Listagem de posts publicados
- Visualização individual de posts
- Conversão automática de Markdown para HTML
- Design focado em legibilidade

#### Área Administrativa
- Sistema de autenticação seguro
- Dashboard com estatísticas
- CRUD completo de posts (Criar, Ler, Atualizar, Deletar)
- Editor Markdown integrado
- Geração automática de slugs
- Sistema de publicação/rascunho
- Interface moderna e intuitiva

## Tecnologias Utilizadas

- **Backend**: PHP 7.4+
- **Banco de Dados**: MySQL 8.0
- **Arquitetura**: MVC (Model-View-Controller)
- **Servidor Web**: Apache 2.4
- **Segurança**: Password hashing com bcrypt, proteção contra SQL injection via PDO

## Estrutura do Projeto

```
blog-minimalista/
├── app/
│   ├── controllers/
│   │   ├── AdminController.php    # Controlador da área administrativa
│   │   └── PostController.php     # Controlador da área pública
│   ├── models/
│   │   ├── AdminUser.php          # Model de usuários admin
│   │   └── Post.php               # Model de posts
│   └── views/
│       ├── admin/                 # Views da área administrativa
│       │   ├── dashboard.php
│       │   ├── login.php
│       │   ├── posts.php
│       │   └── post-form.php
│       └── public/                # Views da área pública
│           ├── index.php
│           └── post.php
├── config/
│   ├── database.php               # Configuração do banco de dados
│   └── schema.sql                 # Schema do banco de dados
└── public/
    ├── css/
    │   ├── admin.css              # Estilos da área administrativa
    │   └── style.css              # Estilos da área pública
    ├── .htaccess                  # Configuração de URL rewriting
    └── index.php                  # Ponto de entrada e roteamento
```

## Instalação

### Requisitos
- PHP 7.4 ou superior
- MySQL 8.0 ou superior
- Apache com mod_rewrite habilitado

### Passo a Passo

1. **Clone ou copie o projeto** para o diretório do servidor web:
   ```bash
   cp -r blog-minimalista /var/www/html/
   ```

2. **Configure as permissões**:
   ```bash
   sudo chown -R www-data:www-data /var/www/html/blog-minimalista
   sudo chmod -R 755 /var/www/html/blog-minimalista
   ```

3. **Crie o banco de dados**:
   ```bash
   mysql -u root -p < config/schema.sql
   ```

4. **Configure a conexão com o banco** em `config/database.php`:
   ```php
   private $host = 'localhost';
   private $db_name = 'blog_minimalista';
   private $username = 'root';
   private $password = 'sua_senha';
   ```

5. **Habilite o mod_rewrite** do Apache:
   ```bash
   sudo a2enmod rewrite
   sudo systemctl restart apache2
   ```

6. **Acesse o blog**:
   - Área pública: `http://localhost/blog-minimalista/public/`
   - Área admin: `http://localhost/blog-minimalista/public/admin/login`

## Credenciais Padrão

- **Usuário**: admin
- **Senha**: admin123

⚠️ **Importante**: Altere a senha padrão após a primeira instalação!

## Uso

### Criando um Novo Post

1. Faça login na área administrativa
2. Clique em "Criar Novo Post"
3. Preencha o título (o slug será gerado automaticamente)
4. Adicione um resumo (opcional, mas recomendado)
5. Escreva o conteúdo usando Markdown
6. Marque "Publicar post" se quiser publicar imediatamente
7. Clique em "Criar Post"

### Sintaxe Markdown Suportada

```markdown
# Título H1
## Título H2
### Título H3

**Texto em negrito**
*Texto em itálico*

> Citação em blockquote

- Item de lista
- Outro item

[Link](https://exemplo.com)
```

### Editando Posts

1. Acesse "Gerenciar Posts"
2. Clique em "Editar" no post desejado
3. Faça as alterações necessárias
4. Clique em "Atualizar Post"

### Deletando Posts

1. Acesse "Gerenciar Posts"
2. Clique em "Deletar" no post desejado
3. Confirme a ação

## Arquitetura MVC

### Models
Os models gerenciam a lógica de dados e interação com o banco de dados:
- `Post.php`: Operações CRUD de posts, conversão Markdown, geração de slugs
- `AdminUser.php`: Autenticação e gerenciamento de sessão

### Views
As views são responsáveis pela apresentação:
- Views públicas: Design minimalista focado em tipografia
- Views admin: Interface moderna e funcional

### Controllers
Os controllers processam requisições e coordenam models e views:
- `PostController.php`: Gerencia a área pública do blog
- `AdminController.php`: Gerencia a área administrativa

## Segurança

- Senhas armazenadas com hash bcrypt
- Proteção contra SQL injection via PDO prepared statements
- Sistema de autenticação com sessões
- Validação de entrada de dados
- Proteção de rotas administrativas

## Personalização

### Alterando Cores

Edite as variáveis CSS em `public/css/style.css`:
```css
:root {
    --color-text: #1a1a1a;
    --color-accent: #000000;
    --color-bg: #ffffff;
}
```

### Alterando Fontes

Modifique as variáveis de fonte em `public/css/style.css`:
```css
:root {
    --font-serif: 'Georgia', 'Times New Roman', serif;
    --font-sans: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
}
```

### Alterando Informações do Site

Edite os arquivos de view em `app/views/public/`:
- Título do site
- Descrição
- Informações de copyright

## Melhorias Futuras

Possíveis expansões do projeto:
- Sistema de categorias e tags
- Busca de posts
- Comentários
- RSS feed
- Paginação
- Upload de imagens
- Editor Markdown com preview ao vivo
- Múltiplos usuários admin
- Estatísticas de visualização

## Licença

Este projeto é de código aberto e pode ser usado livremente para fins pessoais e comerciais.

## Suporte

Para dúvidas ou problemas, consulte a documentação ou entre em contato.

---

Desenvolvido com foco em simplicidade, elegância e funcionalidade.
