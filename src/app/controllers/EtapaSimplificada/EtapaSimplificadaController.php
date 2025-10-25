<?php
// src/app/controllers/EtapaSimplificada/EtapaSimplificadaController.php

require_once __DIR__ . '/../../models/EtapaSimplificada.php';

class EtapaSimplificadaController
{
    /** Registra evento na tabela de logs (ignora erro se estrutura difere) */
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
            // silencioso
        }
    }

    /** Página principal (lista) - rota=etapaSimplificada */
    public function exibirPaginaPrincipal(): void
    {
        global $pdo;

        $sql = "
            SELECT
                Id_etapa_simplificada AS id,
                Etapa_simplificada    AS nome_etapa,
                Ativo,
                criado_em,
                atualizado_em
            FROM comercial.tb_etapa_simplificada
            WHERE Ativo = 'S'
            ORDER BY Id_etapa_simplificada DESC
        ";
        $stmt = $pdo->query($sql);
        $etapas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $titulo = "Etapa Simplificada";
        require __DIR__ . '/../../../public/front-end/EtapaSimplificada/index.php';
    }

    /** Pesquisa - rota=pesquisarEtapaSimplificada (view envia etapaPesq) */
    public function pesquisar(): void
    {
        global $pdo;

        $termo = trim($_POST['etapaPesq'] ?? '');
        if ($termo === '') {
            header('Location: index.php?rota=etapaSimplificada&erro=filtro');
            exit;
        }

        $sql = "
            SELECT
                Id_etapa_simplificada AS id,
                Etapa_simplificada    AS nome_etapa,
                Ativo
            FROM comercial.tb_etapa_simplificada
            WHERE Ativo = 'S'
              AND Etapa_simplificada LIKE :termo
            ORDER BY Etapa_simplificada ASC
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':termo', "%{$termo}%");
        $stmt->execute();
        $etapas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->registrarLog($pdo, null, 'Consulta EtapaSimplificada', "Filtro: {$termo}");
        $titulo = "Etapa Simplificada (resultado da pesquisa)";
        require __DIR__ . '/../../../public/front-end/EtapaSimplificada/index.php';
    }

    /** Inserir - rota=salvarEtapaSimplificada (view envia nome_etapa) */
    public function salvar(): void
    {
        global $pdo;

        // ALINHADO com name="nome_etapa" do form
        $nome = trim($_POST['nome_etapa'] ?? '');

        if ($nome === '') {
            header('Location: index.php?rota=etapaSimplificada&erro=obrigatorios');
            exit;
        }

        $sql = "
            INSERT INTO comercial.tb_etapa_simplificada
                (Etapa_simplificada, Ativo, criado_em, atualizado_em)
            VALUES
                (:nome, 'S', NOW(), NOW())
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':nome', $nome);

        if ($stmt->execute()) {
            $this->registrarLog($pdo, null, 'Inclusão EtapaSimplificada', "Novo: {$nome}");
            header('Location: index.php?rota=etapaSimplificada&sucesso=1');
            exit;
        }

        header('Location: index.php?rota=etapaSimplificada&erro=cadastro');
        exit;
    }

    /** Atualizar - rota=alterarEtapaSimplificada (view envia id e nome_etapa) */
    public function atualizar(): void
    {
        global $pdo;

        // ALINHADO com inputs do modal Alterar
        $id   = (int)($_POST['id'] ?? 0);
        $nome = trim($_POST['nome_etapa'] ?? '');

        if ($id <= 0 || $nome === '') {
            header('Location: index.php?rota=etapaSimplificada&erro=obrigatorios');
            exit;
        }

        $sql = "
            UPDATE comercial.tb_etapa_simplificada
               SET Etapa_simplificada = :nome,
                   atualizado_em      = NOW()
             WHERE Id_etapa_simplificada = :id
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':id',   $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $this->registrarLog($pdo, null, 'Alteração EtapaSimplificada', "ID {$id} => {$nome}");
            header('Location: index.php?rota=etapaSimplificada&sucesso=2');
            exit;
        }

        header('Location: index.php?rota=etapaSimplificada&erro=alteracao');
        exit;
    }

    /** Deletar - rota=deletarEtapaSimplificada (view envia id) */
    public function deletar(): void
    {
        global $pdo;

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            header('Location: index.php?rota=etapaSimplificada&erro=obrigatorios');
            exit;
        }

        try {
            // exclusão física; troque por UPDATE ... Ativo='N' se quiser exclusão lógica
            $sql = "DELETE FROM comercial.tb_etapa_simplificada
                     WHERE Id_etapa_simplificada = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $this->registrarLog($pdo, null, 'Exclusão EtapaSimplificada', "ID {$id}");
            header('Location: index.php?rota=etapaSimplificada&sucesso=3');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') { // violação FK
                header('Location: index.php?rota=etapaSimplificada&erro=vinculo');
                exit;
            }
            throw $e;
        }
    }
}
