<?php
// src/app/controllers/Orgao/OrgaoController.php

require_once __DIR__ . '/../../models/Orgao.php';

class OrgaoController
{
    /**
     * Registrar log de auditoria
     * Baseado na estrutura da tabela `tb_auditoria`
     */
    private function registrarLog(PDO $pdo, string $acao, string $detalhes = ''): void
    {
        $usuario = 'sistema'; // Pode ser alterado para $_SESSION['usuario'] futuramente
        $tbObjeto = 'tb_orgao';
        $idObjeto = 0; // Ajuste para o id real quando aplicável
        $ipUsuario = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        $sql = "INSERT INTO tb_auditoria 
                    (usuario, TB_Objeto, idObjeto, acao, DT_Acao, HR_Acao, IP_Usuario)
                VALUES 
                    (:usuario, :tb_objeto, :id_objeto, :acao, CURDATE(), CURTIME(), :ip)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':usuario'    => $usuario,
            ':tb_objeto'  => $tbObjeto,
            ':id_objeto'  => $idObjeto,
            ':acao'       => $acao . ($detalhes ? " - {$detalhes}" : ''),
            ':ip'         => $ipUsuario
        ]);
    }

    /** Página principal */
    public function exibirPaginaPrincipal(): void
    {
        global $pdo;

        $sql = "SELECT id, sigla, descricao, ativo, criado_em, atualizado_em
                  FROM tb_orgao
                 WHERE ativo = 1
              ORDER BY id DESC";
        $stmt = $pdo->query($sql);
        $orgaos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $titulo = "Administrar Órgão";
        require __DIR__ . '/../../../public/front-end/Orgao/index.php';
    }

/** Pesquisa */
public function pesquisar(): void
{
    global $pdo;

    $termo = trim($_POST['orgaoPesq'] ?? '');
    if ($termo === '') {
        echo "O filtro é obrigatório para efetuar a pesquisa.";
        return;
    }

    try {
        // --- MUDANÇA 1: Trocamos :termo por ? ---
        $sql = "SELECT id, sigla, descricao, ativo, criado_em, atualizado_em
                  FROM tb_orgao
                 WHERE ativo = 1
                   AND (sigla LIKE ? OR descricao LIKE ?)
              ORDER BY descricao ASC";

        $stmt = $pdo->prepare($sql);
        $valor = "%{$termo}%";
        
        // --- MUDANÇA 2: Passamos o $valor duas vezes, na ordem dos ? ---
        $stmt->execute([$valor, $valor]);

        $orgaos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Registro na auditoria (sem alterações aqui)
        $usuario = 'sistema'; // futuramente: $_SESSION['usuario']
        $tbObjeto = 'tb_orgao';
        $acao = 'Consulta';
        $ipUsuario = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        $sqlLog = "INSERT INTO tb_auditoria 
                       (usuario, TB_Objeto, idObjeto, acao, DT_Acao, HR_Acao, IP_Usuario)
                    VALUES
                       (:usuario, :tb_objeto, 0, :acao, CURDATE(), CURTIME(), :ip)";
        $stmtLog = $pdo->prepare($sqlLog);
        
        $acaoLog = "{$acao} - Filtro: {$termo}";
        
        // Verificação para evitar erro de "Data too long" no log
        if (mb_strlen($acaoLog) > 45) {
            $acaoLog = mb_substr($acaoLog, 0, 42) . '...';
        }

        $stmtLog->execute([
            ':usuario'   => $usuario,
            ':tb_objeto' => $tbObjeto,
            ':acao'      => $acaoLog, // Usando a variável tratada
            ':ip'        => $ipUsuario
        ]);

        $titulo = "Administrar Órgão (resultado da pesquisa)";
        require __DIR__ . '/../../../public/front-end/Orgao/index.php';

    } catch (PDOException $e) {
        error_log("Erro na pesquisa de órgãos: " . $e->getMessage());
        echo "Erro ao pesquisar órgãos.";
        
        // Mantenha esta linha por enquanto para ver o erro:
        echo "<br><strong>DEBUG:</strong> " . $e->getMessage();
    }
}
    /** Salvar */
