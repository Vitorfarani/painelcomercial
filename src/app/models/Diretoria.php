<?php
// src/app/models/Diretoria.php
class Diretoria
{
    private int $id;
    private string $sigla;
    private string $nome_diretoria;
    private bool $ativo;

    public function __construct(int $id, string $sigla, string $nome_diretoria, bool $ativo)
    {
        $this->id = $id;
        $this->sigla = $sigla;
        $this->nome_diretoria = $nome_diretoria;
        $this->ativo = $ativo;
    }

    public function getId(): int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }

    public function getSigla(): string { return $this->sigla; }
    public function setSigla(string $sigla): void { $this->sigla = $sigla; }

    public function getNomeDiretoria(): string { return $this->nome_diretoria; }
    public function setNomeDiretoria(string $nome_diretoria): void { $this->nome_diretoria = $nome_diretoria; }

    public function isAtivo(): bool { return $this->ativo; }
    public function setAtivo(bool $ativo): void { $this->ativo = $ativo; }
}
