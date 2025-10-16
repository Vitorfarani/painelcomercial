<?php

class EtapaNegocio
{
    private int $id;
    private string $nome_etapa;
    private ?int $ordem;
    private bool $ativo;

    public function __construct(int $id, string $nome_etapa, ?int $ordem, bool $ativo)
    {
        $this->id = $id;
        $this->nome_etapa = $nome_etapa;
        $this->ordem = $ordem;
        $this->ativo = $ativo;
    }

    public function getId(): int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }

    public function getNomeEtapa(): string { return $this->nome_etapa; }
    public function setNomeEtapa(string $nome_etapa): void { $this->nome_etapa = $nome_etapa; }

    public function getOrdem(): ?int { return $this->ordem; }
    public function setOrdem(?int $ordem): void { $this->ordem = $ordem; }

    public function isAtivo(): bool { return $this->ativo; }
    public function setAtivo(bool $ativo): void { $this->ativo = $ativo; }
}
