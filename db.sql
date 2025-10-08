-- ----------------- field/column list  ----------
-- first name
-- last name
-- email
-- password
-- radio buttons: gender
-- checkboxes: user interest
-- select box: country selection
-- textarea: bio
-- submit button

-- Creating database 
CREATE DATABASE assignment;
-- Select Database
USE assignment;

-- Creating User table
CREATE TABLE User (
	id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    email VARCHAR(70) UNIQUE,
    password VARCHAR(70),
    gender ENUM('Male', 'Female', 'Other') NULL DEFAULT NULL,
    interest VARCHAR(50),
    country ENUM('Bangladesh', 'Canada', 'United Kingdom', 'Australia') NULL DEFAULT NULL,
    bio VARCHAR(250)
);

Select * from user;
