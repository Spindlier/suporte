create database suporte_db;
use suporte_db;

create table usuário(
    id int  auto_increment primary key,
    nome varchar(250) not null,
    tipo_usuario  ENUM('dev_suporte', 'funcionario')
    senha varchar(255) not null,
    cargo varchar(250)
    )