public function salvar(): void
{
    global $pdo;

    $sigla = trim($_POST['sigla'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');

    if ($sigla === '' || $descricao === '') {
        echo "Sigla e Descrição são obrigatórias.";
        return;
    }

    try {
        // Inserção do registro
        $sql = "INSERT INTO tb_orgao (sigla, descricao, ativo, criado_em, atualizado_em)
                VALUES (:sigla, :descricao, 1, NOW(), NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':sigla', $sigla);
        $stmt->bindValue(':descricao', $descricao);
        $stmt->execute();

        // Captura o ID inserido para log de auditoria
        $idInserido = (int)$pdo->lastInsertId();

        // Registro de auditoria (tabela tb_auditoria)
        $usuario = 'sistema'; // Futuramente: $_SESSION['usuario']
        $tbObjeto = 'tb_orgao';
        $acao = 'Inclusão';
        $ipUsuario = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        $sqlLog = "INSERT INTO tb_auditoria 
                      (usuario, TB_Objeto, idObjeto, acao, DT_Acao, HR_Acao, IP_Usuario)
                   VALUES
                      (:usuario, :tb_objeto, :id_objeto, :acao, CURDATE(), CURTIME(), :ip)";
        $stmtLog = $pdo->prepare($sqlLog);
        $stmtLog->execute([
            ':usuario'    => $usuario,
            ':tb_objeto'  => $tbObjeto,
            ':id_objeto'  => $idInserido,
            ':acao'       => "{$acao} - {$sigla} - {$descricao}",
            ':ip'         => $ipUsuario
        ]);

        // Redireciona com sucesso
        header('Location: index.php?rota=orgao&sucesso=1');
        exit;

    } catch (PDOException $e) {
        error_log("Erro ao salvar órgão: " . $e->getMessage());
        echo "Erro ao salvar órgão.";
    }
}
/** Atualizar */
public function atualizar(): void
{
    global $pdo;

    $id = $_POST['id'] ?? null;
    $sigla = trim($_POST['sigla'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');

    if (!$id || $sigla === '' || $descricao === '') {
        echo "ID, Sigla e Descrição são obrigatórios.";
        return;
    }

    try {
        // Atualiza o registro
        $sql = "UPDATE tb_orgao
                   SET sigla = :sigla,
                       descricao = :descricao,
                       atualizado_em = NOW()
                 WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':sigla', $sigla);
        $stmt->bindValue(':descricao', $descricao);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // Verifica se algo foi alterado
        if ($stmt->rowCount() > 0) {
            // Registro de auditoria
            $usuario = 'sistema'; // Substituir futuramente por $_SESSION['usuario']
            $tbObjeto = 'tb_orgao';
            $acao = 'Alteração';
            $ipUsuario = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

            $sqlLog = "INSERT INTO tb_auditoria 
                          (usuario, TB_Objeto, idObjeto, acao, DT_Acao, HR_Acao, IP_Usuario)
                       VALUES
                          (:usuario, :tb_objeto, :id_objeto, :acao, CURDATE(), CURTIME(), :ip)";
            $stmtLog = $pdo->prepare($sqlLog);
            $stmtLog->execute([
                ':usuario'    => $usuario,
                ':tb_objeto'  => $tbObjeto,
                ':id_objeto'  => $id,
                ':acao'       => "{$acao} - {$sigla} - {$descricao}",
                ':ip'         => $ipUsuario
            ]);

            header('Location: index.php?rota=orgao&sucesso=2');
            exit;
        } else {
            echo "Nenhuma alteração detectada.";
        }

    } catch (PDOException $e) {
        error_log("Erro ao atualizar órgão: " . $e->getMessage());
        echo "Erro ao atualizar órgão.";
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
        $sql = "UPDATE tb_orgao 
                   SET ativo = 0, atualizado_em = NOW() 
                 WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            // Registro de auditoria
            $usuario = 'sistema'; // Futuramente: $_SESSION['usuario']
            $tbObjeto = 'tb_orgao';
            $acao = 'Exclusão Lógica';
            $ipUsuario = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

            $sqlLog = "INSERT INTO tb_auditoria 
                          (usuario, TB_Objeto, idObjeto, acao, DT_Acao, HR_Acao, IP_Usuario)
                       VALUES
                          (:usuario, :tb_objeto, :id_objeto, :acao, CURDATE(), CURTIME(), :ip)";
            $stmtLog = $pdo->prepare($sqlLog);
            $stmtLog->execute([
                ':usuario'    => $usuario,
                ':tb_objeto'  => $tbObjeto,
                ':id_objeto'  => $id,
                ':acao'       => "{$acao} - ID {$id}",
                ':ip'         => $ipUsuario
            ]);

            header('Location: index.php?rota=orgao&sucesso=3');
            exit;
        } else {
            echo "Nenhum registro encontrado para exclusão.";
        }

    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            // Restrição de chave estrangeira (órgão vinculado a outro registro)
            header('Location: index.php?rota=orgao&erro=vinculo');
            exit;
        }

        error_log("Erro ao excluir órgão: " . $e->getMessage());
        echo "Erro ao excluir órgão.";
    }
}

}
