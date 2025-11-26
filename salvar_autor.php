<?php
include "conexao.php";

$nome = $_POST['nome'];
$cpf = $_POST['cpf'];
$ano = $_POST['ano'];
$cidade = $_POST['cidade'];
$estado = $_POST['estado'];

$sql = "INSERT INTO autor (nome, cpf, ano_nascimento, cidade, estado)
        VALUES ('$nome', '$cpf', '$ano', '$cidade', '$estado')";

if ($conn->query($sql) === TRUE) {
  echo "Autor cadastrado com sucesso! <a href='autor.html'>Voltar</a>";
} else {
  echo "Erro: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
