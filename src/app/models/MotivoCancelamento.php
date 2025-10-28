<?php
// src/app/models/MotivoCancelamento.php
declare(strict_types=1);

class MotivoCancelamento
{
    /** PK autoincrement (Id_motivo_cancelamento) */
    private ?int $id_motivo_cancelamento;

    /** VARCHAR(255) NOT NULL */
    private string $motivo_cancelamento;

    /** CHAR(1) NOT NULL DEFAULT 'S'  -> 'S' = ativo, 'N' = inativo */
    private string $ativo;

    public function __construct(
        ?int $id_motivo_cancelamento = null,
        string $motivo_cancelamento = '',
        string $ativo = 'S' // padrão: ativo
    ) {
        $this->id_motivo_cancelamento = $id_motivo_cancelamento;
        $this->setMotivo($motivo_cancelamento);
        $this->setAtivoChar($ativo);
    }

    // ======== GETTERS / SETTERS ========

    /** Retorna o ID (PK) */
    public function getIdMotivo(): ?int
    {
        return $this->id_motivo_cancelamento;
    }

    /** Define o ID */
    public function setIdMotivo(?int $id): void
    {
        $this->id_motivo_cancelamento = $id;
    }

    /** Retorna o texto do motivo de cancelamento */
    public function getMotivo(): string
    {
        return $this->motivo_cancelamento;
    }

    /** Define e valida o motivo */
    public function setMotivo(string $motivo): void
    {
        $motivo = trim($motivo);
        if ($motivo === '') {
            throw new InvalidArgumentException('O motivo é obrigatório.');
        }
        if (mb_strlen($motivo) > 255) {
            throw new InvalidArgumentException('O motivo deve ter no máximo 255 caracteres.');
        }
        $this->motivo_cancelamento = $motivo;
    }

    /** Retorna 'S' ou 'N' conforme armazenado no banco */
    public function getAtivoChar(): string
    {
        return $this->ativo;
    }

    /** Define 'S' ou 'N' */
    public function setAtivoChar(string $ativo): void
    {
        $ativo = strtoupper(trim($ativo));
        if (!in_array($ativo, ['S', 'N'], true)) {
            throw new InvalidArgumentException("Ativo deve ser 'S' ou 'N'.");
        }
        $this->ativo = $ativo;
    }

    /** Conveniências booleanas */
    public function isAtivo(): bool
    {
        return $this->ativo === 'S';
    }

    public function setAtivoBool(bool $flag): void
    {
        $this->ativo = $flag ? 'S' : 'N';
    }

    public function ativar(): void
    {
        $this->ativo = 'S';
    }

    public function inativar(): void
    {
        $this->ativo = 'N';
    }
}
