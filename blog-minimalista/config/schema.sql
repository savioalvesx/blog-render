CREATE DATABASE IF NOT EXISTS blog_minimalista CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE blog_minimalista;

CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content TEXT NOT NULL,
    excerpt TEXT,
    published BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_slug (slug),
    INDEX idx_published (published),
    INDEX idx_created_at (created_at)
);

CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inserir usuário admin padrão (senha: admin123)
INSERT INTO admin_users (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Inserir alguns posts de exemplo
INSERT INTO posts (title, slug, content, excerpt, published) VALUES 
('Bem-vindo ao Blog', 'bem-vindo-ao-blog', 
'# Bem-vindo ao meu blog minimalista\n\nEste é um espaço dedicado à escrita, reflexão e compartilhamento de ideias. O design minimalista e focado em tipografia permite que o conteúdo seja o verdadeiro protagonista.\n\n## Por que minimalismo?\n\nO minimalismo não é apenas sobre estética, mas sobre clareza, foco e intenção. Cada elemento tem seu propósito, cada palavra tem seu peso.\n\n> "A perfeição é alcançada não quando não há mais nada a adicionar, mas quando não há mais nada a tirar." — Antoine de Saint-Exupéry\n\nAqui você encontrará textos sobre design, tecnologia, filosofia e vida.\n\nObrigado por visitar!',
'Uma introdução ao blog e seus princípios de design minimalista focado em tipografia.',
1),

('A Arte da Tipografia', 'arte-da-tipografia',
'# A Arte da Tipografia\n\nA tipografia é a voz visual da palavra escrita. Ela carrega significado não apenas através das palavras, mas através da forma, peso, espaçamento e ritmo.\n\n## Elementos fundamentais\n\n**Typeface vs Font**: Uma typeface é a família tipográfica completa (como Helvetica), enquanto um font é uma variação específica (como Helvetica Bold 14pt).\n\n**Hierarquia**: A tipografia cria hierarquia visual que guia o leitor através do conteúdo. Títulos, subtítulos, corpo de texto e citações devem ter pesos e tamanhos distintos.\n\n**Espaçamento**: O espaço negativo é tão importante quanto as letras. Line-height, letter-spacing e margens criam respiração e legibilidade.\n\n## Tipografia na web\n\nNa web moderna, temos acesso a milhares de fontes através de serviços como Google Fonts. Mas a verdadeira arte está em escolher poucas e usá-las bem.\n\nUm bom design tipográfico é invisível — ele não chama atenção para si mesmo, mas torna a leitura um prazer.',
'Explorando os fundamentos da tipografia e sua importância no design.',
1),

('Menos é Mais', 'menos-e-mais',
'# Menos é Mais\n\n"Less is more" — esta frase de Ludwig Mies van der Rohe resume perfeitamente a filosofia do design minimalista.\n\n## O paradoxo da escolha\n\nVivemos em uma era de abundância. Abundância de informação, de opções, de estímulos. Mas essa abundância frequentemente nos paralisa ao invés de nos libertar.\n\nO minimalismo é uma resposta a isso. É sobre fazer escolhas conscientes, sobre curadoria ao invés de acumulação.\n\n## No design\n\nNo design, minimalismo significa:\n\n- Remover o desnecessário\n- Enfatizar o essencial\n- Criar espaço para respirar\n- Permitir que o conteúdo brilhe\n\n## Na vida\n\nE na vida? Talvez signifique as mesmas coisas. Menos compromissos superficiais, mais conexões profundas. Menos consumo impulsivo, mais intenção.\n\n> "Simplicidade é a sofisticação máxima." — Leonardo da Vinci',
'Reflexões sobre o minimalismo no design e na vida.',
1);
