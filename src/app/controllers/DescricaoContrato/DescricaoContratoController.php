<?php
// src/app/controllers/DescricaoContrato/DescricaoContratoController.php
require_once __DIR__ . '/../../models/DescricaoContrato.php';

class DescricaoContratoController
{
    /** Registra log na tabela de auditoria (não quebra a execução se falhar) */
    private function registrarLog(PDO $pdo, ?int $idObjeto, string $acao, string $tabela): void
    {
        try {
            $usuario = 'admin'; // TODO: substituir pelo usuário logado
            $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

            $sql = "INSERT INTO tb_auditoria
                        (usuario, tb_objeto, id_objeto, acao, dt_acao, hr_acao, ip_usuario)
                    VALUES
                        (:usuario, :tabela, :idObjeto, :acao, CURRENT_DATE(), CURRENT_TIME(), :ip)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':usuario'  => $usuario,
                ':tabela'   => $tabela,
                ':idObjeto' => $idObjeto ?? 0,
                ':acao'     => $acao,
                ':ip'       => $ip
            ]);
        } catch (Throwable $e) {
            // log opcional
            error_log("Auditoria falhou: " . $e->getMessage());
        }
    }

    /** Página principal: lista apenas ativos */
    public function exibirPaginaPrincipal(): void
    {
        global $pdo;

        $titulo = "Administrar Descrição do Contrato";
        try {
            $sql = "SELECT
                        id_descricao_contrato AS id,
                        titulo,
                        descricao_completa,
                        ativo
                    FROM tb_descricao_contrato
                    WHERE ativo = 1
                    ORDER BY id_descricao_contrato DESC";
            $stmt = $pdo->query($sql);
            $descricoes = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $this->registrarLog($pdo, null, 'Consulta', 'tb_descricao_contrato');
        } catch (Throwable $e) {
            $erro = "Erro ao carregar descrições: " . $e->getMessage();
            $descricoes = [];
        }

        require __DIR__ . '/../../../public/front-end/DescricaoContrato/index.php';
    }

    /** Salvar novo registro (ativo = 1) */
    public function salvar(): void
    {
        global $pdo;

        $tituloDesc = trim($_POST['titulo'] ?? '');
        $descricaoCompleta = trim($_POST['descricao_completa'] ?? '');

        if ($tituloDesc === '') {
            header('Location: index.php?rota=descricaoContrato&erro=obrigatorios');
            exit;
        }

        try {
            $sql = "INSERT INTO tb_descricao_contrato
                        (titulo, descricao_completa, ativo)
                    VALUES
                        (:titulo, :descricao_completa, 1)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':titulo'             => $tituloDesc,
                ':descricao_completa' => ($descricaoCompleta !== '' ? $descricaoCompleta : null),
            ]);

            $idInserido = (int)$pdo->lastInsertId();
            $this->registrarLog($pdo, $idInserido, 'Inclusão', 'tb_descricao_contrato');

            header('Location: index.php?rota=descricaoContrato&sucesso=1');
            exit;
        } catch (Throwable $e) {
            error_log("Erro ao salvar: " . $e->getMessage());
            header('Location: index.php?rota=descricaoContrato&erro=cadastro');
            exit;
        }
    }

    /** Atualizar título/descrição por id */
    public function atualizar(): void
    {
        global $pdo;

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $tituloDesc = trim($_POST['titulo'] ?? '');
        $descricaoCompleta = trim($_POST['descricao_completa'] ?? '');

        if ($id <= 0 || $tituloDesc === '') {
            header('Location: index.php?rota=descricaoContrato&erro=obrigatorios');
            exit;
        }

        try {
            $sql = "UPDATE tb_descricao_contrato
                       SET titulo = :titulo,
                           descricao_completa = :descricao_completa
                     WHERE id_descricao_contrato = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':titulo', $tituloDesc);
            $stmt->bindValue(':descricao_completa', ($descricaoCompleta !== '' ? $descricaoCompleta : null));
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $this->registrarLog($pdo, $id, 'Alteração', 'tb_descricao_contrato');

            header('Location: index.php?rota=descricaoContrato&sucesso=2');
            exit;
        } catch (Throwable $e) {
            error_log("Erro ao atualizar: " . $e->getMessage());
            header('Location: index.php?rota=descricaoContrato&erro=alteracao');
            exit;
        }
    }

    /** Exclusão lógica: ativo = 0 */
    public function deletar(): void
    {
        global $pdo;

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        if ($id <= 0) {
            header('Location: index.php?rota=descricaoContrato&erro=obrigatorios');
            exit;
        }

        try {
            $sql = "UPDATE tb_descricao_contrato
                       SET ativo = 0
                     WHERE id_descricao_contrato = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $this->registrarLog($pdo, $id, 'Exclusão', 'tb_descricao_contrato');

            header('Location: index.php?rota=descricaoContrato&sucesso=3');
            exit;
        } catch (Throwable $e) {
            error_log("Erro ao excluir: " . $e->getMessage());
            header('Location: index.php?rota=descricaoContrato&erro=exclusao');
            exit;
        }
    }

    /** Pesquisa por título ou descrição (somente ativos) */
    public function pesquisar(): void
    {
        global $pdo;

        $filtro = trim($_POST['filtro_pesquisa'] ?? '');
        $titulo = "Administrar Descrição do Contrato";

        if ($filtro === '') {
            // reaproveita a listagem principal
            $this->exibirPaginaPrincipal();
            return;
        }

        try {
            $sql = "SELECT
                        id_descricao_contrato AS id,
                        titulo,
                        descricao_completa,
                        ativo
                    FROM tb_descricao_contrato
                    WHERE ativo = 1
                      AND (titulo LIKE :filtro OR descricao_completa LIKE :filtro)
                    ORDER BY titulo ASC";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':filtro', '%' . $filtro . '%', PDO::PARAM_STR);
            $stmt->execute();
            $descricoes = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $this->registrarLog($pdo, null, 'Consulta', 'tb_descricao_contrato');

            if (!$descricoes) {
                $mensagem = "Registro não encontrado.";
            }
        } catch (Throwable $e) {
            error_log("Erro na pesquisa: " . $e->getMessage());
            $mensagem = "Erro ao realizar pesquisa. Entre em contato com o administrador do sistema.";
            $descricoes = [];
        }

        require __DIR__ . '/../../../public/front-end/DescricaoContrato/index.php';
    }
}
