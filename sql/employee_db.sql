USE employee_db;

CREATE TABLE employees (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50),
  role VARCHAR(50)
);

INSERT INTO employees (name, role) VALUES
('Alice', 'Developer'),
('Bob', 'Designer'),
('Charlie', 'Manager');

