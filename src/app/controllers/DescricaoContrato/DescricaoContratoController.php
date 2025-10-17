<?php
// src/app/controllers/DescricaoContrato/DescricaoContratoController.php

require_once __DIR__ . '/../../models/DescricaoContrato.php';

class DescricaoContratoController
{
    public function exibirPaginaPrincipal()
    {
        global $pdo;

        $sql = "SELECT id, titulo, descricao_completa FROM descricoes_contrato
                WHERE ativo = 1 ORDER BY id DESC";
        $stmt = $pdo->query($sql);
        $descricoes = $stmt->fetchAll();

        $titulo = "Administrar Descrição do Contrato";
        require __DIR__ . '/../../../public/front-end/DescricaoContrato/index.php';
    }

    public function pesquisar()
    {
        global $pdo;

        $tituloPesq = trim($_POST['tituloPesq'] ?? '');

        if ($tituloPesq === '') {
            echo "O filtro é obrigatório para poder efetuar a pesquisa.";
            return;
        }

        $sql = "SELECT id, titulo, descricao_completa
                  FROM descricoes_contrato
                 WHERE ativo = 1 AND titulo LIKE :t
              ORDER BY titulo ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':t', '%'.$tituloPesq.'%');
        $stmt->execute();
        $descricoes = $stmt->fetchAll();

        $titulo = "Administrar Descrição do Contrato (resultado da pesquisa)";
        require __DIR__ . '/../../../public/front-end/DescricaoContrato/index.php';
    }

    public function salvar()
    {
        global $pdo;

        $titulo = trim($_POST['titulo'] ?? '');
        $descricao_completa = trim($_POST['descricao_completa'] ?? '');

        if ($titulo === '') {
            echo "Título é obrigatório.";
            return;
        }

        $sql = "INSERT INTO descricoes_contrato (titulo, descricao_completa, ativo)
                VALUES (:titulo, :descricao, 1)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':titulo', $titulo);
        $stmt->bindParam(':descricao', $descricao_completa);

        if ($stmt->execute()) {
            header('Location: index.php?rota=descricaoContrato&sucesso=1');
            exit;
        } else {
            echo "Erro ao salvar descrição.";
        }
    }

    public function atualizar()
    {
        global $pdo;

        $id = $_POST['id'] ?? null;
        $titulo = trim($_POST['titulo'] ?? '');
        $descricao_completa = trim($_POST['descricao_completa'] ?? '');

        if (!$id || $titulo === '') {
            echo "ID e Título são obrigatórios.";
            return;
        }

        $sql = "UPDATE descricoes_contrato
                   SET titulo = :titulo,
                       descricao_completa = :descricao
                 WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':titulo', $titulo);
        $stmt->bindParam(':descricao', $descricao_completa);
        $stmt->bindParam(':id', $id);

        if ($stmt->execute()) {
            header('Location: index.php?rota=descricaoContrato&sucesso=2');
            exit;
        } else {
            echo "Erro ao atualizar descrição.";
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

        // Exclusão LÓGICA para não violar FK em contratos
        $sql = "UPDATE descricoes_contrato SET ativo = 0 WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id);

        if ($stmt->execute()) {
            header('Location: index.php?rota=descricaoContrato&sucesso=3');
            exit;
        } else {
            echo "Erro ao deletar descrição.";
        }
    }
}
