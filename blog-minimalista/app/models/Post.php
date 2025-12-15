<?php

class Post {
    private $conn;
    private $table = 'posts';

    public $id;
    public $title;
    public $slug;
    public $content;
    public $excerpt;
    public $published;
    public $created_at;
    public $updated_at;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Buscar todos os posts publicados
    public function getPublished() {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE published = 1 
                  ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Buscar todos os posts (admin)
    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " 
                  ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Buscar post por slug
    public function getBySlug($slug) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE slug = :slug AND published = 1 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':slug', $slug);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Buscar post por ID
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE id = :id 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Criar novo post
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (title, slug, content, excerpt, published) 
                  VALUES (:title, :slug, :content, :excerpt, :published)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':slug', $data['slug']);
        $stmt->bindParam(':content', $data['content']);
        $stmt->bindParam(':excerpt', $data['excerpt']);
        $stmt->bindParam(':published', $data['published']);
        
        return $stmt->execute();
    }

    // Atualizar post
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET title = :title, 
                      slug = :slug, 
                      content = :content, 
                      excerpt = :excerpt, 
                      published = :published 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':slug', $data['slug']);
        $stmt->bindParam(':content', $data['content']);
        $stmt->bindParam(':excerpt', $data['excerpt']);
        $stmt->bindParam(':published', $data['published']);
        
        return $stmt->execute();
    }

    // Deletar post
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    // Gerar slug a partir do título
    public static function generateSlug($title) {
        $slug = strtolower($title);
        
        // Substituir caracteres especiais
        $slug = preg_replace('/[áàãâä]/u', 'a', $slug);
        $slug = preg_replace('/[éèêë]/u', 'e', $slug);
        $slug = preg_replace('/[íìîï]/u', 'i', $slug);
        $slug = preg_replace('/[óòõôö]/u', 'o', $slug);
        $slug = preg_replace('/[úùûü]/u', 'u', $slug);
        $slug = preg_replace('/[ç]/u', 'c', $slug);
        
        // Remover caracteres não alfanuméricos
        $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
        
        // Substituir espaços e múltiplos hífens por um único hífen
        $slug = preg_replace('/[\s-]+/', '-', $slug);
        
        // Remover hífens do início e fim
        $slug = trim($slug, '-');
        
        return $slug;
    }

    // Converter Markdown para HTML (simples)
    public static function markdownToHtml($text) {
        // Títulos
        $text = preg_replace('/^### (.+)$/m', '<h3>$1</h3>', $text);
        $text = preg_replace('/^## (.+)$/m', '<h2>$1</h2>', $text);
        $text = preg_replace('/^# (.+)$/m', '<h1>$1</h1>', $text);
        
        // Negrito
        $text = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $text);
        
        // Itálico
        $text = preg_replace('/\*(.+?)\*/', '<em>$1</em>', $text);
        
        // Blockquotes
        $text = preg_replace('/^> (.+)$/m', '<blockquote>$1</blockquote>', $text);
        
        // Links
        $text = preg_replace('/\[([^\]]+)\]\(([^\)]+)\)/', '<a href="$2">$1</a>', $text);
        
        // Listas
        $text = preg_replace('/^- (.+)$/m', '<li>$1</li>', $text);
        $text = preg_replace('/(<li>.*<\/li>)/s', '<ul>$1</ul>', $text);
        
        // Parágrafos
        $text = preg_replace('/\n\n/', '</p><p>', $text);
        $text = '<p>' . $text . '</p>';
        
        // Limpar parágrafos vazios e dentro de outros elementos
        $text = preg_replace('/<p><(h[1-6]|blockquote|ul)>/', '<$1>', $text);
        $text = preg_replace('/<\/(h[1-6]|blockquote|ul)><\/p>/', '</$1>', $text);
        $text = str_replace('<p></p>', '', $text);
        
        return $text;
    }
}
