<?php
// src/app/models/DescricaoContrato.php

class DescricaoContrato
{
    private int $id;
    private string $titulo;
    private ?string $descricao_completa;
    private bool $ativo;

    public function __construct(int $id, string $titulo, ?string $descricao_completa, bool $ativo)
    {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->descricao_completa = $descricao_completa;
        $this->ativo = $ativo;
    }

    public function getId(): int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }

    public function getTitulo(): string { return $this->titulo; }
    public function setTitulo(string $titulo): void { $this->titulo = $titulo; }

    public function getDescricaoCompleta(): ?string { return $this->descricao_completa; }
    public function setDescricaoCompleta(?string $d): void { $this->descricao_completa = $d; }

    public function getAtivo(): bool { return $this->ativo; }
    public function setAtivo(bool $a): void { $this->ativo = $a; }
}
