<?php
// src/app/controllers/MotivoCancelamento/MotivoCancelamentoController.php
declare(strict_types=1);

require_once __DIR__ . '/../../models/MotivoCancelamento.php';
require_once __DIR__ . '/../../repositories/MotivoCancelamentoRepository.php';
require_once __DIR__ . '/../../services/MotivoCancelamentoService.php';
require_once __DIR__ . '/../../validators/MotivoCancelamentoValidator.php';
require_once __DIR__ . '/../../utils/AuditLogger.php';

class MotivoCancelamentoController
{
    private MotivoCancelamentoService $service;

    public function __construct()
    {
        global $pdo;
        $repo       = new MotivoCancelamentoRepository($pdo);
        $audit      = new AuditLogger($pdo);
        $validator  = new MotivoCancelamentoValidator();

        $this->service = new MotivoCancelamentoService($repo, $audit, $validator);
    }

    /** Página principal */
    public function exibirPaginaPrincipal(): void
    {
        $motivos = $this->service->listarAtivos();
        $titulo  = "Administrar Motivo de Cancelamento";
        require __DIR__ . '/../../../public/front-end/MotivoCancelamento/index.php';
    }

    /** Pesquisa */
    public function pesquisar(): void
    {
        $termo   = trim($_POST['motivoPesq'] ?? '');
        $motivos = $this->service->pesquisar($termo);
        $titulo  = "Administrar Motivo de Cancelamento (resultado da pesquisa)";
        require __DIR__ . '/../../../public/front-end/MotivoCancelamento/index.php';
    }

    /** Salvar (inserção) */
    public function salvar(): void
    {
        try {
            $this->service->criar($_POST['motivo'] ?? '');
            header('Location: index.php?rota=motivoCancelamento&sucesso=1');
        } catch (InvalidArgumentException $e) {
            http_response_code(400);
            echo $e->getMessage();
        } catch (Throwable $e) {
            http_response_code(500);
            echo "Erro ao salvar motivo de cancelamento.";
        }
        exit;
    }

    /** Atualizar (edição) */
    public function atualizar(): void
    {
        try {
            $this->service->atualizar((int)($_POST['id'] ?? 0), $_POST['motivo'] ?? '');
            header('Location: index.php?rota=motivoCancelamento&sucesso=2');
        } catch (InvalidArgumentException $e) {
            http_response_code(400);
            echo $e->getMessage();
        } catch (Throwable $e) {
            http_response_code(500);
            echo "Erro ao atualizar motivo de cancelamento.";
        }
        exit;
    }

    /** Exclusão lógica */
    public function deletar(): void
    {
        try {
            $this->service->excluir((int)($_POST['id'] ?? 0));
            header('Location: index.php?rota=motivoCancelamento&sucesso=3');
        } catch (InvalidArgumentException $e) {
            http_response_code(400);
            echo $e->getMessage();
        } catch (Throwable $e) {
            http_response_code(500);
            echo "Erro ao excluir motivo de cancelamento.";
        }
        exit;
    }
}
