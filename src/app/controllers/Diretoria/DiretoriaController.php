<?php
// src/app/controllers/Diretoria/DiretoriaController.php
declare(strict_types=1);

require_once __DIR__ . '/../../models/Diretoria.php';
require_once __DIR__ . '/../../services/DiretoriaService.php';
require_once __DIR__ . '/../../repositories/DiretoriaRepository.php';
require_once __DIR__ . '/../../utils/AuditLogger.php';
require_once __DIR__ . '/../../validators/DiretoriaValidator.php';

class DiretoriaController
{
    private DiretoriaService $service;

    public function __construct()
    {
        // Usa o $pdo global fornecido por config/database.php
        global $pdo;
        $repo       = new DiretoriaRepository($pdo);
        $audit      = new AuditLogger($pdo);
        $validator  = new DiretoriaValidator();
        $this->service = new DiretoriaService($repo, $audit, $validator);
    }

    public function exibirPaginaPrincipal(): void
    {
        $diretorias = $this->service->listarAtivos();
        $titulo = "Administrar Diretoria";
        require __DIR__ . '/../../../public/front-end/Diretoria/index.php';
    }

    public function pesquisar(): void
    {
        $termo      = trim($_POST['diretoriaPesq'] ?? '');
        $diretorias = $this->service->pesquisar($termo);
        $titulo     = "Administrar Diretoria (resultado da pesquisa)";
        require __DIR__ . '/../../../public/front-end/Diretoria/index.php';
    }

    public function salvar(): void
    {
        try {
            $sigla      = $_POST['sigla'] ?? '';
            // compat: aceita 'descricao' (padrão novo) ou 'nome_diretoria' (legado)
            $descricao  = $_POST['descricao'] ?? ($_POST['nome_diretoria'] ?? '');

            $this->service->criar($sigla, $descricao);
            header('Location: index.php?rota=diretoria&sucesso=1');
        } catch (InvalidArgumentException $e) {
            http_response_code(400);
            echo $e->getMessage();
        } catch (Throwable $e) {
            http_response_code(500);
            echo "Erro ao salvar diretoria.";
        }
        exit;
    }

    public function atualizar(): void
    {
        try {
            $id         = (int)($_POST['id'] ?? 0);
            $sigla      = $_POST['sigla'] ?? '';
            $descricao  = $_POST['descricao'] ?? ($_POST['nome_diretoria'] ?? '');

            $this->service->atualizar($id, $sigla, $descricao);
            header('Location: index.php?rota=diretoria&sucesso=2');
        } catch (InvalidArgumentException $e) {
            http_response_code(400);
            echo $e->getMessage();
        } catch (Throwable $e) {
            http_response_code(500);
            echo "Erro ao atualizar diretoria.";
        }
        exit;
    }

    public function deletar(): void
    {
        try {
            $this->service->excluir((int)($_POST['id'] ?? 0));
            header('Location: index.php?rota=diretoria&sucesso=3');
        } catch (InvalidArgumentException $e) {
            http_response_code(400);
            echo $e->getMessage();
        } catch (Throwable $e) {
            http_response_code(500);
            echo "Erro ao excluir diretoria.";
        }
        exit;
    }
}
