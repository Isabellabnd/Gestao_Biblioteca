
CREATE DATABASE Biblioteca;

USE Biblioteca;


-- 1. TABELA DE AUTORES
CREATE TABLE Autor (
    id_autor INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    sobrenome VARCHAR(100) NOT NULL,
    nacionalidade VARCHAR(60)
);


-- 2. TAzBELA DE LIVROS
CREATE TABLE Livro (
    isbn VARCHAR(20) PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    ano_publicacao YEAR,
    editora VARCHAR(100),
    qtd_total INT NOT NULL,
    qtd_disponivel INT NOT NULL,

    CHECK (qtd_total >= 0),
    CHECK (qtd_disponivel >= 0),
    CHECK (qtd_disponivel <= qtd_total)
);


-- 3. TABELA DE USUÁRIOS
CREATE TABLE Usuario (
    matricula VARCHAR(30) PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    tipo_usuario ENUM('Aluno', 'Professor') NOT NULL,
    data_cadastro DATE NOT NULL
);


-- 4. TABELA DE RELACIONAMENTO ENTRE LIVROS E AUTORES
CREATE TABLE Livro_Autor (
    isbn_livro VARCHAR(20),
    id_autor INT,

    PRIMARY KEY (isbn_livro, id_autor),

    FOREIGN KEY (isbn_livro)
        REFERENCES Livro(isbn),

    FOREIGN KEY (id_autor)
        REFERENCES Autor(id_autor)
);


-- 5. TABELA DE EMPRÉSTIMOS
CREATE TABLE Emprestimo (
    id_emprestimo INT AUTO_INCREMENT PRIMARY KEY,
    matricula_usuario VARCHAR(30) NOT NULL,
    isbn_livro VARCHAR(20) NOT NULL,
    data_emprestimo DATE NOT NULL,
    data_devolucao_prevista DATE NOT NULL,
    data_devolucao_real DATE,

    FOREIGN KEY (matricula_usuario)
        REFERENCES Usuario(matricula),

    FOREIGN KEY (isbn_livro)
        REFERENCES Livro(isbn)
);
