<?php
// src/app/controllers/EtapaSimplificada/EtapaSimplificadaController.php
require_once __DIR__ . '/../../models/EtapaSimplificada.php';

class EtapaSimplificadaController
{
    /** Registra evento na tabela de logs */
    private function registrarLog(PDO $pdo, ?int $idUsuario, string $acao, string $detalhes = ''): void
    {
        try {
            $sql = "INSERT INTO comercial.tb_logs (id_usuario, acao, detalhes, ip_origem)
                    VALUES (:id_usuario, :acao, :detalhes, :ip)";
            $stmt = $pdo->prepare($sql);
            $ip = $_SERVER['REMOTE_ADDR'] ?? null;
            $stmt->execute([
                ':id_usuario' => $idUsuario,
                ':acao'       => $acao,
                ':detalhes'   => $detalhes,
                ':ip'         => $ip
            ]);
        } catch (Throwable $e) {
            // Não quebra se a tabela de logs tiver estrutura diferente
        }
    }

    /** Página principal (lista de etapas) */
    public function exibirPaginaPrincipal(): void
    {
        global $pdo;

        $sql = "SELECT Id_etapa_simplificada, Etapa_simplificada, Ativo, criado_em, atualizado_em
                  FROM comercial.tb_etapa_simplificada
                 WHERE Ativo = 'S'
              ORDER BY Id_etapa_simplificada DESC";
        $stmt = $pdo->query($sql);
        $etapas = $stmt->fetchAll();

        $titulo = "Etapa Simplificada";
        require __DIR__ . '/../../../public/front-end/EtapaSimplificada/index.php';
    }

    /** Pesquisa pelo nome da etapa */
    public function pesquisar(): void
    {
        global $pdo;

        $termo = trim($_POST['etapaPesq'] ?? '');
        if ($termo === '') {
            echo "O filtro é obrigatório para poder efetuar a pesquisa.";
            return;
        }

        $sql = "SELECT Id_etapa_simplificada, Etapa_simplificada, Ativo
                  FROM comercial.tb_etapa_simplificada
                 WHERE Ativo = 'S'
                   AND Etapa_simplificada LIKE :termo
              ORDER BY Etapa_simplificada ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':termo', "%{$termo}%");
        $stmt->execute();
        $etapas = $stmt->fetchAll();

        $this->registrarLog($pdo, null, 'Consulta EtapaSimplificada', "Filtro: {$termo}");
        $titulo = "Etapa Simplificada (resultado da pesquisa)";
        require __DIR__ . '/../../../public/front-end/EtapaSimplificada/index.php';
    }

    /** Cria uma nova etapa */
    public function salvar(): void
    {
        global $pdo;

        $nome = trim($_POST['Etapa_simplificada'] ?? '');
        if ($nome === '') {
            echo "Preencha os campos obrigatórios.";
            return;
        }

        $sql = "INSERT INTO comercial.tb_etapa_simplificada (Etapa_simplificada, Ativo)
                VALUES (:nome, 'S')";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':nome', $nome);

        if ($stmt->execute()) {
            $this->registrarLog($pdo, null, 'Inclusão EtapaSimplificada', "Novo: {$nome}");
            header('Location: index.php?rota=etapaSimplificada&sucesso=1');
            exit;
        }
        echo "Erro no cadastro dos dados. Entre em contato com o administrador do sistema.";
    }

    /** Atualiza uma etapa existente */
    public function atualizar(): void
    {
        global $pdo;

        $id   = $_POST['Id_etapa_simplificada'] ?? null;
        $nome = trim($_POST['Etapa_simplificada'] ?? '');

        if (!$id || $nome === '') {
            echo "Preencha os campos obrigatórios.";
            return;
        }

        $sql = "UPDATE comercial.tb_etapa_simplificada
                   SET Etapa_simplificada = :nome
                 WHERE Id_etapa_simplificada = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':id', $id);

        if ($stmt->execute()) {
            $this->registrarLog($pdo, null, 'Alteração EtapaSimplificada', "ID {$id} => {$nome}");
            header('Location: index.php?rota=etapaSimplificada&sucesso=2');
            exit;
        }
        echo "Erro na edição dos dados. Entre em contato com o administrador do sistema.";
    }

    /** Deleta uma etapa */
    public function deletar(): void
    {
        global $pdo;

        $id = $_POST['Id_etapa_simplificada'] ?? null;
        if (!$id) {
            echo "ID é obrigatório para deletar.";
            return;
        }

        try {
            $sql = "DELETE FROM comercial.tb_etapa_simplificada WHERE Id_etapa_simplificada = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->execute();

            $this->registrarLog($pdo, null, 'Exclusão EtapaSimplificada', "ID {$id}");
            header('Location: index.php?rota=etapaSimplificada&sucesso=3');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') { // chave estrangeira
                header('Location: index.php?rota=etapaSimplificada&erro=vinculo');
                exit;
            }
            throw $e;
        }
    }
}
