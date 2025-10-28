<?php
// src/app/services/OrgaoService.php
declare(strict_types=1);

require_once __DIR__ . '/../models/Orgao.php';

class OrgaoService
{
    public function __construct(
        private OrgaoRepository $repo,
        private AuditLogger $audit,
        private OrgaoValidator $validator
    ) {}

    public function listarAtivos(): array
    {
        return $this->repo->findAllAtivos();
    }

    public function pesquisar(string $termo): array
    {
        // Registra consulta (doc exige auditar consultas)
        $this->audit->log('Consulta', 'TB_orgao', 0, $termo);
        if ($termo === '') {
            return $this->repo->findAllAtivos();
        }
        return $this->repo->searchAtivos($termo);
    }

    public function criar(string $sigla, string $descricao): int
    {
        $this->validator->validateSigla($sigla);
        $this->validator->validateDescricao($descricao);

        $orgao = new Orgao(null, $sigla, $descricao, 'S'); // default 'S' na doc
        $id = $this->repo->insert($orgao);

        $this->audit->log('Inclusão', 'TB_orgao', $id, "{$sigla} - {$descricao}");
        return $id;
    }

    public function atualizar(int $id, string $sigla, string $descricao): void
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('ID inválido.');
        }
        $this->validator->validateSigla($sigla);
        $this->validator->validateDescricao($descricao);

        $this->repo->update($id, $sigla, $descricao);
        $this->audit->log('Alteração', 'TB_orgao', $id, "{$sigla} - {$descricao}");
    }

    // Exclusão lógica usando ativo='N'
    public function excluir(int $id): void
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('ID inválido.');
        }
        $this->repo->softDelete($id);
        $this->audit->log('Exclusão', 'TB_orgao', $id, "ID {$id}");
    }
}
