<?php
// src/app/services/MotivoCancelamentoService.php
declare(strict_types=1);

class MotivoCancelamentoService
{
    public function __construct(
        private MotivoCancelamentoRepository $repo,
        private AuditLogger $audit,
        private MotivoCancelamentoValidator $validator
    ) {}

    /**
     * Lista todos os motivos de cancelamento ativos.
     */
    public function listarAtivos(): array
    {
        return $this->repo->findAllAtivos();
    }

    /**
     * Pesquisa motivos de cancelamento ativos pelo termo informado.
     */
    public function pesquisar(string $termo): array
    {
        // Registra consulta (auditoria obrigatória)
        $this->audit->log('Consulta', 'TB_motivo_cancelamento', 0, $termo);

        if ($termo === '') {
            return $this->repo->findAllAtivos();
        }
        return $this->repo->searchAtivos($termo);
    }

    /**
     * Cria um novo motivo de cancelamento.
     */
    public function criar(string $motivo): int
    {
        $this->validator->validateMotivo($motivo);

        // Cria objeto de domínio com ativo = 'S' (padrão)
        $motivoObj = new MotivoCancelamento(null, $motivo, 'S');
        $id = $this->repo->insert($motivoObj);

        // Log de inclusão
        $this->audit->log('Inclusão', 'TB_motivo_cancelamento', $id, $motivo);
        return $id;
    }

    /**
     * Atualiza um motivo existente.
     */
    public function atualizar(int $id, string $motivo): void
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('ID inválido.');
        }

        $this->validator->validateMotivo($motivo);

        $this->repo->update($id, $motivo);
        $this->audit->log('Alteração', 'TB_motivo_cancelamento', $id, $motivo);
    }

    /**
     * Exclusão lógica (ativo = 'N').
     */
    public function excluir(int $id): void
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('ID inválido.');
        }

        $this->repo->softDelete($id);
        $this->audit->log('Exclusão', 'TB_motivo_cancelamento', $id, "ID {$id}");
    }
}
