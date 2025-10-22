<?php

// de dentro de src/app/controllers/EtapaNegocio → sobe 2 e entra em models
require_once __DIR__ . '/../../models/EtapaNegocio.php';

class EtapaNegocioController
{
    /** Registra ação no log */
    private function registrarLog(PDO $pdo, ?int $idUsuario, string $acao, string $detalhes = ''): void
    {
        $sql = "INSERT INTO tb_logs (id_usuario, acao, detalhes, ip_origem) 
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

        $sql = "SELECT id, nome_etapa, ordem, ativo 
                  FROM tb_etapa_negocio 
                 WHERE ativo = 1 
              ORDER BY id DESC";
        $stmt = $pdo->query($sql);
        $etapas = $stmt->fetchAll();

        $titulo = "Administrar Etapa do Negócio";

         // sobe 3 níveis (EtapaNegocio → controllers → app → src) e entra em public/front-end/EtapaNegocio
        require __DIR__ . '/../../../public/front-end/EtapaNegocio/index.php';
    }

    public function pesquisar(): void
    {
        global $pdo;

        $termo = $_POST['nomePesq'] ?? null;
        if (!$termo) {
            echo "O filtro é obrigatório para poder efetuar a pesquisa.";
            return;
        }

        $sql = "SELECT id, nome_etapa, ordem, ativo
                  FROM tb_etapa_negocio
                 WHERE ativo = 1 AND nome_etapa LIKE :termo
              ORDER BY nome_etapa ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':termo', '%' . $termo . '%');
        $stmt->execute();
        $etapas = $stmt->fetchAll();

        $this->registrarLog($pdo, null, 'Consulta EtapaNegocio', "Filtro: {$termo}");
        $titulo = "Administrar Etapa do Negócio";

        require __DIR__ . '/../../../public/front-end/EtapaNegocio/index.php';
    }

       public function salvar(): void
    {
        global $pdo;

        $nome = trim($_POST['nome_etapa'] ?? '');
        $ordem = $_POST['ordem'] ?? null;

        if ($nome === '') {
            echo "O campo 'Etapa do Negócio' é obrigatório.";
            return;
        }

        $sql = "INSERT INTO tb_etapa_negocio (nome_etapa, ordem, ativo) 
                VALUES (:nome, :ordem, 1)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':ordem', $ordem !== '' ? $ordem : null, $ordem !== '' ? PDO::PARAM_INT : PDO::PARAM_NULL);

        if ($stmt->execute()) {
            $this->registrarLog($pdo, null, 'Inclusão EtapaNegocio', "Novo: {$nome}");
            header('Location: index.php?rota=etapaNegocio&sucesso=1');
            exit;
        }

        echo "Erro ao salvar etapa do negócio.";
    }

      public function atualizar(): void
    {
        global $pdo;

        $id    = $_POST['id'] ?? null;
        $nome  = trim($_POST['nome_etapa'] ?? '');
        $ordem = $_POST['ordem'] ?? null;

        if (!$id || $nome === '') {
            echo "ID e 'Etapa do Negócio' são obrigatórios.";
            return;
        }

        $sql = "UPDATE tb_etapa_negocio 
                   SET nome_etapa = :nome, ordem = :ordem 
                 WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':ordem', $ordem !== '' ? $ordem : null, $ordem !== '' ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $this->registrarLog($pdo, null, 'Alteração EtapaNegocio', "ID {$id} => {$nome}");
            header('Location: index.php?rota=etapaNegocio&sucesso=2');
            exit;
        }

        echo "Erro ao atualizar a etapa.";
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
            // Exclusão lógica (padronizada no projeto)
            $sql = "UPDATE tb_etapa_negocio 
                       SET ativo = 0 
                     WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $this->registrarLog($pdo, null, 'Exclusão EtapaNegocio', "ID {$id} desativado");
            header('Location: index.php?rota=etapaNegocio&sucesso=3');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                header('Location: index.php?rota=etapaNegocio&erro=vinculo');
                exit;
            }
            throw $e;
        }
    }
}