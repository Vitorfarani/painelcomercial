<?php
// src/app/controllers/Diretoria/DiretoriaController.php

class DiretoriaController
{
    /**
     * Registra uma ação na nova tabela de auditoria (TB_Auditoria)
     *
     * @param PDO $pdo Conexão PDO
     * @param ?int $idUsuario ID do usuário (se houver)
     * @param string $acao Ação realizada (ex: 'Inclusão', 'Alteração')
     * @param int $idObjeto O ID do registro que foi afetado (ex: Id_diretoria)
     */
    private function registrarLog(PDO $pdo, ?int $idUsuario, string $acao, int $idObjeto): void
    {
        // ==================================================================
        // CORREÇÃO 1: Corrigido de 'TB_Auditoria' para 'tb_auditoria'
        // ==================================================================
        $sql = "INSERT INTO tb_auditoria 
                    (Usuario, TB_Objeto, idObjeto, Acao, DT_Acao, HR_Acao, IP_Usuario)
                VALUES 
                    (:Usuario, :TB_Objeto, :idObjeto, :Acao, CURDATE(), CURTIME(), :IP_Usuario)";
        
        $stmt = $pdo->prepare($sql);
        
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'desconhecido';
        
        $usuarioLog = $idUsuario ? (string)$idUsuario : 'sistema';

        $stmt->execute([
            ':Usuario'    => $usuarioLog,
            ':TB_Objeto'  => 'tb_diretoria', // Tabela que este controller gerencia
            ':idObjeto'   => $idObjeto,
            ':Acao'       => $acao,
            ':IP_Usuario' => $ip
        ]);
    }

    /** Lista inicial (todos ativos) */
    public function exibirPaginaPrincipal(): void
    {
        global $pdo;

        // ==================================================================
        // CORREÇÃO 2: Adicionado ALIASES (as id, as sigla, as nome_diretoria)
        //             para que os dados cheguem corretos no index.php
        // ==================================================================
        $sql = "SELECT Id_diretoria as id, 
                       Sigla as sigla, 
                       Descricao as nome_diretoria, 
                       Ativo as ativo
                  FROM tb_diretoria
                 WHERE Ativo = 'S'
              ORDER BY Id_diretoria DESC";
        
        $stmt = $pdo->query($sql);
        $diretorias = $stmt->fetchAll();

        $titulo = "Administrar Diretoria";
        require __DIR__ . '/../../../public/front-end/Diretoria/index.php';
    }

/** Pesquisa por sigla/nome (obrigatória, como no modelo) */
    public function pesquisar(): void
    {
        global $pdo;

        $termo = trim($_POST['diretoriaPesq'] ?? '');
        if ($termo === '') {
            echo "O filtro é obrigatório para poder efetuar a pesquisa.";
            return;
        }

        // ==================================================================
        // CORREÇÃO: A consulta agora usa :termo1 e :termo2
        // ==================================================================
        $sql = "SELECT Id_diretoria as id, 
                       Sigla as sigla, 
                       Descricao as nome_diretoria, 
                       Ativo as ativo
                  FROM tb_diretoria
                 WHERE Ativo = 'S'
                   AND (Sigla LIKE :termo1 OR Descricao LIKE :termo2)
              ORDER BY Descricao ASC";
        
        $stmt = $pdo->prepare($sql);
        
        // ==================================================================
        // CORREÇÃO: Passamos os dois parâmetros no execute()
        // ==================================================================
        $stmt->execute([
            ':termo1' => "%{$termo}%",
            ':termo2' => "%{$termo}%"
        ]);
        
        $diretorias = $stmt->fetchAll();

        $this->registrarLog($pdo, null, 'Consulta Diretoria', 0);
        
        $titulo = "Administrar Diretoria (resultado da pesquisa)";
        require __DIR__ . '/../../../public/front-end/Diretoria/index.php';
    }

