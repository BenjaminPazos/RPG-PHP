CREATE TABLE Personagem (
id int auto_increment PRIMARY KEY NOT NULL,
nome varchar(100) NOT NULL,
classe varchar(50) NOT NULL,
nivel int NOT NULL,
ataque int NOT NULL,
vida int NOT NULL,
defesa int,
mana int,
precisao int,
critico varchar(10) NOT NULL
)
