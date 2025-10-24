<?php
// src/app/models/EtapaSimplificada.php

declare(strict_types=1);

class EtapaSimplificada
{
    /** PK: tb_etapa_simplificada.id_etapa_simplificada (INT AUTO_INCREMENT) */
    private ?int $id_etapa_simplificada;

    /** VARCHAR(255) NOT NULL */
    private string $etapa_simplificada;

    /** CHAR(1) DEFAULT 'S' */
    private string $ativo;

    /** DATETIME DEFAULT CURRENT_TIMESTAMP */
    private ?\DateTime $criado_em;

    /** DATETIME NULL ON UPDATE CURRENT_TIMESTAMP */
    private ?\DateTime $atualizado_em;

    public function __construct(
        ?int $id_etapa_simplificada = null,
        string $etapa_simplificada = '',
        string $ativo = 'S',
        ?\DateTime $criado_em = null,
        ?\DateTime $atualizado_em = null
    ) {
        $this->id_etapa_simplificada = $id_etapa_simplificada;
        $this->etapa_simplificada = $etapa_simplificada;
        $this->ativo = $ativo;
        $this->criado_em = $criado_em;
        $this->atualizado_em = $atualizado_em;
    }

    // Getters e Setters

    public function getIdEtapaSimplificada(): ?int
    {
        return $this->id_etapa_simplificada;
    }

    public function setIdEtapaSimplificada(?int $id): void
    {
        $this->id_etapa_simplificada = $id;
    }

    public function getEtapaSimplificada(): string
    {
        return $this->etapa_simplificada;
    }

    public function setEtapaSimplificada(string $etapa_simplificada): void
    {
        $this->etapa_simplificada = $etapa_simplificada;
    }

    public function getAtivo(): string
    {
        return $this->ativo;
    }

    public function setAtivo(string $ativo): void
    {
        $this->ativo = $ativo;
    }

    public function isAtivo(): bool
    {
        return strtoupper($this->ativo) === 'S';
    }

    public function getCriadoEm(): ?\DateTime
    {
        return $this->criado_em;
    }

    public function setCriadoEm(?\DateTime $criado_em): void
    {
        $this->criado_em = $criado_em;
    }

    public function getAtualizadoEm(): ?\DateTime
    {
        return $this->atualizado_em;
    }

    public function setAtualizadoEm(?\DateTime $atualizado_em): void
    {
        $this->atualizado_em = $atualizado_em;
    }
}
