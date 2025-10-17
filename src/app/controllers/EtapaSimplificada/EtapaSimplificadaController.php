<?php
// src/app/controllers/EtapaSimplificada/EtapaSimplificadaController.php
require_once __DIR__ . '/../../models/EtapaSimplificada.php';

class EtapaSimplificadaController
{
    private function registrarLog(PDO $pdo, ?int $idUsuario, string $acao, string $detalhes = ''): void
    {
        $sql = "INSERT INTO logs (id_usuario, acao, detalhes, ip_origem)
                VALUES (:id_usuario, :acao, :detalhes, :ip)";
        $stmt = $pdo->prepare($sql);
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $stmt->execute([
            ':id_usuario' => $idUsuario,
            ':acao'       => $acao,
            ':detalhes'   => $detalhes,
            ':ip'         => $ip
        ]);
    }

    public function exibirPaginaPrincipal(): void
    {
        global $pdo;

        $sql = "SELECT id, nome_etapa, ativo
                  FROM etapas_simplificadas
                 WHERE ativo = 1
              ORDER BY id DESC";
        $stmt = $pdo->query($sql);
        $etapas = $stmt->fetchAll();

        $titulo = "Etapa Simplificada";
        require __DIR__ . '/../../../public/front-end/EtapaSimplificada/index.php';
    }

    public function pesquisar(): void
    {
        global $pdo;

        $termo = trim($_POST['etapaPesq'] ?? '');
        if ($termo === '') {
            echo "O filtro é obrigatório para poder efetuar a pesquisa.";
            return;
        }

        $sql = "SELECT id, nome_etapa, ativo
                  FROM etapas_simplificadas
                 WHERE ativo = 1
                   AND nome_etapa LIKE :termo
              ORDER BY nome_etapa ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':termo', "%{$termo}%");
        $stmt->execute();
        $etapas = $stmt->fetchAll();

        $this->registrarLog($pdo, null, 'Consulta EtapaSimplificada', "Filtro: {$termo}");
        $titulo = "Etapa Simplificada (resultado da pesquisa)";
        require __DIR__ . '/../../../public/front-end/EtapaSimplificada/index.php';
    }

    public function salvar(): void
    {
        global $pdo;

        $nome = trim($_POST['nome_etapa'] ?? '');
        if ($nome === '') {
            echo "Preencha os campos obrigatórios.";
            return;
        }

        $sql = "INSERT INTO etapas_simplificadas (nome_etapa, ativo)
                VALUES (:nome_etapa, 1)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':nome_etapa', $nome);

        if ($stmt->execute()) {
            $this->registrarLog($pdo, null, 'Inclusão EtapaSimplificada', "Novo: {$nome}");
            header('Location: index.php?rota=etapaSimplificada&sucesso=1');
            exit;
        }
        echo "Erro no cadastro dos dados. Entre em contato com o administrador do sistema.";
    }

    public function atualizar(): void
    {
        global $pdo;

        $id = $_POST['id'] ?? null;
        $nome = trim($_POST['nome_etapa'] ?? '');

        if (!$id || $nome === '') {
            echo "Preencha os campos obrigatórios.";
            return;
        }

        $sql = "UPDATE etapas_simplificadas
                   SET nome_etapa = :nome_etapa
                 WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':nome_etapa', $nome);
        $stmt->bindValue(':id', $id);

        if ($stmt->execute()) {
            $this->registrarLog($pdo, null, 'Alteração EtapaSimplificada', "ID {$id} => {$nome}");
            header('Location: index.php?rota=etapaSimplificada&sucesso=2');
            exit;
        }
        echo "Erro na edição dos dados. Entre em contato com o administrador do sistema.";
    }

    public function deletar(): void
    {
        global $pdo;

        $id = $_POST['id'] ?? null;
        if (!$id) {
            echo "ID é obrigatório para deletar.";
            return;
        }

        try {
            $sql = "DELETE FROM etapas_simplificadas WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->execute();

            $this->registrarLog($pdo, null, 'Exclusão EtapaSimplificada', "ID {$id}");
            header('Location: index.php?rota=etapaSimplificada&sucesso=3');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') { // FK (se algum dia referenciar contratos, por ex.)
                header('Location: index.php?rota=etapaSimplificada&erro=vinculo');
                exit;
            }
            throw $e;
        }
    }
}
