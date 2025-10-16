<?php
// src/app/controllers/Orgao/OrgaoController.php

require_once __DIR__ . '/../../models/Orgao.php';

class OrgaoController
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

        $sql = "SELECT id, sigla, nome_orgao, ativo
                  FROM orgaos
                 WHERE ativo = 1
              ORDER BY id DESC";
        $stmt = $pdo->query($sql);
        $orgaos = $stmt->fetchAll();

        $titulo = "Administrar Órgão";
        require __DIR__ . '/../../../public/front-end/Orgao/index.php';
    }

    public function pesquisar(): void
    {
        global $pdo;

        $termo = trim($_POST['orgaoPesq'] ?? '');
        if ($termo === '') {
            echo "O filtro é obrigatório para poder efetuar a pesquisa.";
            return;
        }

        $sql = "SELECT id, sigla, nome_orgao, ativo
                  FROM orgaos
                 WHERE ativo = 1
                   AND (sigla LIKE :termo OR nome_orgao LIKE :termo)
              ORDER BY nome_orgao ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':termo', "%{$termo}%");
        $stmt->execute();
        $orgaos = $stmt->fetchAll();

        $this->registrarLog($pdo, null, 'Consulta Orgao', "Filtro: {$termo}");
        $titulo = "Administrar Órgão (resultado da pesquisa)";
        require __DIR__ . '/../../../public/front-end/Orgao/index.php';
    }

    public function salvar(): void
    {
        global $pdo;

        $sigla = trim($_POST['sigla'] ?? '');
        $descricao = trim($_POST['nome_orgao'] ?? '');

        if ($sigla === '' || $descricao === '') {
            echo "Sigla e Descrição são obrigatórias.";
            return;
        }

        $sql = "INSERT INTO orgaos (sigla, nome_orgao, ativo)
                VALUES (:sigla, :nome_orgao, 1)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':sigla', $sigla);
        $stmt->bindValue(':nome_orgao', $descricao);

        if ($stmt->execute()) {
            $this->registrarLog($pdo, null, 'Inclusão Orgao', "Novo: {$sigla} - {$descricao}");
            header('Location: index.php?rota=orgao&sucesso=1');
            exit;
        }

        echo "Erro ao salvar órgão.";
    }

    public function atualizar(): void
    {
        global $pdo;

        $id = $_POST['id'] ?? null;
        $sigla = trim($_POST['sigla'] ?? '');
        $descricao = trim($_POST['nome_orgao'] ?? '');

        if (!$id || $sigla === '' || $descricao === '') {
            echo "ID, Sigla e Descrição são obrigatórios.";
            return;
        }

        $sql = "UPDATE orgaos
                   SET sigla = :sigla, nome_orgao = :nome_orgao
                 WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':sigla', $sigla);
        $stmt->bindValue(':nome_orgao', $descricao);
        $stmt->bindValue(':id', $id);

        if ($stmt->execute()) {
            $this->registrarLog($pdo, null, 'Alteração Orgao', "ID {$id} => {$sigla} - {$descricao}");
            header('Location: index.php?rota=orgao&sucesso=2');
            exit;
        }

        echo "Erro ao atualizar órgão.";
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
            $sql = "DELETE FROM orgaos WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->execute();

            $this->registrarLog($pdo, null, 'Exclusão Orgao', "ID {$id}");
            header('Location: index.php?rota=orgao&sucesso=3');
            exit;
        } catch (PDOException $e) {
            // 23000 = integridade referencial (FK em contratos)
            if ($e->getCode() === '23000') {
                header('Location: index.php?rota=orgao&erro=vinculo');
                exit;
            }
            throw $e;
        }
    }
}
