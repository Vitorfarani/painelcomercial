<?php
// Inicia a sessão para usar mensagens de feedback
session_start();

// Inclui os arquivos necessários
include 'conexao.php';
include 'auditoria.php';

// Recebe e valida os dados do formulário
$id = isset($_POST['id']) && $_POST['id'] !== '' ? (int)$_POST['id'] : null;
$sigla = trim($_POST['sigla'] ?? '');
$nome_orgao = trim($_POST['descricao'] ?? '');

// Validação dos campos obrigatórios
if (empty($sigla) || empty($nome_orgao)) {
    $_SESSION['mensagem'] = [
        'tipo' => 'erro',
        'texto' => 'A sigla e a descrição são campos obrigatórios.'
    ];
    header('Location: index.php');
    exit;
}

if ($id) {
    // ATUALIZAÇÃO - Se o ID existe, atualiza o registro
    $stmt = $conn->prepare('UPDATE orgaos SET sigla = ?, nome_orgao = ? WHERE id = ?');
    $stmt->bind_param('ssi', $sigla, $nome_orgao, $id);
   
    if ($stmt->execute()) {
        registrarAuditoria($conn, 'admin', 'orgaos', $id, 'Alteração');
        $_SESSION['mensagem'] = [
            'tipo' => 'sucesso',
            'texto' => 'Órgão atualizado com sucesso!'
        ];
        header('Location: index.php?success=editar');
        exit;
    } else {
        $_SESSION['mensagem'] = [
            'tipo' => 'erro',
            'texto' => 'Erro ao atualizar o órgão.'
        ];
    }
} else {
    // INSERÇÃO - Se não tem ID, cria um novo registro
    $stmt = $conn->prepare("INSERT INTO orgaos (sigla, nome_orgao, ativo) VALUES (?, ?, 1)");
    $stmt->bind_param('ss', $sigla, $nome_orgao);
   
    if ($stmt->execute()) {
        $newId = $stmt->insert_id;
        registrarAuditoria($conn, 'admin', 'orgaos', $newId, 'Inclusão');
        $_SESSION['mensagem'] = [
            'tipo' => 'sucesso',
            'texto' => 'Órgão cadastrado com sucesso!'
        ];
        header('Location: index.php?success=cadastrar');
        exit;
    } else {
        $_SESSION['mensagem'] = [
            'tipo' => 'erro',
            'texto' => 'Erro ao cadastrar o órgão.'
        ];
    }
}

// Fecha as conexões
$stmt->close();
$conn->close();

// Redireciona de volta para a página principal
header('Location: index.php');
exit;
?>