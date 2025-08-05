<?php
require_once 'conexao.php';

// Validação do parâmetro 'id'
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400); // Código de resposta HTTP apropriado
    exit("ID inválido ou não especificado.");
}

// Uso de try/catch para tratamento de erros
try {
    $stmt = $conn->prepare("DELETE FROM cadastro_cliente WHERE id = ?");
    if (!$stmt) {
        throw new Exception("Erro ao preparar a consulta: " . $conn->error);
    }

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Redireciona com status 303 (ver outros)
        header("Location: listagem.php", true, 303);
        exit();
    } else {
        throw new Exception("Erro ao excluir cliente: " . $stmt->error);
    }
} catch (Exception $e) {
    error_log($e->getMessage()); // Log do erro (não mostra para o usuário)
    http_response_code(500);
    exit("Ocorreu um erro ao processar sua solicitação.");
}