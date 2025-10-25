<?php

// de controllers/ObjetivoProposta -> sobe 2 e entra em models
require_once __DIR__ . '/../../models/ObjetivoProposta.php';

class ObjetivoPropostaController
{
    public function exibirPaginaPrincipal(): void
    {
        global $pdo;

        $sql = "SELECT 
                    id_objetivo_proposta AS id,
                    titulo,
                    descricao,
                    ativo
                  FROM comercial.tb_objetivo_proposta
                 WHERE ativo = 1
              ORDER BY id_objetivo_proposta DESC";
        $stmt = $pdo->query($sql);
        $objetivos = $stmt->fetchAll();

        $titulo = 'Administrar Objetivo da Proposta';
        require __DIR__ . '/../../../public/front-end/ObjetivoProposta/index.php';
    }

    public function pesquisar(): void
    {
        global $pdo;

        $descricaoPesq = $_POST['descricaoPesq'] ?? null;
        if (!$descricaoPesq) {
            echo 'O filtro é obrigatório para poder efetuar a pesquisa.';
            return;
        }

        $sql = "SELECT 
                    id_objetivo_proposta AS id,
                    titulo,
                    descricao,
                    ativo
                  FROM comercial.tb_objetivo_proposta
                 WHERE ativo = 1
                   AND (descricao LIKE :q OR titulo LIKE :q)
              ORDER BY titulo DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':q', '%' . $descricaoPesq . '%');
        $stmt->execute();
        $objetivos = $stmt->fetchAll();

        $titulo = 'Administrar Objetivo da Proposta (resultado da pesquisa)';
        require __DIR__ . '/../../../public/front-end/ObjetivoProposta/index.php';
    }

    public function salvar(): void
    {
        global $pdo;

        // vem só um campo do form
        $descricao = trim($_POST['descricao'] ?? '');

        if ($descricao === '') {
            echo 'A Descrição é obrigatória.';
            return;
        }

        // se a coluna "titulo" não puder ser NULL, geramos um título automático
        $tituloGerado = mb_strimwidth(preg_replace('/\s+/', ' ', $descricao), 0, 80, '…', 'UTF-8');

        $sql = "INSERT INTO comercial.tb_objetivo_proposta (titulo, descricao, ativo)
                VALUES (:titulo, :descricao, 1)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':titulo', $tituloGerado);
        $stmt->bindParam(':descricao', $descricao);

        if ($stmt->execute()) {
            header('Location: index.php?rota=objetivo&sucesso=1');
            exit;
        }
        echo 'Erro ao salvar objetivo.';
    }

    public function atualizar(): void
    {
        global $pdo;

        $id         = $_POST['id_objetivo_proposta'] ?? ($_POST['id'] ?? null);
        $descricao  = trim($_POST['descricao'] ?? '');

        if (!$id || $descricao === '') {
            echo 'ID e Descrição são obrigatórios.';
            return;
        }

        // mantém a mesma regra do salvar: título derivado da descrição
        $tituloGerado = mb_strimwidth(preg_replace('/\s+/', ' ', $descricao), 0, 80, '…', 'UTF-8');

        $sql = "UPDATE comercial.tb_objetivo_proposta
                SET titulo = :titulo,
                    descricao = :descricao
                WHERE id_objetivo_proposta = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':titulo', $tituloGerado);
        $stmt->bindParam(':descricao', $descricao);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            header('Location: index.php?rota=objetivo&sucesso=2');
            exit;
        }
        echo 'Erro ao atualizar objetivo.';
    }


    public function deletar(): void
    {
        global $pdo;

        // aceita tanto 'id' quanto 'id_objetivo_proposta' do form
        $id = $_POST['id_objetivo_proposta'] ?? ($_POST['id'] ?? null);
        if (!$id) {
            echo 'ID é obrigatório para deletar.';
            return;
        }

        // exclusão lógica para evitar problemas com FK
        $sql = "UPDATE comercial.tb_objetivo_proposta
                   SET ativo = 0
                 WHERE id_objetivo_proposta = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            header('Location: index.php?rota=objetivo&sucesso=3');
            exit;
        }
        echo 'Erro ao deletar objetivo.';
    }
}
