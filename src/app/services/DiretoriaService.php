<?php
// src/app/services/DiretoriaService.php
declare(strict_types=1);

require_once __DIR__ . '/../models/Diretoria.php';

class DiretoriaService
{
    public function __construct(
        private DiretoriaRepository $repo,
        private AuditLogger $audit,
        private DiretoriaValidator $validator
    ) {}

    public function listarAtivos(): array
    {
        return $this->repo->findAllAtivos();
    }

    public function pesquisar(string $termo): array
    {
        // Audita consultas conforme padrão do projeto
        $this->audit->log('Consulta', 'TB_diretoria', 0, $termo);
        if ($termo === '') {
            return $this->repo->findAllAtivos();
        }
        return $this->repo->searchAtivos($termo);
    }

    public function criar(string $sigla, string $descricao): int
    {
        $this->validator->validateSigla($sigla);
        $this->validator->validateDescricao($descricao);

        // Default 'S' (ativo) conforme convenção
        $diretoria = new Diretoria(null, $sigla, $descricao, 'S');
        $id = $this->repo->insert($diretoria);

        $this->audit->log('Inclusão', 'TB_diretoria', $id, "{$sigla} - {$descricao}");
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
        $this->audit->log('Alteração', 'TB_diretoria', $id, "{$sigla} - {$descricao}");
    }

    // Exclusão lógica (ativo = 'N')
    public function excluir(int $id): void
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('ID inválido.');
        }

        $this->repo->softDelete($id);
        $this->audit->log('Exclusão', 'TB_diretoria', $id, "ID {$id}");
    }
}
