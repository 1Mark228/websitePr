PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  username TEXT UNIQUE NOT NULL,
  password_hash TEXT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tasks (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  code TEXT UNIQUE NOT NULL,
  title TEXT,
  correct_answer TEXT
);

CREATE TABLE IF NOT EXISTS attempts (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NULL,
  task_code TEXT,
  given_answer TEXT,
  correct INTEGER,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY(user_id) REFERENCES users(id)
);

INSERT OR IGNORE INTO tasks (code, title, correct_answer) VALUES ('task1', 'Угол в задаче 1', '60');
INSERT OR IGNORE INTO tasks (code, title, correct_answer) VALUES ('task2', 'Существует ли треугольник', 'yes');
INSERT OR IGNORE INTO tasks (code, title, correct_answer) VALUES ('task3', 'Площадь / задача 3', '24');
INSERT OR IGNORE INTO tasks (code, title, correct_answer) VALUES ('task4', 'Средняя линия / задача 4', '7');
INSERT OR IGNORE INTO tasks (code, title, correct_answer) VALUES ('task5', 'Длина дуги / задача 5', '10pi');
INSERT OR IGNORE INTO tasks (code, title, correct_answer) VALUES ('task6', 'Другая задача 6', '2pi');
INSERT OR IGNORE INTO tasks (code, title, correct_answer) VALUES ('task7', 'Результат 7', '14.7');
INSERT OR IGNORE INTO tasks (code, title, correct_answer) VALUES ('task8', 'Задача 8', '5');
INSERT OR IGNORE INTO tasks (code, title, correct_answer) VALUES ('task9', 'Задача 9', '20');
INSERT OR IGNORE INTO tasks (code, title, correct_answer) VALUES ('task10', 'Задача 10', '5');
INSERT OR IGNORE INTO tasks (code, title, correct_answer) VALUES ('task11', 'Задача 11', '5');
INSERT OR IGNORE INTO tasks (code, title, correct_answer) VALUES ('task12', 'Задача 12', '5');
INSERT OR IGNORE INTO tasks (code, title, correct_answer) VALUES ('task13', 'Задача 13', '5');