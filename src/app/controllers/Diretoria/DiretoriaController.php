<?php
// src/app/controllers/Diretoria/DiretoriaController.php
require_once __DIR__ . '/../../models/Diretoria.php';

class DiretoriaController
{
    /** Log padrão (mesmo do Órgão) */
    private function registrarLog(PDO $pdo, ?int $idUsuario, string $acao, string $detalhes = ''): void
    {
        $sql = "INSERT INTO logs (id_usuario, acao, detalhes, ip_origem)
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

    /** Lista inicial (todos ativos) */
    public function exibirPaginaPrincipal(): void
    {
        global $pdo;

        $sql = "SELECT id, sigla, nome_diretoria, ativo
                  FROM diretorias
                 WHERE ativo = 1
              ORDER BY id DESC";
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

        $sql = "SELECT id, sigla, nome_diretoria, ativo
                  FROM diretorias
                 WHERE ativo = 1
                   AND (sigla LIKE :termo OR nome_diretoria LIKE :termo)
              ORDER BY nome_diretoria ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':termo', "%{$termo}%");
        $stmt->execute();
        $diretorias = $stmt->fetchAll();

        $this->registrarLog($pdo, null, 'Consulta Diretoria', "Filtro: {$termo}");
        $titulo = "Administrar Diretoria (resultado da pesquisa)";
        require __DIR__ . '/../../../public/front-end/Diretoria/index.php';
    }

    /** Create */
    public function salvar(): void
    {
        global $pdo;

        $sigla = trim($_POST['sigla'] ?? '');
        $descricao = trim($_POST['nome_diretoria'] ?? '');

        if ($sigla === '' || $descricao === '') {
            echo "Sigla e Descrição são obrigatórias.";
            return;
        }

        // (opcional) checagem de duplicidade de sigla
        $chk = $pdo->prepare("SELECT COUNT(*) FROM diretorias WHERE sigla = :sigla");
        $chk->execute([':sigla' => $sigla]);
        if ($chk->fetchColumn() > 0) {
            header('Location: index.php?rota=diretoria&erro=sigla_duplicada');
            exit;
        }

        $sql = "INSERT INTO diretorias (sigla, nome_diretoria, ativo)
                VALUES (:sigla, :nome_diretoria, 1)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':sigla', $sigla);
        $stmt->bindValue(':nome_diretoria', $descricao);

        if ($stmt->execute()) {
            $this->registrarLog($pdo, null, 'Inclusão Diretoria', "Novo: {$sigla} - {$descricao}");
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
        $descricao = trim($_POST['nome_diretoria'] ?? '');

        if (!$id || $sigla === '' || $descricao === '') {
            echo "ID, Sigla e Descrição são obrigatórios.";
            return;
        }

        // (opcional) checagem de duplicidade de sigla (excluindo o próprio ID)
        $chk = $pdo->prepare("SELECT COUNT(*) FROM diretorias WHERE sigla = :sigla AND id <> :id");
        $chk->execute([':sigla' => $sigla, ':id' => $id]);
        if ($chk->fetchColumn() > 0) {
            header('Location: index.php?rota=diretoria&erro=sigla_duplicada');
            exit;
        }

        $sql = "UPDATE diretorias
                   SET sigla = :sigla, nome_diretoria = :nome_diretoria
                 WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':sigla', $sigla);
        $stmt->bindValue(':nome_diretoria', $descricao);
        $stmt->bindValue(':id', $id);

        if ($stmt->execute()) {
            $this->registrarLog($pdo, null, 'Alteração Diretoria', "ID {$id} => {$sigla} - {$descricao}");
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
        if (!$id) {
            echo "ID é obrigatório para deletar.";
            return;
        }

        try {
            $sql = "DELETE FROM diretorias WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->execute();

            $this->registrarLog($pdo, null, 'Exclusão Diretoria', "ID {$id}");
            header('Location: index.php?rota=diretoria&sucesso=3');
            exit;
        } catch (PDOException $e) {
            // 23000 => violação de FK (ex.: contratos.id_diretoria)
            if ($e->getCode() === '23000') {
                header('Location: index.php?rota=diretoria&erro=vinculo');
                exit;
            }
            throw $e;
        }
    }
}
