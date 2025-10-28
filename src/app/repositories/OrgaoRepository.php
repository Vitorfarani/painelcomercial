<?php
// src/app/repositories/OrgaoRepository.php
declare(strict_types=1);

class OrgaoRepository
{
    public function __construct(private PDO $pdo) {}

    public function findAllAtivos(): array
    {
        $sql = "SELECT id_orgao, sigla, descricao, ativo
                  FROM tb_orgao
                 WHERE ativo = 'S'
              ORDER BY id_orgao DESC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function searchAtivos(string $termo): array
    {
        $sql = "SELECT id_orgao, sigla, descricao, ativo
                  FROM tb_orgao
                 WHERE ativo = 'S'
                   AND (sigla LIKE :q OR descricao LIKE :q)
              ORDER BY descricao ASC";
        $stmt = $this->pdo->prepare($sql);
        $q = "%{$termo}%";
        $stmt->bindValue(':q', $q);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert(Orgao $orgao): int
    {
        $sql = "INSERT INTO tb_orgao (sigla, descricao, ativo)
                VALUES (:sigla, :descricao, :ativo)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':sigla' => $orgao->getSigla(),
            ':descricao' => $orgao->getDescricao(),
            ':ativo' => $orgao->getAtivoChar(), // 'S' ou 'N'
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, string $sigla, string $descricao): void
    {
        $sql = "UPDATE tb_orgao
                   SET sigla = :sigla,
                       descricao = :descricao
                 WHERE id_orgao = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':sigla' => $sigla,
            ':descricao' => $descricao,
            ':id' => $id,
        ]);
    }

    public function softDelete(int $id): void
    {
        $sql = "UPDATE tb_orgao SET ativo = 'N' WHERE id_orgao = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
    }
}
