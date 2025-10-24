<?php
// src/app/models/Orgao.php

declare(strict_types=1);

class Orgao
{
    /** PK: tb_orgao.id_orgao (INT AUTO_INCREMENT) */
    private ?int $id_orgao;

    /** VARCHAR(50) NOT NULL */
    private string $sigla;

    /** VARCHAR(255) NOT NULL */
    private string $descricao;

    /** TINYINT(1) DEFAULT 1 */
    private bool $ativo;

    /** DATETIME DEFAULT CURRENT_TIMESTAMP */
    private ?\DateTime $criado_em;

    /** DATETIME ON UPDATE CURRENT_TIMESTAMP */
    private ?\DateTime $atualizado_em;

    public function __construct(
        ?int $id_orgao = null,
        string $sigla = '',
        string $descricao = '',
        bool $ativo = true,
        ?\DateTime $criado_em = null,
        ?\DateTime $atualizado_em = null
    ) {
        $this->id_orgao = $id_orgao;
        $this->sigla = $sigla;
        $this->descricao = $descricao;
        $this->ativo = $ativo;
        $this->criado_em = $criado_em;
        $this->atualizado_em = $atualizado_em;
    }

    // Getters e Setters

    public function getIdOrgao(): ?int
    {
        return $this->id_orgao;
    }

    public function setIdOrgao(?int $id_orgao): void
    {
        $this->id_orgao = $id_orgao;
    }

    public function getSigla(): string
    {
        return $this->sigla;
    }

    public function setSigla(string $sigla): void
    {
        $this->sigla = $sigla;
    }

    public function getDescricao(): string
    {
        return $this->descricao;
    }

    public function setDescricao(string $descricao): void
    {
        $this->descricao = $descricao;
    }

    public function isAtivo(): bool
    {
        return $this->ativo;
    }

    public function setAtivo(bool $ativo): void
    {
        $this->ativo = $ativo;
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
