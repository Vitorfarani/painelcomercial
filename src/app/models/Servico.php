<?php
// src/app/models/Servico.php

declare(strict_types=1);

class Servico
{
    /** PK: tb_servico.id_servico (INT AUTO_INCREMENT) */
    private ?int $id_servico;

    /** VARCHAR(255) NOT NULL */
    private string $servico;

    /** CHAR(1) DEFAULT 'S' */
    private string $ativo; // 'S' ou 'N'

    public function __construct(
        ?int $id_servico = null,
        string $servico = '',
        string $ativo = 'S'
    ) {
        $this->id_servico = $id_servico;
        $this->servico = $servico;
        $this->ativo = $ativo;
    }

    // Getters e Setters

    public function getIdServico(): ?int
    {
        return $this->id_servico;
    }

    public function setIdServico(?int $id_servico): void
    {
        $this->id_servico = $id_servico;
    }

    public function getServico(): string
    {
        return $this->servico;
    }

    public function setServico(string $servico): void
    {
        $this->servico = $servico;
    }

    public function getAtivo(): string
    {
        return $this->ativo;
    }

    public function setAtivo(string $ativo): void
    {
        $this->ativo = strtoupper($ativo) === 'S' ? 'S' : 'N';
    }

    /**
     * Helper para retornar booleano
     */
    public function isAtivo(): bool
    {
        return strtoupper($this->ativo) === 'S';
    }

    /**
     * Helper para definir ativo via booleano
     */
    public function setAtivoBool(bool $ativo): void
    {
        $this->ativo = $ativo ? 'S' : 'N';
    }
}
