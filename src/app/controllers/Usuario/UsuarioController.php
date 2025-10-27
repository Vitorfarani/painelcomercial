<?php
// src/app/controllers/Usuario/UsuarioController.php

require_once __DIR__ . '/../../models/Usuario.php';

class UsuarioController
{
    /**
     * Registra log na tabela de auditoria.
     * Não derruba o fluxo se der erro.
     */
    private function registrarLog(PDO $pdo, ?int $idObjeto, string $acao, string $tabela): void
    {
        try {
            // TODO: substituir pelo usuário logado de verdade (ex: $_SESSION['usuario'])
            $usuarioLogado = 'admin';
            $ip            = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

            $sql = "INSERT INTO tb_auditoria
                        (usuario, tb_objeto, id_objeto, acao, dt_acao, hr_acao, ip_usuario)
                    VALUES
                        (:usuario, :tabela, :idObjeto, :acao, CURRENT_DATE(), CURRENT_TIME(), :ip)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':usuario'  => $usuarioLogado,
                ':tabela'   => $tabela,
                ':idObjeto' => $idObjeto ?? 0,
                ':acao'     => $acao,
                ':ip'       => $ip
            ]);
        } catch (Throwable $e) {
            error_log("Auditoria falhou: " . $e->getMessage());
        }
    }

    /**
     * LISTAGEM PRINCIPAL
     * Carrega usuários ativos e lista perfis.
     */
    public function exibirPaginaPrincipal(): void
    {
        global $pdo;

        $titulo = "Administrar Usuários";

        try {
            // Somente ativos 'S'
            $sql = "SELECT
                        Id_usuario   AS id,
                        Nome_usuario AS nome_usuario,
                        Email        AS email,
                        Senha        AS senha_hash,
                        Id_perfil    AS id_perfil,
                        Ativo        AS ativo
                    FROM tb_usuarios
                    WHERE Ativo = 'S'
                    ORDER BY Id_usuario DESC";
            $stmt = $pdo->query($sql);
            $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Perfis (para montar combos e exibir o nome do perfil na tabela)
            // Ajuste aqui se o nome real da coluna não for Nome_perfil:
            $sqlPerfis = "SELECT Id_perfil AS id, Nome_perfil AS nome
                          FROM tb_perfis
                          ORDER BY Nome_perfil ASC";
            $stmtPerfis = $pdo->query($sqlPerfis);
            $perfis = $stmtPerfis->fetchAll(PDO::FETCH_ASSOC);

            $this->registrarLog($pdo, null, 'Consulta', 'tb_usuarios');
        } catch (Throwable $e) {
            $erro = "Erro ao carregar usuários: " . $e->getMessage();
            $usuarios = [];
            $perfis = [];
        }

        require __DIR__ . '/../../../public/front-end/Usuario/index.php';
    }

    /**
     * INSERIR NOVO USUÁRIO
     * Campos obrigatórios:
     *  - nome_usuario
     *  - email
     *  - senha
     *  - id_perfil
     * Ativo sempre começa 'S'.
     */
    public function salvar(): void
    {
        global $pdo;

        $nomeUsuario = trim($_POST['nome_usuario'] ?? '');
        $email       = trim($_POST['email'] ?? '');
        $senhaPura   = trim($_POST['senha'] ?? '');
        $idPerfil    = isset($_POST['id_perfil']) ? (int)$_POST['id_perfil'] : 0;

        if ($nomeUsuario === '' || $email === '' || $senhaPura === '' || $idPerfil <= 0) {
            header('Location: index.php?rota=usuario&erro=obrigatorios');
            exit;
        }

        try {
            // Hash da senha antes de salvar
            $senhaHash = password_hash($senhaPura, PASSWORD_DEFAULT);

            $sql = "INSERT INTO tb_usuarios
                        (Nome_usuario, Email, Senha, Id_perfil, Ativo)
                    VALUES
                        (:nome, :email, :senha, :perfil, 'S')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nome'   => $nomeUsuario,
                ':email'  => $email,
                ':senha'  => $senhaHash,
                ':perfil' => $idPerfil
            ]);

            $idInserido = (int)$pdo->lastInsertId();

            $this->registrarLog($pdo, $idInserido, 'Inclusão', 'tb_usuarios');

            header('Location: index.php?rota=usuario&sucesso=1');
            exit;
        } catch (Throwable $e) {
            error_log("Erro ao salvar usuário: " . $e->getMessage());
            header('Location: index.php?rota=usuario&erro=cadastro');
            exit;
        }
    }

    /**
     * ATUALIZAR USUÁRIO
     * Pode alterar:
     *  - Nome_usuario
     *  - Email
     *  - Id_perfil
     *  - Ativo ('S' ou 'N')
     *  - Senha (se enviada)
     */
    public function atualizar(): void
    {
        global $pdo;

        $idUsuario     = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $nomeUsuario   = trim($_POST['nome_usuario'] ?? '');
        $email         = trim($_POST['email'] ?? '');
        $idPerfil      = isset($_POST['id_perfil']) ? (int)$_POST['id_perfil'] : 0;
        $ativo         = strtoupper(trim($_POST['ativo'] ?? 'S')) === 'N' ? 'N' : 'S';
        $senhaNovaPura = trim($_POST['senha'] ?? '');

        if ($idUsuario <= 0 || $nomeUsuario === '' || $email === '' || $idPerfil <= 0) {
            header('Location: index.php?rota=usuario&erro=obrigatorios');
            exit;
        }

        try {
            if ($senhaNovaPura !== '') {
                // Atualiza com nova senha
                $senhaHash = password_hash($senhaNovaPura, PASSWORD_DEFAULT);

                $sql = "UPDATE tb_usuarios
                           SET Nome_usuario = :nome,
                               Email        = :email,
                               Senha        = :senha,
                               Id_perfil    = :perfil,
                               Ativo        = :ativo
                         WHERE Id_usuario   = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nome'   => $nomeUsuario,
                    ':email'  => $email,
                    ':senha'  => $senhaHash,
                    ':perfil' => $idPerfil,
                    ':ativo'  => $ativo,
                    ':id'     => $idUsuario
                ]);

            } else {
                // Atualiza sem mexer na senha
                $sql = "UPDATE tb_usuarios
                           SET Nome_usuario = :nome,
                               Email        = :email,
                               Id_perfil    = :perfil,
                               Ativo        = :ativo
                         WHERE Id_usuario   = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nome'   => $nomeUsuario,
                    ':email'  => $email,
                    ':perfil' => $idPerfil,
                    ':ativo'  => $ativo,
                    ':id'     => $idUsuario
                ]);
            }

            $this->registrarLog($pdo, $idUsuario, 'Alteração', 'tb_usuarios');

            header('Location: index.php?rota=usuario&sucesso=2');
            exit;
        } catch (Throwable $e) {
            error_log("Erro ao atualizar usuário: " . $e->getMessage());
            header('Location: index.php?rota=usuario&erro=alteracao');
            exit;
        }
    }

    /**
     * EXCLUSÃO LÓGICA
     * Marca Ativo = 'N' no usuário.
     */
    public function deletar(): void
    {
        global $pdo;

        $idUsuario = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        if ($idUsuario <= 0) {
            header('Location: index.php?rota=usuario&erro=obrigatorios');
            exit;
        }

        try {
            $sql = "UPDATE tb_usuarios
                       SET Ativo = 'N'
                     WHERE Id_usuario = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $idUsuario, PDO::PARAM_INT);
            $stmt->execute();

            $this->registrarLog($pdo, $idUsuario, 'Exclusão', 'tb_usuarios');

            header('Location: index.php?rota=usuario&sucesso=3');
            exit;
        } catch (Throwable $e) {
            error_log("Erro ao excluir usuário: " . $e->getMessage());
            header('Location: index.php?rota=usuario&erro=exclusao');
            exit;
        }
    }

    /**
     * PESQUISA
     * Filtros:
     *  - nomePesq      (Nome_usuario LIKE)
     *  - emailPesq     (Email LIKE)
     *  - perfilPesq    (Id_perfil =)
     *  - statusPesq    (Ativo = 'S'/'N')
     */
    public function pesquisar(): void
    {
        global $pdo;

        $titulo = "Administrar Usuários";

        $nomePesq   = trim($_POST['nomePesq']   ?? '');
        $emailPesq  = trim($_POST['emailPesq']  ?? '');
        $perfilPesq = isset($_POST['perfilPesq']) ? (int)$_POST['perfilPesq'] : 0;
        $statusPesq = strtoupper(trim($_POST['statusPesq'] ?? ''));

        try {
            $where  = [];
            $params = [];

            if ($nomePesq !== '') {
                $where[] = "Nome_usuario LIKE :nome";
                $params[':nome'] = '%' . $nomePesq . '%';
            }

            if ($emailPesq !== '') {
                $where[] = "Email LIKE :email";
                $params[':email'] = '%' . $emailPesq . '%';
            }

            if ($perfilPesq > 0) {
                $where[] = "Id_perfil = :perfil";
                $params[':perfil'] = $perfilPesq;
            }

            if ($statusPesq === 'S' || $statusPesq === 'N') {
                $where[] = "Ativo = :ativo";
                $params[':ativo'] = $statusPesq;
            }

            $sql = "SELECT
                        Id_usuario   AS id,
                        Nome_usuario AS nome_usuario,
                        Email        AS email,
                        Senha        AS senha_hash,
                        Id_perfil    AS id_perfil,
                        Ativo        AS ativo
                    FROM tb_usuarios";

            if (!empty($where)) {
                $sql .= " WHERE " . implode(" AND ", $where);
            }

            $sql .= " ORDER BY Nome_usuario ASC";

            $stmt = $pdo->prepare($sql);
            foreach ($params as $chave => $valor) {
                $stmt->bindValue($chave, $valor);
            }
            $stmt->execute();
            $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Perfis novamente, pra preencher combos e exibir na tabela
            $sqlPerfis = "SELECT Id_perfil AS id, Nome_perfil AS nome
                          FROM tb_perfis
                          ORDER BY Nome_perfil ASC";
            $stmtPerfis = $pdo->query($sqlPerfis);
            $perfis = $stmtPerfis->fetchAll(PDO::FETCH_ASSOC);

            $this->registrarLog($pdo, null, 'Consulta', 'tb_usuarios');

            if (!$usuarios) {
                $mensagem = "Registro não encontrado.";
            }
        } catch (Throwable $e) {
            error_log("Erro na pesquisa de usuário: " . $e->getMessage());
            $mensagem = "Erro ao realizar pesquisa. Entre em contato com o administrador do sistema.";
            $usuarios = [];
            $perfis = [];
        }

        require __DIR__ . '/../../../public/front-end/Usuario/index.php';
    }

    /**
     * IMPRESSÃO / EXPORTAÇÃO
     * A especificação diz que gerar/emitir relatório tem que ser auditado.
     * Esse método pode ser chamado via fetch() no front.
     */
    public function imprimir(): void
    {
        global $pdo;

        try {
            $this->registrarLog($pdo, null, 'Impressão', 'tb_usuarios');

            // resposta vazia (204) pra não quebrar JS
            if (!headers_sent()) {
                http_response_code(204);
            }
        } catch (Throwable $e) {
            error_log("Auditoria de impressão (usuarios) falhou: " . $e->getMessage());
            if (!headers_sent()) {
                http_response_code(204);
            }
        }

        exit;
    }
}
