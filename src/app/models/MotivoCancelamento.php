<?php
// src/app/models/MotivoCancelamento.php

declare(strict_types=1);

class MotivoCancelamento
{
    /** PK: tb_motivo_cancelamento.id_motivo_cancelamento (INT AUTO_INCREMENT) */
    private ?int $id_motivo_cancelamento;

    /** VARCHAR(255) NOT NULL */
    private string $motivo_cancelamento;

    /** CHAR(1) DEFAULT 'S' */
    private string $ativo;

    public function __construct(
        ?int $id_motivo_cancelamento = null,
        string $motivo_cancelamento = '',
        string $ativo = 'S'
    ) {
        $this->id_motivo_cancelamento = $id_motivo_cancelamento;
        $this->motivo_cancelamento = $motivo_cancelamento;
        $this->ativo = $ativo;
    }

    // Getters e Setters

    public function getIdMotivoCancelamento(): ?int
    {
        return $this->id_motivo_cancelamento;
    }

    public function setIdMotivoCancelamento(?int $id): void
    {
        $this->id_motivo_cancelamento = $id;
    }

    public function getMotivoCancelamento(): string
    {
        return $this->motivo_cancelamento;
    }

    public function setMotivoCancelamento(string $motivo_cancelamento): void
    {
        $this->motivo_cancelamento = $motivo_cancelamento;
    }

    public function getAtivo(): string
    {
        return $this->ativo;
    }

    public function setAtivo(string $ativo): void
    {
        $this->ativo = $ativo;
    }

    /**
     * Helper para facilitar a leitura booleana
     */
    public function isAtivo(): bool
    {
        return strtoupper($this->ativo) === 'S';
    }
}
