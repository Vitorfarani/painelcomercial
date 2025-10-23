<?php
// src/app/models/EtapaNegocio.php

declare(strict_types=1);

class EtapaNegocio
{
    /** PK: tb_etapa_negocio.id_etapa_negocio (INT AUTO_INCREMENT) */
    private ?int $id_etapa_negocio;

    /** VARCHAR(255) NOT NULL */
    private string $nome_etapa;

    /** INT(10) NULL */
    private ?int $ordem;

    /** TINYINT(1) DEFAULT 1 -> bool no PHP */
    private bool $ativo;

    public function __construct(
        ?int $id_etapa_negocio = null,
        string $nome_etapa = '',
        ?int $ordem = null,
        bool $ativo = true
    ) {
        $this->id_etapa_negocio = $id_etapa_negocio;
        $this->nome_etapa = $nome_etapa;
        $this->ordem = $ordem;
        $this->ativo = $ativo;
    }

    // Getters / Setters

    public function getIdEtapaNegocio(): ?int
    {
        return $this->id_etapa_negocio;
    }

    public function setIdEtapaNegocio(?int $id): void
    {
        $this->id_etapa_negocio = $id;
    }

    public function getNomeEtapa(): string
    {
        return $this->nome_etapa;
    }

    public function setNomeEtapa(string $nome_etapa): void
    {
        $this->nome_etapa = $nome_etapa;
    }

    public function getOrdem(): ?int
    {
        return $this->ordem;
    }

    public function setOrdem(?int $ordem): void
    {
        $this->ordem = $ordem;
    }

    public function isAtivo(): bool
    {
        return $this->ativo;
    }

    public function setAtivo(bool $ativo): void
    {
        $this->ativo = $ativo;
    }
}
