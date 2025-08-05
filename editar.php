<?php
include 'conexao.php';

// Verifica se recebeu o ID do cliente pela URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "ID não especificado ou inválido.";
    exit;
}

$id = intval($_GET['id']);

// Se o formulário foi enviado (método POST), atualiza os dados
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $telefone1       = trim(htmlspecialchars($_POST['telefone1'] ?? ''));
    $telefone2       = trim(htmlspecialchars($_POST['telefone2'] ?? ''));
    $nome            = trim(htmlspecialchars($_POST['nome'] ?? ''));
    $rg              = trim(htmlspecialchars($_POST['rg'] ?? ''));
    $cpf             = trim(htmlspecialchars($_POST['cpf'] ?? ''));
    $email           = trim(htmlspecialchars($_POST['email'] ?? ''));
    $data_nascimento = trim(htmlspecialchars($_POST['data_nascimento'] ?? ''));
    $cep             = trim(htmlspecialchars($_POST['cep'] ?? ''));
    $endereco        = trim(htmlspecialchars($_POST['endereco'] ?? ''));
    $nome_mae        = trim(htmlspecialchars($_POST['nome_mae'] ?? ''));

    // Atualiza os dados
    $stmt = $conn->prepare("UPDATE cadastro_cliente SET telefone1=?, telefone2=?, nome=?, rg=?, cpf=?, email=?, data_nascimento=?, cep=?, endereco=?, nome_mae=? WHERE id=?");
    $stmt->bind_param("ssssssssssi", $telefone1, $telefone2, $nome, $rg, $cpf, $email, $data_nascimento, $cep, $endereco, $nome_mae, $id);

    if ($stmt->execute()) {
        header("Location: listagem.php");
        exit;
    } else {
        echo "Erro ao atualizar: " . $stmt->error;
    }

    $stmt->close();
} else {
    // Exibe o formulário com os dados atuais
    $stmt = $conn->prepare("SELECT * FROM cadastro_cliente WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 0) {
        echo "Cliente não encontrado.";
        exit;
    }

    $cliente = $resultado->fetch_assoc();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Cliente</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
  <h2>Editar Cliente</h2>
  <form method="POST">
    <div class="form-group">
      <label>Telefone 1</label>
      <input type="text" name="telefone1" class="form-control" value="<?php echo htmlspecialchars($cliente['telefone1']); ?>">
    </div>
    <div class="form-group">
      <label>Telefone 2</label>
      <input type="text" name="telefone2" class="form-control" value="<?php echo htmlspecialchars($cliente['telefone2']); ?>">
    </div>
    <div class="form-group">
      <label>Nome</label>
      <input type="text" name="nome" class="form-control" value="<?php echo htmlspecialchars($cliente['nome']); ?>">
    </div>
    <div class="form-group">
      <label>RG</label>
      <input type="text" name="rg" class="form-control" value="<?php echo htmlspecialchars($cliente['rg']); ?>">
    </div>
    <div class="form-group">
      <label>CPF</label>
      <input type="text" name="cpf" class="form-control" value="<?php echo htmlspecialchars($cliente['cpf']); ?>">
    </div>
    <div class="form-group">
      <label>E-mail</label>
      <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($cliente['email']); ?>">
    </div>
    <div class="form-group">
      <label>Data de Nascimento</label>
      <input type="date" name="data_nascimento" class="form-control" value="<?php echo htmlspecialchars($cliente['data_nascimento']); ?>">
    </div>
    <div class="form-group">
      <label>CEP</label>
      <input type="text" name="cep" class="form-control" value="<?php echo htmlspecialchars($cliente['cep']); ?>">
    </div>
    <div class="form-group">
      <label>Endereço</label>
      <input type="text" name="endereco" class="form-control" value="<?php echo htmlspecialchars($cliente['endereco']); ?>">
    </div>
    <div class="form-group">
      <label>Nome da Mãe</label>
      <input type="text" name="nome_mae" class="form-control" value="<?php echo htmlspecialchars($cliente['nome_mae']); ?>">
    </div>
    <button type="submit" class="btn btn-success">Salvar</button>
    <a href="listagem.php" class="btn btn-secondary">Cancelar</a>
  </form>
</div>
</body>
</html>