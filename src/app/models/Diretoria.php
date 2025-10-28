<?php
// src/app/models/Diretoria.php

class Diretoria
{
    /** PK autoincrement (id_diretoria) */
    private ?int $id_diretoria;

    /** VARCHAR(25) NOT NULL */
    private string $sigla;

    /** VARCHAR(255) NOT NULL */
    private string $descricao;

    /** CHAR(1) NOT NULL DEFAULT 'S' -> 'S' = ativo, 'N' = inativo */
    private string $ativo;

    public function __construct(
        ?int $id_diretoria = null,
        string $sigla = '',
        string $descricao = '',
        string $ativo = 'S' // padrão da especificação
    ) {
        $this->id_diretoria = $id_diretoria;
        $this->setSigla($sigla);
        $this->setDescricao($descricao);
        $this->setAtivoChar($ativo);
    }

    // Getters / Setters
    public function getIdDiretoria(): ?int { return $this->id_diretoria; }
    public function setIdDiretoria(?int $id_diretoria): void { $this->id_diretoria = $id_diretoria; }

    public function getSigla(): string { return $this->sigla; }
    public function setSigla(string $sigla): void
    {
        if (mb_strlen($sigla) > 25) {
            throw new InvalidArgumentException('Sigla deve ter no máximo 25 caracteres.');
        }
        $this->sigla = $sigla;
    }

    public function getDescricao(): string { return $this->descricao; }
    public function setDescricao(string $descricao): void
    {
        if (mb_strlen($descricao) > 255) {
            throw new InvalidArgumentException('Descrição deve ter no máximo 255 caracteres.');
        }
        $this->descricao = $descricao;
    }

    /** Retorna 'S' ou 'N' conforme armazenado no banco */
    public function getAtivoChar(): string { return $this->ativo; }

    /** Define usando 'S'/'N' (qualquer outro valor gera erro) */
    public function setAtivoChar(string $ativo): void
    {
        $ativo = strtoupper(trim($ativo));
        if (!in_array($ativo, ['S', 'N'], true)) {
            throw new InvalidArgumentException("Ativo deve ser 'S' ou 'N'.");
        }
        $this->ativo = $ativo;
    }

    /** Conveniências para trabalhar como boolean */
    public function isAtivo(): bool { return $this->ativo === 'S'; }
    public function setAtivoBool(bool $flag): void { $this->ativo = $flag ? 'S' : 'N'; }
    public function ativar(): void { $this->ativo = 'S'; }
    public function inativar(): void { $this->ativo = 'N'; }
}
