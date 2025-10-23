<?php
// src/app/models/DescricaoContrato.php

declare(strict_types=1);

class DescricaoContrato
{
    /** PK: tb_descricao_contrato.id_descricao_contrato (INT AUTO_INCREMENT) */
    private ?int $id_descricao_contrato;

    /** VARCHAR(255) NOT NULL */
    private string $titulo;

    /** TEXT NULL */
    private ?string $descricao_completa;

    /** TINYINT(1) DEFAULT 1 -> bool em PHP */
    private bool $ativo;

    public function __construct(
        ?int $id_descricao_contrato = null,
        string $titulo = '',
        ?string $descricao_completa = null,
        bool $ativo = true
    ) {
        $this->id_descricao_contrato = $id_descricao_contrato;
        $this->titulo = $titulo;
        $this->descricao_completa = $descricao_completa;
        $this->ativo = $ativo;
    }

    // Getters / Setters

    public function getIdDescricaoContrato(): ?int
    {
        return $this->id_descricao_contrato;
    }

    public function setIdDescricaoContrato(?int $id): void
    {
        $this->id_descricao_contrato = $id;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function setTitulo(string $titulo): void
    {
        $this->titulo = $titulo;
    }

    public function getDescricaoCompleta(): ?string
    {
        return $this->descricao_completa;
    }

    public function setDescricaoCompleta(?string $descricao): void
    {
        $this->descricao_completa = $descricao;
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
