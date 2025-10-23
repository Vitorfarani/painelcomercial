<?php
// src/app/controllers/Orgao/OrgaoController.php

require_once __DIR__ . '/../../models/Orgao.php';

class OrgaoController
{
    /**
     * Registrar log de auditoria
     * Padrão: tb_auditoria (usuário, tabela, idObjeto, ação, data, hora, IP)
     */
    private function registrarLog(PDO $pdo, string $acao, string $detalhes = ''): void
    {
        try {
            $usuario = 'sistema'; // futuramente: $_SESSION['usuario']
            $tbObjeto = 'tb_orgao';
            $idObjeto = 0;
            $ipUsuario = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

            // 🔹 Monta a descrição da ação com limite de 45 caracteres
            $acaoLog = "{$acao}" . ($detalhes ? " - {$detalhes}" : '');
            if (mb_strlen($acaoLog) > 45) {
                $acaoLog = mb_substr($acaoLog, 0, 42) . '...';
            }

            $sql = "INSERT INTO tb_auditoria 
                        (usuario, TB_Objeto, idObjeto, acao, DT_Acao, HR_Acao, IP_Usuario)
                    VALUES 
                        (:usuario, :tb_objeto, :id_objeto, :acao, CURDATE(), CURTIME(), :ip)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':usuario'   => $usuario,
                ':tb_objeto' => $tbObjeto,
                ':id_objeto' => $idObjeto,
                ':acao'      => $acaoLog,
                ':ip'        => $ipUsuario
            ]);
        } catch (PDOException $e) {
            error_log("Erro ao registrar log de auditoria: " . $e->getMessage());
        }
    }

    /** Página principal — lista todos os órgãos ativos */
    public function exibirPaginaPrincipal(): void
    {
        global $pdo;

        try {
            $sql = "SELECT id_orgao, sigla, descricao, ativo, criado_em, atualizado_em
                      FROM tb_orgao
                     WHERE ativo = 1
                  ORDER BY id_orgao DESC";
            $stmt = $pdo->query($sql);
            $orgaos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $titulo = "Administrar Órgão";
            require __DIR__ . '/../../../public/front-end/Orgao/index.php';
        } catch (PDOException $e) {
            error_log("Erro ao carregar órgãos: " . $e->getMessage());
            echo "Erro ao carregar a lista de órgãos.";
        }
    }
    /** Pesquisa */
    public function pesquisar(): void
    {
        global $pdo;

        $termo = trim($_POST['orgaoPesq'] ?? '');
        if ($termo === '') {
            echo "O filtro é obrigatório para efetuar a pesquisa.";
            return;
        }

        try {
            // Consulta padronizada
            $sql = "SELECT id_orgao, sigla, descricao, ativo, criado_em, atualizado_em
                      FROM tb_orgao
                     WHERE ativo = 1
                       AND (sigla LIKE ? OR descricao LIKE ?)
                  ORDER BY descricao ASC";

            $stmt = $pdo->prepare($sql);
            $valor = "%{$termo}%";
            $stmt->execute([$valor, $valor]);

            $orgaos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Registra auditoria de pesquisa
            $this->registrarLog($pdo, 'Consulta', "Filtro: {$termo}");

            // Renderiza view de resultado
            $titulo = "Administrar Órgão (resultado da pesquisa)";
            require __DIR__ . '/../../../public/front-end/Orgao/index.php';

        } catch (PDOException $e) {
            error_log("Erro na pesquisa de órgãos: " . $e->getMessage());
            echo "Erro ao pesquisar órgãos.<br><strong>DEBUG:</strong> " . $e->getMessage();
        }
    }
    /** Salvar */
    public function salvar(): void
    {
        global $pdo;

        $sigla = trim($_POST['sigla'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');

        // Validação básica
        if ($sigla === '' || $descricao === '') {
            echo "Sigla e Descrição são obrigatórias.";
            return;
        }

        try {
            // Inserção do registro
            $sql = "INSERT INTO tb_orgao (sigla, descricao, ativo, criado_em, atualizado_em)
                    VALUES (:sigla, :descricao, 1, NOW(), NOW())";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':sigla', $sigla);
            $stmt->bindValue(':descricao', $descricao);
            $stmt->execute();

            // Captura o ID inserido (para futuras referências se necessário)
            $idInserido = (int)$pdo->lastInsertId();

            // Registro de auditoria (centralizado)
            $this->registrarLog($pdo, 'Inclusão', "{$sigla} - {$descricao}");

            // Redireciona com sucesso
            header('Location: index.php?rota=orgao&sucesso=1');
            exit;

        } catch (PDOException $e) {
            error_log("Erro ao salvar órgão: " . $e->getMessage());
            echo "Erro ao salvar órgão.<br><strong>DEBUG:</strong> " . $e->getMessage();
        }
    }
    /** Atualizar */
    public function atualizar(): void
    {
        global $pdo;

        $id_orgao = $_POST['id'] ?? null;
        $sigla = trim($_POST['sigla'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');

        // Validação de entrada
        if (!$id_orgao || $sigla === '' || $descricao === '') {
            echo "ID, Sigla e Descrição são obrigatórios.";
            return;
        }

        try {
            // Atualiza o registro
            $sql = "UPDATE tb_orgao
                       SET sigla = :sigla,
                           descricao = :descricao,
                           atualizado_em = NOW()
                     WHERE id_orgao = :id_orgao";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':sigla', $sigla);
            $stmt->bindValue(':descricao', $descricao);
            $stmt->bindValue(':id_orgao', $id_orgao, PDO::PARAM_INT);
            $stmt->execute();

            // Verifica se houve alteração
            if ($stmt->rowCount() > 0) {
                $this->registrarLog($pdo, 'Alteração', "ID {$id_orgao} - {$sigla} - {$descricao}");
                header('Location: index.php?rota=orgao&sucesso=2');
                exit;
            } else {
                echo "Nenhuma alteração detectada.";
            }

        } catch (PDOException $e) {
            error_log("Erro ao atualizar órgão: " . $e->getMessage());
            echo "Erro ao atualizar órgão.<br><strong>DEBUG:</strong> " . $e->getMessage();
        }
    }
    /** Deletar (exclusão lógica) */
    public function deletar(): void
    {
        global $pdo;

        $id_orgao = $_POST['id'] ?? null;
        if (!$id_orgao) {
            echo "ID é obrigatório para deletar.";
            return;
        }

        try {
            // Exclusão lógica — apenas marca como inativo
            $sql = "UPDATE tb_orgao 
                       SET ativo = 0, atualizado_em = NOW() 
                     WHERE id_orgao = :id_orgao";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id_orgao', $id_orgao, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                // Log de auditoria padronizado
                $this->registrarLog($pdo, 'Exclusão Lógica', "ID {$id_orgao} desativado");

                header('Location: index.php?rota=orgao&sucesso=3');
                exit;
            } else {
                echo "Nenhum registro encontrado para exclusão.";
            }

        } catch (PDOException $e) {
            // Tratamento de erro de chave estrangeira
            if ($e->getCode() === '23000') {
                header('Location: index.php?rota=orgao&erro=vinculo');
                exit;
            }

            error_log("Erro ao excluir órgão: " . $e->getMessage());
            echo "Erro ao excluir órgão.<br><strong>DEBUG:</strong> " . $e->getMessage();
        }
    }
}
