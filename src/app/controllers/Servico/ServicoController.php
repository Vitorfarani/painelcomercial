<?php

require_once __DIR__ . '/../../models/Servico.php';

class ServicoController
{
    /** Registra log de auditoria (silencioso se falhar) */
    private function registrarLog(PDO $pdo, string $acao, int $idObjeto): void
    {
        try {
            $usuario   = 'sistema'; // troque por usuário logado
            $tbObjeto  = 'tb_servico';
            $ipUsuario = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

            $sql = "INSERT INTO tb_auditoria
                        (Usuario, TB_Objeto, idObjeto, Acao, DT_Acao, HR_Acao, IP_Usuario)
                    VALUES
                        (:usuario, :tb_objeto, :id_objeto, :acao, CURDATE(), CURTIME(), :ip)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':usuario'   => $usuario,
                ':tb_objeto' => $tbObjeto,
                ':id_objeto' => $idObjeto,
                ':acao'      => $acao,
                ':ip'        => $ipUsuario
            ]);
        } catch (Throwable $e) {
            error_log('Auditoria falhou: ' . $e->getMessage());
        }
    }

    /** Página principal */
    public function exibirPaginaPrincipal(): void
    {
        global $pdo;

        $sql = "SELECT
                    Id_servico AS id,
                    Servico    AS servico,
                    Ativo
                FROM tb_servico
                WHERE Ativo = 'S'
                ORDER BY Id_servico DESC";
        $stmt = $pdo->query($sql);
        $servicos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $titulo = "Administrar Serviço";
        require __DIR__ . '/../../../public/front-end/Servico/index.php';
    }

    /** Pesquisa */
    public function pesquisar(): void
    {
        global $pdo;

        $termo = trim($_POST['servicoPesq'] ?? '');
        if ($termo === '') {
            header('Location: index.php?rota=servico&erro=filtro');
            exit;
        }

        try {
            $sql = "SELECT
                        Id_servico AS id,
                        Servico    AS servico,
                        Ativo
                    FROM tb_servico
                    WHERE Ativo = 'S'
                      AND Servico LIKE :termo
                    ORDER BY Servico ASC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':termo' => "%{$termo}%"]);
            $servicos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $this->registrarLog($pdo, 'Consulta', 0);

            $titulo = "Administrar Serviço (resultado da pesquisa)";
            require __DIR__ . '/../../../public/front-end/Servico/index.php';
        } catch (PDOException $e) {
            error_log("Erro na pesquisa de serviços: " . $e->getMessage());
            header('Location: index.php?rota=servico&erro=pesquisa');
            exit;
        }
    }

    /** Salvar */
    public function salvar(): void
    {
        global $pdo;

        // name="servico" no formulário
        $servico = trim($_POST['servico'] ?? '');

        if ($servico === '') {
            header('Location: index.php?rota=servico&erro=obrigatorios');
            exit;
        }

        try {
            $sql = "INSERT INTO tb_servico (Servico, Ativo)
                    VALUES (:servico, 'S')";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':servico', $servico);
            $stmt->execute();

            $idInserido = (int)$pdo->lastInsertId();
            $this->registrarLog($pdo, 'Inclusão', $idInserido);

            header('Location: index.php?rota=servico&sucesso=1');
            exit;
        } catch (PDOException $e) {
            error_log("Erro ao salvar serviço: " . $e->getMessage());
            header('Location: index.php?rota=servico&erro=cadastro');
            exit;
        }
    }

    /** Atualizar */
    public function atualizar(): void
    {
        global $pdo;

        // form envia name="id" e name="servico"
        $id      = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $servico = trim($_POST['servico'] ?? '');

        if ($id <= 0 || $servico === '') {
            header('Location: index.php?rota=servico&erro=obrigatorios');
            exit;
        }

        try {
            $sql = "UPDATE tb_servico
                       SET Servico = :servico
                     WHERE Id_servico = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':servico', $servico);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $this->registrarLog($pdo, 'Alteração', $id);

            header('Location: index.php?rota=servico&sucesso=2');
            exit;
        } catch (PDOException $e) {
            error_log("Erro ao atualizar serviço: " . $e->getMessage());
            header('Location: index.php?rota=servico&erro=alteracao');
            exit;
        }
    }

    /** Deletar (exclusão lógica) */
    public function deletar(): void
    {
        global $pdo;

        // form envia name="id"
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        if ($id <= 0) {
            header('Location: index.php?rota=servico&erro=obrigatorios');
            exit;
        }

        try {
            $sql = "UPDATE tb_servico
                       SET Ativo = 'N'
                     WHERE Id_servico = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $this->registrarLog($pdo, 'Exclusão', $id);

            header('Location: index.php?rota=servico&sucesso=3');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                header('Location: index.php?rota=servico&erro=vinculo');
                exit;
            }
            error_log("Erro ao excluir serviço: " . $e->getMessage());
            header('Location: index.php?rota=servico&erro=exclusao');
            exit;
        }
    }
}
