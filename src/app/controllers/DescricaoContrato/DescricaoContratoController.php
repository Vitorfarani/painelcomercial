<?php

require_once __DIR__ . '/../../models/DescricaoContrato.php';

class DescricaoContratoController
{
    /**
     * Exibe a página principal com a lista de descrições de contrato.
     */
    public function exibirPaginaPrincipal()
    {
        global $pdo;

        $titulo = "Administrar Descrição do Contrato";

        try {
            $sql = "SELECT 
                        id,
                        titulo,
                        descricao_completa,
                        ativo
                    FROM tb_descricao_contrato
                    WHERE ativo = 1
                    ORDER BY id DESC";

            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $descricoes = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // --- Log e auditoria ---
            $this->registrarLog($pdo, null, 'Consulta', 'tb_descricao_contrato');

        } catch (Exception $e) {
            $erro = "Erro ao carregar descrições: " . $e->getMessage();
            $descricoes = [];
        }

        require __DIR__ . '/../../../public/front-end/DescricaoContrato/index.php';
    }

    /**
     * Registra log na tabela de auditoria (padrão do projeto).
     */
    private function registrarLog(PDO $pdo, ?int $idObjeto, string $acao, string $tabela)
    {
        try {
            $usuario = 'admin'; // TODO: substituir por usuário logado
            $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

            $sql = "INSERT INTO tb_auditoria (usuario, tb_objeto, id_objeto, acao, dt_acao, hr_acao, ip_usuario)
                    VALUES (:usuario, :tabela, :idObjeto, :acao, CURRENT_DATE(), CURRENT_TIME(), :ip)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':usuario' => $usuario,
                ':tabela' => $tabela,
                ':idObjeto' => $idObjeto ?? 0,
                ':acao' => $acao,
                ':ip' => $ip
            ]);
        } catch (Exception $e) {
            error_log("Erro ao registrar log: " . $e->getMessage());
        }
    }
    /**
     * Salva uma nova descrição de contrato.
     */
    public function salvar()
    {
        global $pdo;

        $titulo = trim($_POST['titulo'] ?? '');
        $descricaoCompleta = trim($_POST['descricao_completa'] ?? '');

        if (empty($titulo)) {
            die("O campo 'Título' é obrigatório.");
        }

        try {
            $sql = "INSERT INTO tb_descricao_contrato (titulo, descricao_completa, ativo)
                    VALUES (:titulo, :descricao_completa, 1)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':titulo' => $titulo,
                ':descricao_completa' => $descricaoCompleta ?: null
            ]);

            $idInserido = $pdo->lastInsertId();

            // --- Log e Auditoria ---
            $this->registrarLog($pdo, $idInserido, 'Inclusão', 'tb_descricao_contrato');

            header('Location: index.php?rota=descricaoContrato&sucesso=1');
            exit;

        } catch (Exception $e) {
            error_log("Erro ao salvar Descrição de Contrato: " . $e->getMessage());
            die("Erro no cadastro dos dados. Entre em contato com o administrador do sistema.");
        }
    }
    /**
     * Atualiza uma descrição de contrato existente.
     */
    public function atualizar()
    {
        global $pdo;

        $id = $_POST['id'] ?? null;
        $titulo = trim($_POST['titulo'] ?? '');
        $descricaoCompleta = trim($_POST['descricao_completa'] ?? '');

        if (empty($id) || empty($titulo)) {
            die("Campos obrigatórios não preenchidos. Preencha o campo 'Título' e tente novamente.");
        }

        try {
            $sql = "UPDATE tb_descricao_contrato 
                       SET titulo = :titulo,
                           descricao_completa = :descricao_completa,
                           atualizado_em = CURRENT_TIMESTAMP
                     WHERE id = :id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':titulo' => $titulo,
                ':descricao_completa' => $descricaoCompleta ?: null,
                ':id' => $id
            ]);

            // --- Log e Auditoria ---
            $this->registrarLog($pdo, $id, 'Alteração', 'tb_descricao_contrato');

            header('Location: index.php?rota=descricaoContrato&sucesso=2');
            exit;

        } catch (Exception $e) {
            error_log("Erro ao atualizar Descrição de Contrato: " . $e->getMessage());
            die("Erro na edição dos dados. Entre em contato com o administrador do sistema.");
        }
    }
    /**
     * Inativa (exclusão lógica) uma descrição de contrato.
     */
    public function deletar()
    {
        global $pdo;

        $id = $_POST['id'] ?? null;

        if (empty($id)) {
            die("ID é obrigatório para exclusão.");
        }

        try {
            // Exclusão lógica — mantém o registro, apenas marca como inativo
            $sql = "UPDATE tb_descricao_contrato 
                       SET ativo = 0,
                           atualizado_em = CURRENT_TIMESTAMP
                     WHERE id = :id";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            // --- Log e Auditoria ---
            $this->registrarLog($pdo, $id, 'Exclusão', 'tb_descricao_contrato');

            header('Location: index.php?rota=descricaoContrato&sucesso=3');
            exit;

        } catch (Exception $e) {
            error_log("Erro ao excluir Descrição de Contrato: " . $e->getMessage());
            die("Erro na exclusão dos dados. Entre em contato com o administrador do sistema.");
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

        try {
            if (empty($filtro)) {
                // Se não houver filtro, apenas recarrega a tela principal
                $this->exibirPaginaPrincipal();
                return;
            }

            $sql = "SELECT 
                        id,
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

            // --- Log e Auditoria ---
            $this->registrarLog($pdo, null, 'Consulta', 'tb_descricao_contrato');

            if (empty($descricoes)) {
                $mensagem = "Registro não encontrado.";
            }

        } catch (Exception $e) {
            error_log("Erro na pesquisa de Descrição de Contrato: " . $e->getMessage());
            $mensagem = "Erro ao realizar pesquisa. Entre em contato com o administrador do sistema.";
            $descricoes = [];
        }

        require __DIR__ . '/../../../public/front-end/DescricaoContrato/index.php';
    }
}
