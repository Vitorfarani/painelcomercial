<?php
// src/app/models/DescricaoContrato.php

class DescricaoContrato
{
    private int $id_descricao_contrato;
    private string $titulo;
    private ?string $descricao_completa;
    private string $ativo; // char(1) no banco

    public function __construct(
        int $id_descricao_contrato,
        string $titulo,
        ?string $descricao_completa,
        string $ativo
    ) {
        $this->id_descricao_contrato = $id_descricao_contrato;
        $this->titulo = $titulo;
        $this->descricao_completa = $descricao_completa;
        $this->ativo = $ativo;
    }

    public function getIdDescricaoContrato(): int
    {
        return $this->id_descricao_contrato;
    }

    public function setIdDescricaoContrato(int $id_descricao_contrato): void
    {
        $this->id_descricao_contrato = $id_descricao_contrato;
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

    public function setDescricaoCompleta(?string $descricao_completa): void
    {
        $this->descricao_completa = $descricao_completa;
    }

    public function getAtivo(): string
    {
        return $this->ativo;
    }

    public function setAtivo(string $ativo): void
    {
        $this->ativo = $ativo;
    }

    // Método extra opcional para trabalhar com boolean de forma amigável
    public function isAtivo(): bool
    {
        return strtoupper($this->ativo) === 'S';
    }
}
