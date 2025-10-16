<?php
// Inicia a sessão para usar mensagens de feedback
session_start();

// Inclui os arquivos necessários
include 'conexao.php';
include 'auditoria.php';

// 1. VERIFICAÇÃO DE SEGURANÇA: Só permite a execução se o método for POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['mensagem'] = [
        'tipo' => 'erro',
        'texto' => 'Acesso negado. Ação de exclusão deve ser via POST.'
    ];
    header('Location: index.php');
    exit;
}

// 2. VALIDAÇÃO DO ID recebido via POST
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if (!$id) {
    $_SESSION['mensagem'] = [
        'tipo' => 'erro',
        'texto' => 'ID inválido para exclusão.'
    ];
    header('Location: index.php');
    exit;
}

// 3. EXECUÇÃO DA EXCLUSÃO LÓGICA (mantém o registro mas marca como inativo)
$stmt = $conn->prepare("UPDATE orgaos SET ativo = 0 WHERE id = ?");
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    // Se a exclusão deu certo, registra a auditoria
    registrarAuditoria($conn, 'admin', 'orgaos', $id, 'Exclusão');
   
    $_SESSION['mensagem'] = [
        'tipo' => 'sucesso',
        'texto' => 'Órgão excluído com sucesso!'
    ];
    
    // Fecha as conexões
    $stmt->close();
    $conn->close();
    
    // Redireciona com parâmetro de sucesso
    header('Location: index.php?success=excluir');
    exit;
} else {
    $_SESSION['mensagem'] = [
        'tipo' => 'erro',
        'texto' => 'Erro ao excluir o órgão. Verifique se ele não está em uso.'
    ];
    
    // Fecha as conexões
    $stmt->close();
    $conn->close();
    
    // Redireciona de volta para a página principal
    header('Location: index.php');
    exit;
}
?>