<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Página de Clientes</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- jQuery -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

  <!-- Bootstrap JS -->
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>

  <script>
    function editarItem(id) {
      window.location.href = "editar.php?id=" + id;
    }
  </script>
</head>
<body>
<div class="modal fade" id="modal-info">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Detalhes do Cliente</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <p>ID: <span id="clienteId"></span></p>
        <p>Telefone 1: <span id="clienteTelefone1"></span></p>
        <p>Telefone 2: <span id="clienteTelefone2"></span></p>
        <p>Nome: <span id="clienteNome"></span></p>
        <p>RG: <span id="clienteRg"></span></p>
        <p>CPF: <span id="clienteCpf"></span></p>
        <p>E-mail: <span id="clienteEmail"></span></p>
        <p>Data de Nascimento: <span id="clienteDataNascimento"></span></p>
        <p>CEP: <span id="clienteCep"></span></p>
        <p>Endereço: <span id="clienteEndereco"></span></p>
        <p>Nome da Mãe: <span id="clienteNomeMae"></span></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="container mt-4">
  <h2>Lista de Clientes</h2>
  <a href="inclusao.php" class="btn btn-primary mb-3">
    <i class="fa fa-plus"></i> Incluir
  </a>
  <div class="table-responsive">
    <table class="table table-striped">
      <thead>
        <tr>
          <th>ID</th>
          <th>Telefone 1</th>
          <th>Telefone 2</th>
          <th>Nome</th>
          <th>RG</th>
          <th>CPF</th>
          <th>E-mail</th>
          <th>Data de Nascimento</th>
          <th>CEP</th>
          <th>Endereço</th>
          <th>Nome da Mãe</th>
          <th>Visualizar</th>
          <th>Editar</th>
          <th>Excluir</th>
        </tr>
      </thead>
      <tbody>
        <?php
        include 'conexao.php';
        $sql = "SELECT * FROM cadastro_cliente";
        $result = $conn->query($sql);

        if (!$result) {
          echo "<tr><td colspan='14'>Erro na consulta: " . $conn->error . "</td></tr>";
        }

        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo $row['telefone1']; ?></td>
          <td><?php echo $row['telefone2']; ?></td>
          <td><?php echo $row['nome']; ?></td>
          <td><?php echo $row['rg']; ?></td>
          <td><?php echo $row['cpf']; ?></td>
          <td><?php echo $row['email']; ?></td>
          <td><?php echo $row['data_nascimento']; ?></td>
          <td><?php echo $row['cep']; ?></td>
          <td><?php echo $row['endereco']; ?></td>
          <td><?php echo $row['nome_mae']; ?></td>
          <td><i class="fa fa-eye view-btn" style="cursor:pointer;"></i></td>
          <td><a href="editar.php?id=<?php echo $row['id']; ?>"><i class="fa fa-edit"></i></a></td>
          <td><a href="#" class="delete-btn" data-id="<?php echo $row['id']; ?>"><i class="fa fa-trash"></i></a></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
$(document).ready(function(){
  $(".delete-btn").click(function(e){
    e.preventDefault();
    var clienteId = $(this).data('id');
    if (confirm('Tem certeza de que deseja excluir este cliente?')) {
      window.location.href = "excluir.php?id=" + clienteId;
    }
  });

  $(".view-btn").click(function(){
    var $row = $(this).closest("tr");
    $("#clienteId").text($row.find("td:eq(0)").text());
    $("#clienteTelefone1").text($row.find("td:eq(1)").text());
    $("#clienteTelefone2").text($row.find("td:eq(2)").text());
    $("#clienteNome").text($row.find("td:eq(3)").text());
    $("#clienteRg").text($row.find("td:eq(4)").text());
    $("#clienteCpf").text($row.find("td:eq(5)").text());
    $("#clienteEmail").text($row.find("td:eq(6)").text());
    $("#clienteDataNascimento").text($row.find("td:eq(7)").text());
    $("#clienteCep").text($row.find("td:eq(8)").text());
    $("#clienteEndereco").text($row.find("td:eq(9)").text());
    $("#clienteNomeMae").text($row.find("td:eq(10)").text());

    $("#modal-info").modal('show');
  });
});
</script>
</body>
</html>