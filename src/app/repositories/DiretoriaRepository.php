<?php
// src/app/repositories/DiretoriaRepository.php
declare(strict_types=1);

class DiretoriaRepository
{
    public function __construct(private PDO $pdo) {}

    public function findAllAtivos(): array
    {
        $sql = "SELECT id_diretoria, sigla, descricao, ativo
                  FROM tb_diretoria
                 WHERE ativo = 'S'
              ORDER BY id_diretoria DESC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

 public function searchAtivos(string $termo): array
{
    $sql = "SELECT id_diretoria, sigla, descricao, ativo
              FROM tb_diretoria
             WHERE ativo = 'S'
               AND (sigla LIKE :q1 OR descricao LIKE :q2)
          ORDER BY descricao ASC";
    $stmt = $this->pdo->prepare($sql);
    $q = "%{$termo}%";
    $stmt->bindValue(':q1', $q, PDO::PARAM_STR);
    $stmt->bindValue(':q2', $q, PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


    public function insert(Diretoria $diretoria): int
    {
        $sql = "INSERT INTO tb_diretoria (sigla, descricao, ativo)
                VALUES (:sigla, :descricao, :ativo)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':sigla'     => $diretoria->getSigla(),
            ':descricao' => $diretoria->getDescricao(),
            ':ativo'     => $diretoria->getAtivoChar(), // 'S' ou 'N'
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, string $sigla, string $descricao): void
    {
        $sql = "UPDATE tb_diretoria
                   SET sigla = :sigla,
                       descricao = :descricao
                 WHERE id_diretoria = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':sigla'     => $sigla,
            ':descricao' => $descricao,
            ':id'        => $id,
        ]);
    }

    public function softDelete(int $id): void
    {
        $sql = "UPDATE tb_diretoria SET ativo = 'N' WHERE id_diretoria = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
    }
}
