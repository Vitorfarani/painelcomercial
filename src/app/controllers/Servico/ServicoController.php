<?php

require_once __DIR__ . '/../../models/Servico.php';

class ServicoController
{
    /**
     * Registra log de auditoria
     */
    private function registrarLog(PDO $pdo, string $acao, int $idObjeto): void
    {
        $usuario = 'sistema'; // Pode ser alterado para $_SESSION['usuario']
        $tbObjeto = 'TB_servico';
        $ipUsuario = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        $sql = "INSERT INTO TB_Auditoria 
                    (Usuario, TB_Objeto, idObjeto, Acao, DT_Acao, HR_Acao, IP_Usuario)
                VALUES 
                    (:usuario, :tb_objeto, :id_objeto, :acao, CURDATE(), CURTIME(), :ip)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':usuario'    => $usuario,
            ':tb_objeto'  => $tbObjeto,
            ':id_objeto'  => $idObjeto,
            ':acao'       => $acao,
            ':ip'         => $ipUsuario
        ]);
    }

    /** Página principal */
    public function exibirPaginaPrincipal(): void
    {
        global $pdo;

        $sql = "SELECT Id_servico, Servico, Ativo
                  FROM TB_servico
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
            echo "O filtro é obrigatório para efetuar a pesquisa.";
            return;
        }

        try {
            $sql = "SELECT Id_servico, Servico, Ativo
                      FROM TB_servico
                     WHERE Ativo = 'S'
                       AND (Servico LIKE :termo)
                  ORDER BY Servico ASC";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([':termo' => "%{$termo}%"]);
            $servicos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $this->registrarLog($pdo, 'Consulta', 0);

            $titulo = "Administrar Serviço (resultado da pesquisa)";
            require __DIR__ . '/../../../public/front-end/Servico/index.php';

        } catch (PDOException $e) {
            error_log("Erro na pesquisa de serviços: " . $e->getMessage());
            echo "Erro ao pesquisar serviços.";
        }
    }

    /** Salvar */
    public function salvar(): void
    {
        global $pdo;

        $servico = trim($_POST['servico'] ?? '');

        if ($servico === '') {
            echo "Preencha os campos obrigatórios."; 
            return;
        }

        try {
            $sql = "INSERT INTO TB_servico (Servico, Ativo)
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
            echo "Erro no cadastro dos dados. Entre em contato com o administrador do sistema.";
        }
    }

    /** Atualizar */
    public function atualizar(): void
    {
        global $pdo;

        $id = $_POST['id'] ?? null;
        $servico = trim($_POST['servico'] ?? '');

        if (!filter_var($id, FILTER_VALIDATE_INT) || (int)$id <= 0 || $servico === '') {
            echo "Preencha os campos obrigatórios.";
            return;
        }
        $id = (int)$id;

        try {
            $sql = "UPDATE TB_servico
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
            echo "Erro na edição dos dados. Entre em contato com o administrador do sistema.";
        }
    }

    /** Deletar (exclusão lógica) */
    public function deletar(): void
    {
        global $pdo;

        $id = $_POST['id'] ?? null;
        if (!filter_var($id, FILTER_VALIDATE_INT) || (int)$id <= 0) {
            echo "ID é obrigatório para deletar.";
            return;
        }
        $id = (int)$id;

        try {
            // Exclusão lógica (Ativo = 'N') conforme tabela
            $sql = "UPDATE TB_servico 
                       SET Ativo = 'N' 
                     WHERE Id_servico = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $this->registrarLog($pdo, 'Exclusão', $id);

                header('Location: index.php?rota=servico&sucesso=3');
                exit;
            } else {
                echo "Nenhum registro encontrado para exclusão.";
            }

        } catch (PDOException $e) {
            // Checagem de vínculo (FK)
            if ($e->getCode() === '23000') { 
                header('Location: index.php?rota=servico&erro=vinculo');
                exit;
            }
            error_log("Erro ao excluir serviço: " . $e->getMessage());
            echo "Erro na exclusão dos dados. Entre em contato com o administrador do sistema.";
        }
    }
}