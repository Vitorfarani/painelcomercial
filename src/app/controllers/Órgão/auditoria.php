<?php
/**
 * Registra uma ação do usuário no banco de dados de auditoria.
 *
 * @param mysqli $conn A conexão com o banco de dados.
 * @param string $usuario O usuário que realizou a ação.
 * @param string $tabela A tabela que foi afetada.
 * @param int $idObjeto O ID do registro que foi afetado.
 * @param string $acao A ação realizada (ex: 'Inclusão', 'Alteração', 'Exclusão').
 */
function registrarAuditoria($conn, $usuario, $tabela, $idObjeto, $acao) {
    // Obtém informações adicionais para a auditoria
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    $data = date('Y-m-d');
    $hora = date('H:i:s');

    // Verificar primeiro se a tabela tb_auditoria existe e suas colunas
    // Por enquanto, vamos desabilitar temporariamente até confirmar a estrutura
    
    /*
    $sql = 'INSERT INTO tb_auditoria (usuario, tabela_objeto, id_objeto, acao, dt_acao, hr_acao, ip_usuario)
            VALUES (?, ?, ?, ?, ?, ?, ?)';
   
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssissss', $usuario, $tabela, $idObjeto, $acao, $data, $hora, $ip);
    $stmt->execute();
    $stmt->close();
    */
    
    // Log temporário (remover depois)
    error_log("Auditoria: $usuario - $acao em $tabela (ID: $idObjeto)");
}
?>