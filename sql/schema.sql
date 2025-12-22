CREATE DATABASE Garden;

use Garden;

CREATE Table User (
    id int PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(30),
    password VARCHAR(50)
);
ALTER TABLE User 
MODIFY COLUMN password VARCHAR(255);

ALTER TABLE user
MODIFY nom VARCHAR(30) UNIQUE;
CREATE TABLE Theme(
    id int PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(20),
    coulour VARCHAR(30) not null,
    nomber_note int,
    id_user int,
    constraint fk_user FOREIGN KEY (id_user) REFERENCES User(id)
);
select * from Theme;
DELETE FROM theme where id = 1;
create table Tag(
    id int PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(30)
);
CREATE TABLE Theme_tag(
    id int PRIMARY KEY AUTO_INCREMENT,
    id_theme int,
    id_tag int,
    constraint fk_theme FOREIGN KEY (id_theme) REFERENCES Theme(id),
    constraint fk_tag FOREIGN KEY (id_tag) REFERENCES Tag(id)
);
CREATE TABLE Note(
    id int PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(30),
    importance int check (importance >= 1 and importance <= 5),
    contenu VARCHAR(200),
    date_creation DATE,
    id_theme int,
    constraint fk_theme_associe FOREIGN KEY (id_theme) REFERENCES Theme(id)
);
delete FROM user ;
select * from user;