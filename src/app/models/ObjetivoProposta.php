<?php
// src/app/models/ObjetivoProposta.php

declare(strict_types=1);

class ObjetivoProposta
{
    /** PK: tb_objetivo_proposta.id_objetivo_proposta (INT AUTO_INCREMENT) */
    private ?int $id_objetivo_proposta;

    /** VARCHAR(150) NOT NULL */
    private string $titulo;

    /** TEXT NULL */
    private ?string $descricao;

    /** TINYINT(1) DEFAULT 1 */
    private bool $ativo;

    /** DATETIME DEFAULT CURRENT_TIMESTAMP */
    private ?\DateTime $criado_em;

    /** DATETIME ON UPDATE CURRENT_TIMESTAMP */
    private ?\DateTime $atualizado_em;

    public function __construct(
        ?int $id_objetivo_proposta = null,
        string $titulo = '',
        ?string $descricao = null,
        bool $ativo = true,
        ?\DateTime $criado_em = null,
        ?\DateTime $atualizado_em = null
    ) {
        $this->id_objetivo_proposta = $id_objetivo_proposta;
        $this->titulo = $titulo;
        $this->descricao = $descricao;
        $this->ativo = $ativo;
        $this->criado_em = $criado_em;
        $this->atualizado_em = $atualizado_em;
    }

    // Getters / Setters

    public function getIdObjetivoProposta(): ?int
    {
        return $this->id_objetivo_proposta;
    }

    public function setIdObjetivoProposta(?int $id): void
    {
        $this->id_objetivo_proposta = $id;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function setTitulo(string $titulo): void
    {
        $this->titulo = $titulo;
    }

    public function getDescricao(): ?string
    {
        return $this->descricao;
    }

    public function setDescricao(?string $descricao): void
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
