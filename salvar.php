<?php
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['operacao']) || $_POST['operacao'] !== 'inserir') {
        echo "Operação inválida.";
        exit;
    }

    // Sanitizando os dados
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

    // Verifica se os campos obrigatórios estão preenchidos
    if (empty($nome) || empty($cpf) || empty($email)) {
        echo "Por favor, preencha todos os campos obrigatórios.";
        exit;
    }

    // Prepara e executa o INSERT com segurança
    $stmt = $conn->prepare("
        INSERT INTO cadastro_cliente 
        (telefone1, telefone2, nome, rg, cpf, email, data_nascimento, cep, endereco, nome_mae) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    if ($stmt === false) {
        echo "Erro na preparação da consulta: " . $conn->error;
        exit;
    }

    $stmt->bind_param(
        "ssssssssss",
        $telefone1, $telefone2, $nome, $rg, $cpf,
        $email, $data_nascimento, $cep, $endereco, $nome_mae
    );

    if ($stmt->execute()) {
        //echo "✅ Cliente cadastrado com sucesso!";
        // Redirecionamento opcional após cadastro
        header("Location: listagem.php");
        // exit;
    } else {
        echo "⚠️ Erro ao cadastrar cliente: " . $stmt->error;
    }

    $stmt->close();
}
?>