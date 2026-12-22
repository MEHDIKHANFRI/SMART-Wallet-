CREATE DATABASE smartWallet;

show DATABASES;
use smartWallet;

CREATE table users(
    id_users int PRIMARY key AUTO_INCREMENT,
    full_name varchar(50),
    email VARCHAR(100) UNIQUE,
    password_ VARCHAR(100),
    created DATETIME
);

CREATE table categories(
    id_categories int PRIMARY key AUTO_INCREMENT,
    nom VARCHAR(100) not null,
    descriptions VARCHAR(255) not null,
    id_users int not null,
    FOREIGN key(id_users) REFERENCES users(id_users) ON DELETE CASCADE
);
CREATE table transactions(
    id_transactions int PRIMARY key AUTO_INCREMENT,
    typee ENUM('income','expense') not null,
    amount DECIMAL(8,2) Not null,
    descriptions VARCHAR(200),
    date_transaction DATE not null,
    id_users int not null,
    id_categories int NULL,
    FOREIGN key(id_users) REFERENCES users(id_users) ON DELETE CASCADE,
    FOREIGN key (id_categories) REFERENCES categories(id_categories) ON DELETE SET NULL

);


select * from users;
select * from transactions;
select * from categories;
