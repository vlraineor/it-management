
 create table users(
  admin_id int(11) AUTO_INCREMENT PRIMARY KEY,
  username varchar(20),
  email varchar(20),
  password varchar(20),
  role ENUM(admin,technician)
 );
CREATE TABLE intervention (
  id INT(11) AUTO_INCREMENT PRIMARY KEY,
  int_type VARCHAR(20),
  nom VARCHAR(50),
  marque VARCHAR(255),
  code VARCHAR(255),
  departement VARCHAR(255),
  start_date date,
  end_date date,
  time TIMESTAMP
);
 create table logiciel(
  id int(11) AUTO_INCREMENT PRIMARY KEY,
  nom_logiciel varchar(20),
  statut_licence varchar(20),
  date_installation date,
  date_exp date
  
 );
 create table equipement(
  id int(11) AUTO_INCREMENT PRIMARY KEY,
  nom varchar(20),
  marque varchar(20),
  modele varchar(20),
  numero_de_serie varchar(20),
  statut varchar(20),
  departement varchar(20),
  action varchar(20),
  date date
 );
