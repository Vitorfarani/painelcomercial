<?php
// src/app/repositories/MotivoCancelamentoRepository.php
declare(strict_types=1);

class MotivoCancelamentoRepository
{
    public function __construct(private PDO $pdo) {}

    /**
     * Retorna todos os motivos de cancelamento ativos.
     */
    public function findAllAtivos(): array
    {
        $sql = "SELECT 
                    Id_motivo_cancelamento AS id,
                    motivo_cancelamento    AS motivo,
                    Ativo
                FROM tb_motivo_cancelamento
                WHERE Ativo = 'S'
                ORDER BY Id_motivo_cancelamento DESC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Pesquisa motivos de cancelamento ativos pelo termo informado.
     */
    public function searchAtivos(string $termo): array
    {
        $sql = "SELECT 
                    Id_motivo_cancelamento AS id,
                    motivo_cancelamento    AS motivo,
                    Ativo
                FROM tb_motivo_cancelamento
                WHERE Ativo = 'S'
                  AND motivo_cancelamento LIKE :q
                ORDER BY motivo_cancelamento ASC";
        $stmt = $this->pdo->prepare($sql);
        $q = "%{$termo}%";
        $stmt->bindValue(':q', $q);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Insere um novo motivo de cancelamento.
     */
    public function insert(MotivoCancelamento $motivo): int
    {
        $sql = "INSERT INTO tb_motivo_cancelamento (motivo_cancelamento, Ativo)
                VALUES (:motivo, :ativo)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':motivo' => $motivo->getMotivo(),
            ':ativo'  => $motivo->getAtivoChar(), // 'S' ou 'N'
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    /**
     * Atualiza um motivo de cancelamento existente.
     */
    public function update(int $id, string $motivo): void
    {
        $sql = "UPDATE tb_motivo_cancelamento
                   SET motivo_cancelamento = :motivo
                 WHERE Id_motivo_cancelamento = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':motivo' => $motivo,
            ':id' => $id,
        ]);
    }

    /**
     * Realiza exclusão lógica (ativo = 'N').
     */
    public function softDelete(int $id): void
    {
        $sql = "UPDATE tb_motivo_cancelamento 
                   SET Ativo = 'N' 
                 WHERE Id_motivo_cancelamento = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
    }
}
