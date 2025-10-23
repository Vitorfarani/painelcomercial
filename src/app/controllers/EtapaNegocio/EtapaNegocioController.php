<?php

// Caminho para o model
require_once __DIR__ . '/../../models/EtapaNegocio.php';

class EtapaNegocioController
{
    /**
     * Registrar log no sistema (tb_logs)
     */
    private function registrarLog(PDO $pdo, ?int $idUsuario, string $acao, string $detalhes = ''): void
    {
        try {
            $sql = "INSERT INTO tb_logs (id_usuario, acao, detalhes, ip_origem)
                    VALUES (:id_usuario, :acao, :detalhes, :ip)";
            $stmt = $pdo->prepare($sql);
            $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

            $stmt->execute([
                ':id_usuario' => $idUsuario,
                ':acao'       => $acao,
                ':detalhes'   => $detalhes,
                ':ip'         => $ip
            ]);
        } catch (PDOException $e) {
            error_log("Erro ao registrar log: " . $e->getMessage());
        }
    }

    /**
     * Página principal (listar etapas)
     */
    public function exibirPaginaPrincipal(): void
    {
        global $pdo;

        try {
            $sql = "SELECT id_etapa_negocio, nome_etapa, ordem, ativo
                      FROM tb_etapa_negocio
                     WHERE ativo = 1
                  ORDER BY id_etapa_negocio DESC";
            $stmt = $pdo->query($sql);
            $etapas = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $titulo = "Administrar Etapa do Negócio";

            require __DIR__ . '/../../../public/front-end/EtapaNegocio/index.php';
        } catch (PDOException $e) {
            error_log("Erro ao listar etapas: " . $e->getMessage());
            echo "Erro ao carregar etapas do negócio.";
        }
    }

    /**
     * Pesquisa por nome da etapa
     */
    public function pesquisar(): void
    {
        global $pdo;

        $termo = trim($_POST['nomePesq'] ?? '');
        if ($termo === '') {
            echo "O filtro é obrigatório para poder efetuar a pesquisa.";
            return;
        }

        try {
            $sql = "SELECT id_etapa_negocio, nome_etapa, ordem, ativo
                      FROM tb_etapa_negocio
                     WHERE ativo = 1 AND nome_etapa LIKE :termo
                  ORDER BY nome_etapa ASC";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':termo', '%' . $termo . '%');
            $stmt->execute();
            $etapas = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $this->registrarLog($pdo, null, 'Consulta EtapaNegocio', "Filtro: {$termo}");

            $titulo = "Administrar Etapa do Negócio (resultado da pesquisa)";
            require __DIR__ . '/../../../public/front-end/EtapaNegocio/index.php';
        } catch (PDOException $e) {
            error_log("Erro na pesquisa de etapas: " . $e->getMessage());
            echo "Erro ao pesquisar etapas do negócio.";
        }
    }
    /** Salvar */
    public function salvar(): void
    {
        global $pdo;

        $nome = trim($_POST['nome_etapa'] ?? '');
        $ordem = $_POST['ordem'] ?? null;

        if ($nome === '') {
            echo "O campo 'Etapa do Negócio' é obrigatório.";
            return;
        }

        try {
            $sql = "INSERT INTO tb_etapa_negocio (nome_etapa, ordem, ativo) 
                    VALUES (:nome, :ordem, 1)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':nome', $nome);
            $stmt->bindValue(
                ':ordem',
                $ordem !== '' ? $ordem : null,
                $ordem !== '' ? PDO::PARAM_INT : PDO::PARAM_NULL
            );

            $stmt->execute();

            $this->registrarLog($pdo, null, 'Inclusão EtapaNegocio', "Novo: {$nome}");
            header('Location: index.php?rota=etapaNegocio&sucesso=1');
            exit;

        } catch (PDOException $e) {
            error_log("Erro ao salvar etapa do negócio: " . $e->getMessage());
            echo "Erro ao salvar etapa do negócio.<br><strong>DEBUG:</strong> " . $e->getMessage();
        }
    }

    /** Atualizar */
    public function atualizar(): void
    {
        global $pdo;

        $id_etapa_negocio = $_POST['id'] ?? null;
        $nome  = trim($_POST['nome_etapa'] ?? '');
        $ordem = $_POST['ordem'] ?? null;

        if (!$id_etapa_negocio || $nome === '') {
            echo "ID e 'Etapa do Negócio' são obrigatórios.";
            return;
        }

        try {
            $sql = "UPDATE tb_etapa_negocio 
                       SET nome_etapa = :nome,
                           ordem = :ordem
                     WHERE id_etapa_negocio = :id_etapa_negocio";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':nome', $nome);
            $stmt->bindValue(
                ':ordem',
                $ordem !== '' ? $ordem : null,
                $ordem !== '' ? PDO::PARAM_INT : PDO::PARAM_NULL
            );
            $stmt->bindValue(':id_etapa_negocio', $id_etapa_negocio, PDO::PARAM_INT);

            $stmt->execute();

            $this->registrarLog($pdo, null, 'Alteração EtapaNegocio', "ID {$id_etapa_negocio} => {$nome}");
            header('Location: index.php?rota=etapaNegocio&sucesso=2');
            exit;

        } catch (PDOException $e) {
            error_log("Erro ao atualizar etapa: " . $e->getMessage());
            echo "Erro ao atualizar etapa.<br><strong>DEBUG:</strong> " . $e->getMessage();
        }
    }

    /** Deletar (exclusão lógica) */
    public function deletar(): void
    {
        global $pdo;

        $id_etapa_negocio = $_POST['id'] ?? null;
        if (!$id_etapa_negocio) {
            echo "ID é obrigatório para deletar.";
            return;
        }

        try {
            // Exclusão lógica (padronizada no projeto)
            $sql = "UPDATE tb_etapa_negocio 
                       SET ativo = 0 
                     WHERE id_etapa_negocio = :id_etapa_negocio";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id_etapa_negocio', $id_etapa_negocio, PDO::PARAM_INT);
            $stmt->execute();

            $this->registrarLog($pdo, null, 'Exclusão EtapaNegocio', "ID {$id_etapa_negocio} desativado");
            header('Location: index.php?rota=etapaNegocio&sucesso=3');
            exit;

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                header('Location: index.php?rota=etapaNegocio&erro=vinculo');
                exit;
            }
            error_log("Erro ao excluir etapa: " . $e->getMessage());
            echo "Erro ao excluir etapa.<br><strong>DEBUG:</strong> " . $e->getMessage();
        }
    }
}
