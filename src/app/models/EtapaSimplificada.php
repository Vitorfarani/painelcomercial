<?php
// src/app/models/EtapaSimplificada.php
class EtapaSimplificada
{
    private int $id;
    private string $nome_etapa;
    private bool $ativo;

    public function __construct(int $id, string $nome_etapa, bool $ativo)
    {
        $this->id = $id;
        $this->nome_etapa = $nome_etapa;
        $this->ativo = $ativo;
    }

    public function getId(): int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }

    public function getNomeEtapa(): string { return $this->nome_etapa; }
    public function setNomeEtapa(string $n): void { $this->nome_etapa = $n; }

    public function isAtivo(): bool { return $this->ativo; }
    public function setAtivo(bool $a): void { $this->ativo = $a; }
}
