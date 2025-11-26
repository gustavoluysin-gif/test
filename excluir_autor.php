<?php


include "conexao.php";
$id = $_GET['id'];

$sql = "DELETE FROM autor WHERE id = $id";
if ($conn->query($sql) === TRUE) {
  header("Location: listar_autores.php");
} else {
  echo "Erro ao excluir: " . $conn->error;
}
$conn->close();
?>
