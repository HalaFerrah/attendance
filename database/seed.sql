USE attendance_db;

-- Admin
INSERT IGNORE INTO users(full_name, username, password_hash, role)
VALUES ('Admin User','admin', '$2y$10$QnJYwGZk4mYHhYc2xVg3E.q4k3Qe1fQm2bPZcTt9d1Z1o9iH3ZJb6', 'admin');
-- password: admin123

-- Professor
INSERT IGNORE INTO users(full_name, username, password_hash, role)
VALUES ('Prof. Karim Saadi','k.saadi', '$2y$10$FQJmY0b1kC0tOQm7mZcM1e1qC0gZJ2xvP5vLw6y7tA8W9b0cD3uMe', 'professor');
-- password: prof123

-- Students
INSERT IGNORE INTO users(full_name, username, password_hash, role) VALUES
('Hiba Benali','hiba.benali','$2y$10$8xCqj0lqVQyF3D2aGv7fUePqCw7i3vV9g4dP1nZ6oXr7sY5mU8dQW','student'), -- password: student123
('Yacine B.','yacine.b','$2y$10$8xCqj0lqVQyF3D2aGv7fUePqCw7i3vV9g4dP1nZ6oXr7sY5mU8dQW','student');

-- Course
INSERT IGNORE INTO courses(code, name, professor_id)
VALUES ('AWP101', 'Advanced Web Programming', (SELECT id FROM users WHERE username='k.saadi'));

-- Group
INSERT IGNORE INTO `groups`(course_id, name)
VALUES ((SELECT id FROM courses WHERE code='AWP101'), 'G1');

-- Enrollments
INSERT IGNORE INTO enrollments(user_id, group_id) VALUES
((SELECT id FROM users WHERE username='hiba.benali'), (SELECT id FROM `groups` WHERE name='G1')),
((SELECT id FROM users WHERE username='yacine.b'), (SELECT id FROM `groups` WHERE name='G1'));

-- One session
INSERT INTO sessions(course_id, group_id, session_date, status)
VALUES (
  (SELECT id FROM courses WHERE code='AWP101'),
  (SELECT id FROM `groups` WHERE name='G1'),
  CURDATE(),
  'open'
);
