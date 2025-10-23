<?php
// src/app/models/Diretoria.php

declare(strict_types=1);

class Diretoria
{
    /** PK: tb_diretoria.id_diretoria (INT AUTO_INCREMENT) */
    private ?int $id_diretoria;

    /** VARCHAR(25) */
    private string $sigla;

    /** VARCHAR(255) */
    private string $descricao;

    /** CHAR(1) - valores esperados: 'S' ou 'N' */
    private string $ativo;

    public function __construct(
        ?int $id_diretoria = null,
        string $sigla = '',
        string $descricao = '',
        string $ativo = 'S'
    ) {
        $this->id_diretoria = $id_diretoria;
        $this->sigla = $sigla;
        $this->descricao = $descricao;
        $this->ativo = $ativo;
    }

    // Getters / Setters

    public function getIdDiretoria(): ?int
    {
        return $this->id_diretoria;
    }

    public function setIdDiretoria(?int $id): void
    {
        $this->id_diretoria = $id;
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

    /**
     * Retorna 'S' ou 'N'
     */
    public function getAtivo(): string
    {
        return $this->ativo;
    }

    public function setAtivo(string $ativo): void
    {
        $this->ativo = $ativo;
    }

    /**
     * Helper opcional — retorna bool
     */
    public function isAtivo(): bool
    {
        return strtoupper($this->ativo) === 'S';
    }
}
