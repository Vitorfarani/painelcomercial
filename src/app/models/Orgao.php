<?php
// src/app/models/Orgao.php

class Orgao
{
    private ?int $id;
    private string $sigla;
    private string $descricao;
    private bool $ativo;
    private ?string $criado_em;
    private ?string $atualizado_em;

    public function __construct(
        ?int $id = null,
        string $sigla = '',
        string $descricao = '',
        bool $ativo = true,
        ?string $criado_em = null,
        ?string $atualizado_em = null
    ) {
        $this->id = $id;
        $this->sigla = $sigla;
        $this->descricao = $descricao;
        $this->ativo = $ativo;
        $this->criado_em = $criado_em;
        $this->atualizado_em = $atualizado_em;
    }

    // Getters e Setters
    public function getId(): ?int { return $this->id; }
    public function setId(?int $id): void { $this->id = $id; }

    public function getSigla(): string { return $this->sigla; }
    public function setSigla(string $sigla): void { $this->sigla = $sigla; }

    public function getDescricao(): string { return $this->descricao; }
    public function setDescricao(string $descricao): void { $this->descricao = $descricao; }

    public function isAtivo(): bool { return $this->ativo; }
    public function setAtivo(bool $ativo): void { $this->ativo = $ativo; }

    public function getCriadoEm(): ?string { return $this->criado_em; }
    public function setCriadoEm(?string $criado_em): void { $this->criado_em = $criado_em; }

    public function getAtualizadoEm(): ?string { return $this->atualizado_em; }
    public function setAtualizadoEm(?string $atualizado_em): void { $this->atualizado_em = $atualizado_em; }
}
