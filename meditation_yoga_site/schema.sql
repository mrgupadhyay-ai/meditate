
-- Database: meditation_db
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  is_admin TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS sessions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  description TEXT,
  level VARCHAR(50) NOT NULL,
  duration_min INT NOT NULL,
  video_url VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS contents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  type VARCHAR(50) NOT NULL,
  resource_url VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(200) NOT NULL,
  body TEXT NOT NULL,
  created_at DATETIME NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS progress (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  session_id INT NULL,
  minutes INT NOT NULL DEFAULT 10,
  practiced_on DATE NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE SET NULL,
  UNIQUE KEY uniq_user_date (user_id, practiced_on)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed admin user (email: admin@example.com, password: admin123)
INSERT INTO users (name,email,password_hash,is_admin,created_at)
VALUES ('Admin','admin@example.com','$2y$10$TNYWpi2sY0G1m2zS8yQbM.bGQ5XfH3mQ7Jv2kQItY0XlJXr9xT8e6',1,NOW())
ON DUPLICATE KEY UPDATE email=email;

-- Seed example sessions
INSERT INTO sessions (title,description,level,duration_min,video_url,created_at) VALUES
('5-Minute Breathing','A short breathing meditation to center yourself.','Beginner',5,'https://www.youtube.com/embed/inpok4MKVLM',NOW()),
('Sun Salutation Flow','Gentle Surya Namaskar to energize body.','Intermediate',15,'https://www.youtube.com/embed/73sjfG3GLeI',NOW());

-- Seed example contents
INSERT INTO contents (title,type,resource_url,created_at) VALUES
('Box Breathing Technique','Breathing','https://www.healthline.com/health/box-breathing',NOW()),
('Mountain Pose (Tadasana)','Pose','https://www.yogajournal.com/poses/mountain-pose/',NOW()),
('Mindfulness Basics','Article','https://www.artofliving.org/in-en/yoga',NOW());
