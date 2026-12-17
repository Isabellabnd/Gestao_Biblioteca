<?php

// 1. Dados do servidor e banco
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "Biblioteca";

// 2. Criar a conexão
$conexao = new mysqli($servidor, $usuario, $senha, $banco);

// 3. Verificar se houve erro
if ($conexao->connect_error) {
    die("Erro na conexão: " . $conexao->connect_error);
}

// 4. Configurar a codificação
$conexao->set_charset("utf8mb4");

?>