<?php
include "conexao.php";

// Consulta todos os livros e junta com os autores
$sql = "SELECT livro.id, livro.isbn, livro.nome AS nome_livro, autor.nome AS nome_autor, livro.editora, livro.ano_publicacao 
        FROM livro 
        JOIN autor ON livro.autor_id = autor.id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Lista de Livros</title>
  <link rel="stylesheet" href="style.css">
  <style>
    table {
      width: 100%;
      margin-top: 20px;
      border-collapse: collapse;
    }

    th, td {
      padding: 12px;
      border-bottom: 1px solid #ccc;
      text-align: center;
    }

    th {
      background-color: #007BFF;
      color: white;
    }

    .action-btn {
      padding: 6px 10px;
      margin: 2px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      color: white;
    }

    .edit-btn { background-color: #28a745; }
    .delete-btn { background-color: #dc3545; }

    a.action-btn {
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Livros Cadastrados</h2>

    <table>
      <tr>
        <th>ISBN</th>
        <th>Nome</th>
        <th>Autor</th>
        <th>Editora</th>
        <th>Ano</th>
      </tr>

      <?php
      if ($result->num_rows > 0) {
        while($livro = $result->fetch_assoc()) {
          echo "<tr>
                  <td>{$livro['isbn']}</td>
                  <td>{$livro['nome_livro']}</td>
                  <td>{$livro['nome_autor']}</td>
                  <td>{$livro['editora']}</td>
                  <td>{$livro['ano_publicacao']}</td>
                </tr>";
        }
      } else {
        echo "<tr><td colspan='5'>Nenhum livro encontrado.</td></tr>";
      }
      ?>
    </table>

    <a class="link-btn" href="livro.html">← Voltar para cadastro</a>
  </div>
</body>
</html>
<td><?= htmlspecialchars($autor['nome']) ?></td>
