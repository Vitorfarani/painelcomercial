<?php
// src/app/controllers/Orgao/OrgaoController.php
declare(strict_types=1);

require_once __DIR__ . '/../../models/Orgao.php';
require_once __DIR__ . '/../../services/OrgaoService.php';
require_once __DIR__ . '/../../repositories/OrgaoRepository.php';
require_once __DIR__ . '/../../utils/AuditLogger.php';
require_once __DIR__ . '/../../validators/OrgaoValidator.php';

class OrgaoController
{
    private OrgaoService $service;

    public function __construct()
    {
        // Usa o $pdo global fornecido por config/database.php
        global $pdo;
        $repo       = new OrgaoRepository($pdo);
        $audit      = new AuditLogger($pdo);
        $validator  = new OrgaoValidator();
        $this->service = new OrgaoService($repo, $audit, $validator);
    }

    public function exibirPaginaPrincipal(): void
    {
        $orgaos = $this->service->listarAtivos();
        $titulo = "Administrar Órgão";
        require __DIR__ . '/../../../public/front-end/Orgao/index.php';
    }

    public function pesquisar(): void
    {
        $termo  = trim($_POST['orgaoPesq'] ?? '');
        $orgaos = $this->service->pesquisar($termo);
        $titulo = "Administrar Órgão (resultado da pesquisa)";
        require __DIR__ . '/../../../public/front-end/Orgao/index.php';
    }

    public function salvar(): void
    {
        try {
            $this->service->criar($_POST['sigla'] ?? '', $_POST['descricao'] ?? '');
            header('Location: index.php?rota=orgao&sucesso=1');
        } catch (InvalidArgumentException $e) {
            http_response_code(400);
            echo $e->getMessage();
        } catch (Throwable $e) {
            http_response_code(500);
            echo "Erro ao salvar órgão.";
        }
        exit;
    }

    public function atualizar(): void
    {
        try {
            $this->service->atualizar((int)($_POST['id'] ?? 0), $_POST['sigla'] ?? '', $_POST['descricao'] ?? '');
            header('Location: index.php?rota=orgao&sucesso=2');
        } catch (InvalidArgumentException $e) {
            http_response_code(400);
            echo $e->getMessage();
        } catch (Throwable $e) {
            http_response_code(500);
            echo "Erro ao atualizar órgão.";
        }
        exit;
    }

    public function deletar(): void
    {
        try {
            $this->service->excluir((int)($_POST['id'] ?? 0));
            header('Location: index.php?rota=orgao&sucesso=3');
        } catch (InvalidArgumentException $e) {
            http_response_code(400);
            echo $e->getMessage();
        } catch (Throwable $e) {
            http_response_code(500);
            echo "Erro ao excluir órgão.";
        }
        exit;
    }
}
