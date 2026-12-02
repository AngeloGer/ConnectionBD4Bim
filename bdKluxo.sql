-- drop database if exists bdKluxo;
/*
codigo
categoria
nome
preco
estoque
acabamento
descricao
*/

create database bdKluxo;
use bdKluxo;

create table Produtos (
    codigo int not null primary key,
    categoria varchar(40) not null,
    nome varchar(45) not null,
    preco decimal(6,2) not null,
    estoque int not null,
    acabamento varchar (40) not null,
    descricao varchar (100)
);

insert into Produtos
values
(1,'Brincos','Brinco Lápis-Lazuli',59.90,20,'Dourado (Banho Ouro 18k)','Brinco com pedras de lápis-lazuli banhado em ouro 18 quilate');

select * from produtos;