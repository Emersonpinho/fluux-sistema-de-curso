create database fluux;
use fluux;

create table adm (
    id varchar(10) not null primary key,
    nome varchar(150) not null,
    email varchar(150) not null unique,
    senha varchar(255) not null
);

create table nivel (
    id int not null auto_increment primary key,
    nome varchar(50) not null unique
);

create table aluno (
    matricula int not null auto_increment primary key,
    nome varchar(150) not null,
    cpf varchar(11) not null unique,
    email varchar(150) not null unique,
    senha varchar(255) not null,
    nivel_id int not null,
    foto varchar(255) default null,
    foreign key (nivel_id) references nivel(id)
);

create table curso (
    codigo int not null auto_increment primary key,
    adm_id varchar(10) not null,
    nome varchar(150) not null,
    status varchar(50) not null default 'ativo',
    ementa text,
    nivel_id int not null,
    duracao int not null,
    url_imagem varchar(255),
    foreign key (adm_id) references adm(id),
    foreign key (nivel_id) references nivel(id)
);

create table aula (
    id int not null auto_increment primary key,
    curso_id int not null,
    titulo varchar(150) not null,
    descricao varchar(450),
    url varchar(150),
    foreign key (curso_id) references curso(codigo)
);

create table imagem_aula (
    id int not null auto_increment primary key,
    aula_id int not null,
    url_imagem varchar(255) not null,
    foreign key (aula_id) references aula(id)
);

create table matricula_curso (
    aluno_matricula int not null,
    curso_codigo int not null,
    primary key (aluno_matricula, curso_codigo),
    foreign key (aluno_matricula) references aluno(matricula),
    foreign key (curso_codigo) references curso(codigo)
);

create table curso_salvo (
    aluno_matricula int not null,
    curso_codigo int not null,
    primary key (aluno_matricula, curso_codigo),
    foreign key (aluno_matricula) references aluno(matricula),
    foreign key (curso_codigo) references curso(codigo)
);

create table comentario_aula (
    id int not null auto_increment primary key,
    aula_id int not null,
    aluno_matricula int not null,
    comentario varchar(500) not null,
    data_criacao datetime not null default current_timestamp,
    foreign key (aula_id) references aula(id),
    foreign key (aluno_matricula) references aluno(matricula)
);