    /** Create */
    public function salvar(): void
    {
        global $pdo;

        $sigla = trim($_POST['sigla'] ?? '');
        // O nome 'nome_diretoria' vem do formulário do index.php e está CORRETO.
        $descricao = trim($_POST['nome_diretoria'] ?? ''); 

        if ($sigla === '' || $descricao === '') {
            echo "Sigla e Descrição são obrigatórias.";
            return;
        }

        // A checagem (WHERE Sigla) usa o nome real da coluna. CORRETO.
        $chk = $pdo->prepare("SELECT COUNT(*) FROM tb_diretoria WHERE Sigla = :sigla");
        $chk->execute([':sigla' => $sigla]);
        if ($chk->fetchColumn() > 0) {
            header('Location: index.php?rota=diretoria&erro=sigla_duplicada');
            exit;
        }

        // O INSERT usa os nomes reais das colunas (Sigla, Descricao). CORRETO.
        $sql = "INSERT INTO tb_diretoria (Sigla, Descricao, Ativo)
                VALUES (:sigla, :descricao, 'S')";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':sigla', $sigla);
        $stmt->bindValue(':descricao', $descricao); // Mapeia 'nome_diretoria' para 'Descricao'

        if ($stmt->execute()) {
            $novoId = (int)$pdo->lastInsertId();
            // Esta função agora vai funcionar (CORREÇÃO 1)
            $this->registrarLog($pdo, null, 'Inclusão Diretoria', $novoId);
            
            header('Location: index.php?rota=diretoria&sucesso=1');
            exit;
        }

        echo "Erro ao salvar diretoria.";
    }

    /** Update */
    public function atualizar(): void
    {
        global $pdo;

        $id = $_POST['id'] ?? null;
        $sigla = trim($_POST['sigla'] ?? '');
        $descricao = trim($_POST['nome_diretoria'] ?? ''); // Vindo do formulário. CORRETO.

        // Validação do ID (para evitar o erro 'undefined' que corrigimos antes)
        if (!filter_var($id, FILTER_VALIDATE_INT) || (int)$id <= 0) {
             echo "ID, Sigla e Descrição são obrigatórios e válidos.";
             return;
        }
        $id = (int)$id;

        // A checagem (WHERE Sigla, Id_diretoria) usa nomes reais. CORRETO.
        $chk = $pdo->prepare("SELECT COUNT(*) FROM tb_diretoria WHERE Sigla = :sigla AND Id_diretoria <> :id");
        $chk->execute([':sigla' => $sigla, ':id' => $id]);
        if ($chk->fetchColumn() > 0) {
            header('Location: index.php?rota=diretoria&erro=sigla_duplicada');
            exit;
        }

        // O UPDATE usa nomes reais (Sigla, Descricao, Id_diretoria). CORRETO.
        $sql = "UPDATE tb_diretoria
                   SET Sigla = :sigla, Descricao = :descricao
                 WHERE Id_diretoria = :id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':sigla', $sigla);
        $stmt->bindValue(':descricao', $descricao);
        $stmt->bindValue(':id', $id);

        if ($stmt->execute()) {
            $this->registrarLog($pdo, null, 'Alteração Diretoria', $id);
            
            header('Location: index.php?rota=diretoria&sucesso=2');
            exit;
        }

        echo "Erro ao atualizar diretoria.";
    }

    /** Delete (hard delete como no exemplo do Órgão) */
    public function deletar(): void
    {
        global $pdo;

        $id = $_POST['id'] ?? null;
        
        // Validação do ID (para evitar o erro 'undefined' que corrigimos antes)
        if (!filter_var($id, FILTER_VALIDATE_INT) || (int)$id <= 0) {
            echo "ID inválido ou não fornecido para deletar.";
            return;
        }
        $id = (int)$id;


        try {
            // O DELETE usa nome real (Id_diretoria). CORRETO.
            $sql = "DELETE FROM tb_diretoria WHERE Id_diretoria = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->execute();

            $this->registrarLog($pdo, null, 'Exclusão Diretoria', $id);
            
            header('Location: index.php?rota=diretoria&sucesso=3');
            exit;
        } catch (PDOException $e) {
            // 23000 => violação de FK
            if ($e->getCode() === '23000') {
                header('Location: index.php?rota=diretoria&erro=vinculo');
                exit;
            }
            throw $e;
        }
    }
}