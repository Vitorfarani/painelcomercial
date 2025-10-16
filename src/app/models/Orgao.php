<?php
// src/app/models/Orgao.php

class Orgao
{
    private int $id;
    private string $sigla;
    private string $nome_orgao;
    private bool $ativo;

    public function __construct(int $id, string $sigla, string $nome_orgao, bool $ativo)
    {
        $this->id = $id;
        $this->sigla = $sigla;
        $this->nome_orgao = $nome_orgao;
        $this->ativo = $ativo;
    }

    public function getId(): int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }

    public function getSigla(): string { return $this->sigla; }
    public function setSigla(string $sigla): void { $this->sigla = $sigla; }

    public function getNomeOrgao(): string { return $this->nome_orgao; }
    public function setNomeOrgao(string $nome_orgao): void { $this->nome_orgao = $nome_orgao; }

    public function isAtivo(): bool { return $this->ativo; }
    public function setAtivo(bool $ativo): void { $this->ativo = $ativo; }
}
