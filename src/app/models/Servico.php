<?php
class Servico
{
    private ?int $Id_servico;
    private string $Servico;
    private string $Ativo; // 'S' ou 'N'

    public function __construct(
        ?int $Id_servico = null,
        string $Servico = '',
        string $Ativo = 'S'
    ) {
        $this->Id_servico = $Id_servico;
        $this->Servico = $Servico;
        $this->Ativo = $Ativo;
    }

    // Getters e Setters
    public function getIdServico(): ?int { return $this->Id_servico; }
    public function setIdServico(?int $Id_servico): void { $this->Id_servico = $Id_servico; }

    public function getServico(): string { return $this->Servico; }
    public function setServico(string $Servico): void { $this->Servico = $Servico; }

    public function getAtivo(): string { return $this->Ativo; }
    public function setAtivo(string $Ativo): void { $this->Ativo = $Ativo; }
}