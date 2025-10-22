<?php

require_once __DIR__ . '/../../../models/DescricaoContrato.php';

class DescricaoContratoController
{
    /**
     * Exibe a página principal com a lista de descrições de contrato.
     */
    public function exibirPaginaPrincipal()
    {
        global $pdo; // Pega a conexão PDO do escopo global
        $titulo = "Administrar Descrição do Contrato";

        // Usando o nome da tabela padrão do projeto "TB_descricao_contrato"
        $stmt = $pdo->query("SELECT * FROM TB_descricao_contrato ORDER BY Id_descricao_contrato DESC");
        $descricoes = $stmt->fetchAll();
        
        // Aponta para a view na estrutura correta do projeto
        require __DIR__ . '/../../../app/views/descricaoContrato/index.php';
    }

    /**
     * Salva uma nova descrição de contrato.
     */
    public function salvar()
    {
        global $pdo;

        $descricao = trim($_POST['descricao'] ?? '');
        if (empty($descricao)) {
            die("O campo Descrição é obrigatório.");
        }

        $sql = "INSERT INTO TB_descricao_contrato (Descricao, Ativo) VALUES (:descricao, 'S')";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':descricao', $descricao);

        if ($stmt->execute()) {
            // Redireciona para a rota correta com a mensagem de sucesso
            header('Location: /index.php?rota=descricaoContrato&sucesso=1');
            exit;
        }
    }

    /**
     * Atualiza uma descrição de contrato existente.
     */
    public function atualizar()
    {
        global $pdo;

        $id = $_POST['id'] ?? null;
        $descricao = trim($_POST['descricao'] ?? '');

        if (!$id || empty($descricao)) {
            die("ID e Descrição são obrigatórios para atualizar.");
        }

        $sql = "UPDATE TB_descricao_contrato SET Descricao = :descricao WHERE Id_descricao_contrato = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':descricao', $descricao);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            header('Location: /index.php?rota=descricaoContrato&sucesso=2');
            exit;
        }
    }

    /**
     * Deleta (fisicamente) uma descrição de contrato, seguindo o padrão dos outros controllers.
     */
    public function deletar()
    {
        global $pdo;

        $id = $_POST['id'] ?? null;
        if (!$id) {
            die("ID é obrigatório para deletar.");
        }

        $sql = "DELETE FROM TB_descricao_contrato WHERE Id_descricao_contrato = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            header('Location: /index.php?rota=descricaoContrato&sucesso=3');
            exit;
        }
    }
    
    /**
     * Pesquisa por uma descrição de contrato.
     */
    public function pesquisar()
    {
        global $pdo;

        $filtro = trim($_POST['filtro_pesquisa'] ?? '');
        $titulo = "Administrar Descrição do Contrato";

        if (empty($filtro)) {
            // Se a pesquisa estiver vazia, apenas recarrega a página principal
            $this->exibirPaginaPrincipal();
            return;
        }

        $sql = "SELECT * FROM TB_descricao_contrato WHERE Descricao LIKE :filtro ORDER BY Descricao ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':filtro', '%' . $filtro . '%');
        $stmt->execute();
        $descricoes = $stmt->fetchAll();

        require __DIR__ . '/../../../app/views/descricaoContrato/index.php';
    }
}