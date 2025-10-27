<?php
// src/app/controllers/MotivoCancelamento/MotivoCancelamentoController.php

require_once __DIR__ . '/../../models/MotivoCancelamento.php';

class MotivoCancelamentoController
{
    /**
     * Registrar log de auditoria
     * Baseado na estrutura da tabela `tb_auditoria`
     */
    private function registrarLog(PDO $pdo, string $acao, string $detalhes = ''): void
    {
        $usuario  = 'sistema'; // Pode ser alterado para $_SESSION['usuario'] futuramente
        $tbObjeto = 'tb_motivo_cancelamento';
        $idObjeto = 0; // Ajuste para o id real quando aplicável (incluir/alterar/excluir)
        $ipUsuario = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        $sql = "INSERT INTO tb_auditoria 
                    (usuario, TB_Objeto, idObjeto, acao, DT_Acao, HR_Acao, IP_Usuario)
                VALUES 
                    (:usuario, :tb_objeto, :id_objeto, :acao, CURDATE(), CURTIME(), :ip)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':usuario'   => $usuario,
            ':tb_objeto' => $tbObjeto,
            ':id_objeto' => $idObjeto,
            ':acao'      => $acao . ($detalhes ? " - {$detalhes}" : ''),
            ':ip'        => $ipUsuario
        ]);
    }

    /** Página principal */
    public function exibirPaginaPrincipal(): void
    {
        global $pdo;

        $sql = "SELECT 
                    Id_motivo_cancelamento AS id,
                    Motivo_cancelamento    AS motivo,
                    Ativo                  AS ativo
                FROM tb_motivo_cancelamento
                WHERE Ativo = 'S'
                ORDER BY Id_motivo_cancelamento DESC";
        $stmt = $pdo->query($sql);
        $motivos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $titulo = "Administrar Motivo de Cancelamento";
        require __DIR__ . '/../../../public/front-end/MotivoCancelamento/index.php';
    }
