USE gestion_team;

SET @pwd = '$2b$10$dmriM41ge0LRcX5kwDgz5OywqrCoUnQ6OPcDlMZMXqORVzr9/RrGe';

INSERT INTO users (department_id, position_id, first_name, last_name, email, password_hash, role) VALUES
(NULL, NULL, 'Admin', 'Système', 'admin@entreprise.mg', @pwd, 'admin'),
(1, 1, 'Amina', 'Morel', 'amina.morel@entreprise.mg', @pwd, 'chef'),
(1, 2, 'Lucas', 'Ravel', 'lucas.ravel@entreprise.mg', @pwd, 'membre'),
(1, 3, 'Sarah', 'Andria', 'sarah.andria@entreprise.mg', @pwd, 'membre'),
(1, 4, 'Mickaël', 'Ranaivo', 'mickael.ranaivo@entreprise.mg', @pwd, 'membre'),
(2, 1, 'Nadia', 'Rakoto', 'nadia.rakoto@entreprise.mg', @pwd, 'chef'),
(2, 5, 'Tiana', 'Razaf', 'tiana.razaf@entreprise.mg', @pwd, 'membre'),
(2, 6, 'Hery', 'Solo', 'hery.solo@entreprise.mg', @pwd, 'membre');
