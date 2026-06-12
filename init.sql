CREATE DATABASE IF NOT EXISTS daw_social;
USE daw_social;

CREATE TABLE IF NOT EXISTS perfil (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    biografia VARCHAR(255) NOT NULL,
    likes INT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS comentarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    perfil_id INT NOT NULL, -- <--- NUEVO: Enlaza el comentario con un perfil concreto
    texto VARCHAR(255) NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (perfil_id) REFERENCES perfil(id) ON DELETE CASCADE -- Relación oficial
);

-- Insertamos los 3 perfiles para que ya queden listos
INSERT INTO perfil (id, username, biografia, likes) VALUES
(1, '@Futuro_Coder', 'Estudiante de secundaria aprendiendo cómo funciona la web desde dentro en el ciclo de DAW. 🚀', 12),
(2, '@Gamer_Pro', 'Apasionado de los videojuegos, el streaming y el diseño web adaptado al gaming. 🎮', 45),
(3, '@Creative_Mind', 'Diseñadora UI/UX en proceso. Me encanta el CSS y el arte digital. 🎨', 28)
ON DUPLICATE KEY UPDATE id=id;