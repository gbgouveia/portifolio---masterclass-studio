CREATE DATABASE IF NOT EXISTS masterclass_studio;
USE masterclass_studio;

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(255) NOT NULL,
    interest VARCHAR(255),
    role ENUM('user', 'admin') DEFAULT 'user',
    is_vip BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email)
);

CREATE TABLE leads (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    interest VARCHAR(255),
    converted BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_created (created_at)
);

CREATE TABLE courses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    instructor_name VARCHAR(255),
    instructor_bio TEXT,
    price DECIMAL(10, 2) DEFAULT 0,
    is_free BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category)
);

CREATE TABLE lessons (
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    video_url VARCHAR(500),
    duration INT,
    order_num INT,
    is_free BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    INDEX idx_course (course_id)
);

CREATE TABLE enrollments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_enrollment (user_id, course_id),
    INDEX idx_user (user_id),
    INDEX idx_course (course_id)
);

CREATE TABLE lesson_progress (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    lesson_id INT NOT NULL,
    completed BOOLEAN DEFAULT FALSE,
    watched_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE,
    UNIQUE KEY unique_progress (user_id, lesson_id),
    INDEX idx_user (user_id)
);

INSERT INTO users (email, password, name, role) VALUES 
('admin@masterclass.com', '$2y$10$YIjlrDxwWaiyW1h.G0lh.OPST9/PgBkqquzi.Oy1D3UcgQQvzXRDm', 'Administrador', 'admin');

INSERT INTO courses (title, description, category, instructor_name, instructor_bio, price, is_free) VALUES 
('Fotografia Profissional', 'Domine a arte da fotografia com técnicas de profissionais', 'Fotografia', 'João Silva', 'Fotógrafo premiado com 15 anos de experiência', 297.00, FALSE),
('Marketing Digital', 'Estratégias modernas de marketing para seu negócio', 'Negócios', 'Maria Santos', 'Especialista em marketing digital e growth', 397.00, FALSE),
('Culinária Gourmet', 'Técnicas culinárias de chefs renomados', 'Culinária', 'Chef Carlos', 'Chef executivo com experiência internacional', 497.00, FALSE),
('Moda e Estilo', 'Crie seu próprio estilo com consultoria de moda', 'Moda', 'Ana Costa', 'Consultora de moda e personal stylist', 247.00, FALSE),
('Artes Visuais Contemporâneas', 'Explore técnicas de artes visuais modernas', 'Artes', 'Pedro Oliveira', 'Artista plástico e professor universitário', 347.00, FALSE);

INSERT INTO lessons (course_id, title, description, duration, order_num, is_free) VALUES 
(1, 'Introdução à Fotografia', 'Conceitos básicos e equipamentos', 45, 1, TRUE),
(1, 'Composição e Enquadramento', 'Técnicas de composição profissional', 60, 2, FALSE),
(1, 'Iluminação Avançada', 'Dominar a iluminação em estúdio', 75, 3, FALSE);
