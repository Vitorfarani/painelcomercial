<?php

// de controllers/ObjetivoProposta -> sobe 2 e entra em models
require_once __DIR__ . '/../../models/ObjetivoProposta.php';

class ObjetivoPropostaController
{
    public function exibirPaginaPrincipal()
    {
        global $pdo;

        $sql = "SELECT * FROM objetivos_proposta WHERE ativo = 1 ORDER BY id DESC";
        $stmt = $pdo->query($sql);
        $objetivos = $stmt->fetchAll();

        $titulo = "Administrar Objetivo da Proposta";

        // de controllers/ObjetivoProposta -> sobe 3 e entra em public/front-end/ObjetivoProposta
        require __DIR__ . '/../../../public/front-end/ObjetivoProposta/index.php';
    }

    public function pesquisar()
    {
        global $pdo;

        $descricaoPesq = $_POST['descricaoPesq'] ?? null;

        if (!$descricaoPesq) {
            echo "O filtro é obrigatório para poder efetuar a pesquisa.";
            return;
        }

        $sql = "SELECT * 
                  FROM objetivos_proposta 
                 WHERE descricao LIKE :descricao 
                   AND ativo = 1 
              ORDER BY descricao DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':descricao', '%' . $descricaoPesq . '%');
        $stmt->execute();
        $objetivos = $stmt->fetchAll();

        $titulo = "Administrar Objetivo da Proposta (resultado da pesquisa)";
        require __DIR__ . '/../../../public/front-end/ObjetivoProposta/index.php';
    }

    public function salvar()
    {
        global $pdo;

        $descricao = $_POST['descricao'] ?? null;

        if (!$descricao) {
            echo "Descrição é obrigatória.";
            return;
        }

        $sql = "INSERT INTO objetivos_proposta (descricao, ativo) VALUES (:descricao, 1)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':descricao', $descricao);

        if ($stmt->execute()) {
            header('Location: index.php?rota=objetivo&sucesso=1');
            exit;
        } else {
            echo "Erro ao salvar objetivo.";
        }
    }

    public function atualizar()
    {
        global $pdo;

        $id = $_POST['id'] ?? null;
        $descricao = $_POST['descricao'] ?? null;

        if (!$id || !$descricao) {
            echo "ID e descrição são obrigatórios.";
            return;
        }

        $sql = "UPDATE objetivos_proposta SET descricao = :descricao WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':descricao', $descricao);
        $stmt->bindParam(':id', $id);

        if ($stmt->execute()) {
            header('Location: index.php?rota=objetivo&sucesso=2');
            exit;
        } else {
            echo "Erro ao atualizar objetivo.";
        }
    }

    public function deletar()
    {
        global $pdo;

        $id = $_POST['id'] ?? null;

        if (!$id) {
            echo "ID é obrigatório para deletar.";
            return;
        }

        $sql = "DELETE FROM objetivos_proposta WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id);

        if ($stmt->execute()) {
            header('Location: index.php?rota=objetivo&sucesso=3');
            exit;
        } else {
            echo "Erro ao deletar objetivo.";
        }
    }
}

