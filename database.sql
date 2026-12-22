-- Create a database first (locally: "studyspace"), select it, then import this file
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
);

-- Demo login: student@studyspace.test / Study@123
INSERT INTO users (name, email, password_hash)
VALUES ('Student', 'student@studyspace.test', '$2y$10$FoHup5Hp2XldDMkXgtvckejxt3cFWoO4ooCXyOVkij1WO8HwqqjQC');
