<?php
include "conexao.php";

// Consulta todos os autores
$sql = "SELECT * FROM autor";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Lista de Autores</title>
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
    <h2>Autores Cadastrados</h2>

    <table>
      <tr>
        <th>Nome</th>
        <th>CPF</th>
        <th>Nascimento</th>
        <th>Cidade</th>
        <th>Estado</th>
        <th>Ações</th>
      </tr>

      <?php
      if ($result->num_rows > 0) {
        while($autor = $result->fetch_assoc()) {
          echo "<tr>
                  <td>{$autor['nome']}</td>
                  <td>{$autor['cpf']}</td>
                  <td>{$autor['ano_nascimento']}</td>
                  <td>{$autor['cidade']}</td>
                  <td>{$autor['estado']}</td>
                  <td>
                    <a class='action-btn edit-btn' href='editar_autor.php?id={$autor['id']}'>Editar</a>
                    <a class='action-btn delete-btn' href='excluir_autor.php?id={$autor['id']}' onclick='return confirm(\"Deseja realmente excluir?\")'>Excluir</a>
                  </td>
                </tr>";
        }
      } else {
        echo "<tr><td colspan='6'>Nenhum autor encontrado.</td></tr>";
      }
      ?>2
    </table>

    <a class="link-btn" href="autor.html">← Voltar para cadastro</a>
  </div>
</body>
</html>

