DROP DATABASE IF EXISTS skillnest;
SET
    NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS skillnest;
USE skillnest;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    description_courte VARCHAR(500) NOT NULL,
    formateur VARCHAR(100) NOT NULL,
    niveau ENUM('debutant', 'intermediaire', 'avance') NOT NULL,
    langue ENUM('fr', 'ar', 'en') NOT NULL DEFAULT 'fr',
    duree_heures DECIMAL(5,1) NOT NULL,
    prix DECIMAL(10,2) NOT NULL DEFAULT 0,
    note DECIMAL(2,1) DEFAULT NULL,
    etat ENUM('publie', 'brouillon') NOT NULL DEFAULT 'brouillon',
    date_publication DATE DEFAULT NULL,
    categorie_id INT NOT NULL,
    CHECK (duree_heures > 0),
    CHECK (prix >= 0),
    CHECK (note IS NULL OR note BETWEEN 0 AND 5),
    FOREIGN KEY (categorie_id)
        REFERENCES categories(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);
create table lessons(
    id int auto_increment primary key,
    title varchar(150) not null,
    position int not null ,
    course_id int not null,
    foreign key(course_id)
    references courses(id)
    on delete cascade
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    age INT NOT NULL,
    motpasse varchar(255) not null,
    email varchar(150) not null unique,
    role enum('apprenant','admin') not null default'apprenant',
    date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    
);

CREATE TABLE enrollments (
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    progression int not null default 0,
    primary key(course_id,user_id),
    check(progression between 0 and 100),
    FOREIGN KEY (user_id)
        REFERENCES users(id),
    FOREIGN KEY (course_id)
        REFERENCES courses(id)
);
