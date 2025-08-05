<!DOCTYPE html>
<html>
<head>
  <title>Cadastro de Clientes</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
<div class="container">
  <h2>Cadastrar Cliente</h2>
  <form action="salvar.php" method="post">

    <div class="form-group">
      <label for="telefone1">Telefone 1:</label>
      <input type="text" class="form-control" id="telefone1" name="telefone1" placeholder="Digite o telefone 1">
    </div>
    <div class="form-group">
      <label for="telefone2">Telefone 2:</label>
      <input type="text" class="form-control" id="telefone2" name="telefone2" placeholder="Digite o telefone 2">
    </div>
    <div class="form-group">
      <label for="nome">Nome Completo:</label>
      <input type="text" class="form-control" id="nome" name="nome" placeholder="Digite o nome do cliente">
    </div>
    <div class="form-group">
      <label for="rg">RG:</label>
      <input type="rg" class="form-control" id="rg" name="rg" placeholder="Digite o RG do cliente">
    </div>
    <div class="form-group">
      <label for="cpf">CPF:</label>
      <input type="text" class="form-control" id="cpf" name="cpf" placeholder="Digite o CPF do cliente">
    </div>
    <div class="form-group">
      <label for="email">E-mail:</label>
      <input type="email" class="form-control" id="email" name="email" placeholder="Digite o e-mail do cliente">
    </div>
    <div class="form-group">
      <label for="data_nascimento">Data de Nascimento:</label>
      <input type="date" class="form-control" id="data_nascimento" name="data_nascimento">
    </div>
    <div class="form-group">
      <label for="cep">CEP:</label>
      <input type="text" class="form-control" id="cep" name="cep" placeholder="Digite o CEP do cliente">
    </div>
    <div class="form-group">
      <label for="endereco">Endereço:</label>
      <input type="text" class="form-control" id="endereco" name="endereco" placeholder="Digite o endereço do cliente">
    </div>
    <div class="form-group">
      <label for="nome_mae">Nome da Mãe:</label>
      <input type="text" class="form-control" id="nome_mae" name="nome_mae" placeholder="Digite o nome da mãe do cliente">
    </div>
  <br>
    <input type="hidden" name="operacao" value="inserir">
    <button type="submit" class="btn btn-primary">Salvar</button>
  </form>
</div>
</body>
</html>