/** Pesquisa */
public function pesquisar(): void
{
    global $pdo;

    $termo = trim($_POST['motivoPesq'] ?? '');
    if ($termo === '') {
        echo "O filtro é obrigatório para efetuar a pesquisa.";
        return;
    }

    try {
        $sql = "SELECT 
                    Id_motivo_cancelamento AS id,
                    Motivo_cancelamento    AS motivo,
                    Ativo                  AS ativo
                FROM tb_motivo_cancelamento
                WHERE Ativo = 'S'
                  AND Motivo_cancelamento LIKE ?
                ORDER BY Motivo_cancelamento ASC";

        $stmt = $pdo->prepare($sql);
        $valor = "%{$termo}%";
        $stmt->execute([$valor]);

        $motivos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // --- Registro na auditoria ---
        $usuario  = 'sistema'; // futuramente: $_SESSION['usuario']
        $tbObjeto = 'tb_motivo_cancelamento';
        $acao     = 'Consulta';
        $ipUsuario = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        $sqlLog = "INSERT INTO tb_auditoria 
                       (usuario, TB_Objeto, idObjeto, acao, DT_Acao, HR_Acao, IP_Usuario)
                    VALUES
                       (:usuario, :tb_objeto, 0, :acao, CURDATE(), CURTIME(), :ip)";
        $stmtLog = $pdo->prepare($sqlLog);

        $acaoLog = "{$acao} - Filtro: {$termo}";

        if (mb_strlen($acaoLog) > 45) {
            $acaoLog = mb_substr($acaoLog, 0, 42) . '...';
        }

        $stmtLog->execute([
            ':usuario'   => $usuario,
            ':tb_objeto' => $tbObjeto,
            ':acao'      => $acaoLog,
            ':ip'        => $ipUsuario
        ]);

        $titulo = "Administrar Motivo de Cancelamento (resultado da pesquisa)";
        require __DIR__ . '/../../../public/front-end/MotivoCancelamento/index.php';

    } catch (PDOException $e) {
        error_log("Erro na pesquisa de motivos de cancelamento: " . $e->getMessage());
        echo "Erro ao pesquisar motivos de cancelamento.";
        echo "<br><strong>DEBUG:</strong> " . $e->getMessage();
    }
}
/** Salvar */
public function salvar(): void
{
    global $pdo;

    $motivo = trim($_POST['motivo'] ?? '');

    if ($motivo === '') {
        echo "O campo Motivo de Cancelamento é obrigatório.";
        return;
    }

    try {
        // Inserção do registro
        $sql = "INSERT INTO tb_motivo_cancelamento (Motivo_cancelamento, Ativo)
                VALUES (:motivo, 'S')";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':motivo', $motivo);
        $stmt->execute();

        // Captura o ID inserido para log de auditoria
        $idInserido = (int)$pdo->lastInsertId();

        // Registro de auditoria (tabela tb_auditoria)
        $usuario   = 'sistema'; // Futuramente: $_SESSION['usuario']
        $tbObjeto  = 'tb_motivo_cancelamento';
        $acao      = 'Inclusão';
        $ipUsuario = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        $sqlLog = "INSERT INTO tb_auditoria 
                      (usuario, TB_Objeto, idObjeto, acao, DT_Acao, HR_Acao, IP_Usuario)
                   VALUES
                      (:usuario, :tb_objeto, :id_objeto, :acao, CURDATE(), CURTIME(), :ip)";
        $stmtLog = $pdo->prepare($sqlLog);
        $stmtLog->execute([
            ':usuario'   => $usuario,
            ':tb_objeto' => $tbObjeto,
            ':id_objeto' => $idInserido,
            ':acao'      => "{$acao} - {$motivo}",
            ':ip'        => $ipUsuario
        ]);

        // Redireciona com sucesso
        header('Location: index.php?rota=motivoCancelamento&sucesso=1');
        exit;

    } catch (PDOException $e) {
        error_log("Erro ao salvar motivo de cancelamento: " . $e->getMessage());
        echo "Erro ao salvar motivo de cancelamento.";
    }
}
/** Atualizar */
public function atualizar(): void
{
    global $pdo;

    $id = $_POST['id'] ?? null;
    $motivo = trim($_POST['motivo'] ?? '');

    if (!$id || $motivo === '') {
        echo "ID e Motivo de Cancelamento são obrigatórios.";
        return;
    }

    try {
        // Atualiza o registro
        $sql = "UPDATE tb_motivo_cancelamento
                   SET Motivo_cancelamento = :motivo
                 WHERE Id_motivo_cancelamento = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':motivo', $motivo);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // Verifica se algo foi alterado
        if ($stmt->rowCount() > 0) {
            // Registro de auditoria
            $usuario   = 'sistema'; // Futuramente: $_SESSION['usuario']
            $tbObjeto  = 'tb_motivo_cancelamento';
            $acao      = 'Alteração';
            $ipUsuario = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

            $sqlLog = "INSERT INTO tb_auditoria 
                          (usuario, TB_Objeto, idObjeto, acao, DT_Acao, HR_Acao, IP_Usuario)
                       VALUES
                          (:usuario, :tb_objeto, :id_objeto, :acao, CURDATE(), CURTIME(), :ip)";
            $stmtLog = $pdo->prepare($sqlLog);
            $stmtLog->execute([
                ':usuario'   => $usuario,
                ':tb_objeto' => $tbObjeto,
                ':id_objeto' => $id,
                ':acao'      => "{$acao} - {$motivo}",
                ':ip'        => $ipUsuario
            ]);

            header('Location: index.php?rota=motivoCancelamento&sucesso=2');
            exit;
        } else {
            echo "Nenhuma alteração detectada.";
        }

    } catch (PDOException $e) {
        error_log("Erro ao atualizar motivo de cancelamento: " . $e->getMessage());
        echo "Erro ao atualizar motivo de cancelamento.";
    }
}
/** Deletar (exclusão lógica) */
public function deletar(): void
{
    global $pdo;

    $id = $_POST['id'] ?? null;
    if (!$id) {
        echo "ID é obrigatório para deletar.";
        return;
    }

    try {
        // Marca como inativo em vez de excluir fisicamente
        $sql = "UPDATE tb_motivo_cancelamento
                   SET Ativo = 'N'
                 WHERE Id_motivo_cancelamento = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            // Registro de auditoria
            $usuario   = 'sistema'; // Futuramente: $_SESSION['usuario']
            $tbObjeto  = 'tb_motivo_cancelamento';
            $acao      = 'Exclusão Lógica';
            $ipUsuario = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

            $sqlLog = "INSERT INTO tb_auditoria 
                          (usuario, TB_Objeto, idObjeto, acao, DT_Acao, HR_Acao, IP_Usuario)
                       VALUES
                          (:usuario, :tb_objeto, :id_objeto, :acao, CURDATE(), CURTIME(), :ip)";
            $stmtLog = $pdo->prepare($sqlLog);
            $stmtLog->execute([
                ':usuario'   => $usuario,
                ':tb_objeto' => $tbObjeto,
                ':id_objeto' => $id,
                ':acao'      => "{$acao} - ID {$id}",
                ':ip'        => $ipUsuario
            ]);

            header('Location: index.php?rota=motivoCancelamento&sucesso=3');
            exit;
        } else {
            echo "Nenhum registro encontrado para exclusão.";
        }

    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            // Restrição de chave estrangeira (motivo vinculado a outro registro)
            header('Location: index.php?rota=motivoCancelamento&erro=vinculo');
            exit;
        }

        error_log("Erro ao excluir motivo de cancelamento: " . $e->getMessage());
        echo "Erro ao excluir motivo de cancelamento.";
    }
}

}