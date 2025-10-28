<?php
// src/app/models/Diretoria.php
class Diretoria
{
    private int $id_diretoria;
    private string $sigla;
    private string $descricao;
    private string $ativo; // 'S' ou 'N'

    public function __construct(int $id_diretoria, string $sigla, string $descricao, string $ativo = 'S')
    {
        $this->id_diretoria = $id_diretoria;
        $this->sigla = $sigla;
        $this->descricao = $descricao;
        $this->ativo = $ativo;
    }

    // Getters e Setters
    public function getIdDiretoria(): int
    {
        return $this->id_diretoria;
    }

    public function setIdDiretoria(int $id_diretoria): void
    {
        $this->id_diretoria = $id_diretoria;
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

    public function getAtivo(): string
    {
        return $this->ativo;
    }

    public function setAtivo(string $ativo): void
    {
        // Garante que só aceite 'S' ou 'N'
        $ativo = strtoupper($ativo);
        if ($ativo !== 'S' && $ativo !== 'N') {
            throw new InvalidArgumentException("Valor inválido para ativo. Use 'S' ou 'N'.");
        }
        $this->ativo = $ativo;
    }

    public function isAtivo(): bool
    {
        return $this->ativo === 'S';
    }
}
