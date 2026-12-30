SET
    NAMES utf8mb4;
INSERT INTO categories (nom, description)
VALUES
('Developpement Web', 'Cours de programmation web'),
('Data', 'Cours de données et intelligence artificielle'),
('Design', 'Cours de design graphique et UI UX'),
('Marketing', 'Cours de marketing digital'),
('Langues', 'Cours pour apprendre les langues'),
('Business', 'Cours de gestion et entrepreneuriat');
 INSERT INTO courses
(titre, description_courte, formateur, niveau, langue,
duree_heures, prix, note, etat, date_publication, categorie_id)
VALUES
('HTML et CSS', 'Apprendre les bases du web', 'Ahmed',
'debutant', 'fr', 20, 0, 4.5, 'publie', '2026-01-10', 1);
INSERT INTO users (nom, age, motpasse, email, role)
VALUES
('Yassine', 22, 'hash_example_1', 'yassine@example.com', 'apprenant'),
('Sara', 24, 'hash_example_2', 'sara@example.com', 'apprenant'),
('Admin', 30, 'hash_example_3', 'admin@example.com', 'admin');
INSERT INTO enrollments (user_id, course_id, progression)
VALUES
(1, 1, 50),
(1, 2, 100),
(2, 1, 25),
(2, 3, 0);
