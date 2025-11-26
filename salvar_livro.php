<?php
include "conexao.php";

$isbn = $_POST['isbn'];
$nomeLivro = $_POST['nomeLivro'];
$autor = $_POST['autor'];
$editora = $_POST['editora'];
$anoPub = $_POST['anoPub'];

$sql = "INSERT INTO livro (isbn, nome, autor, editora, ano_publicacao)
        VALUES ('$isbn', '$nomeLivro', '$autor', '$editora', '$anoPub')";

if ($conn->query($sql) === TRUE) {
  echo "Livro cadastrado com sucesso! <a href='livro.html'>Voltar</a>";
} else {
  echo "Erro: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
