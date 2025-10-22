<?php
// src/app/models/MotivoCancelamento.php

class MotivoCancelamento
{
    private ?int $id;
    private string $motivo;
    private bool $ativo;
    private ?string $criado_em;
    private ?string $atualizado_em;

    public function __construct(
        ?int $id = null,
        string $motivo = '',
        bool $ativo = true,
        ?string $criado_em = null,
        ?string $atualizado_em = null
    ) {
        $this->id = $id;
        $this->motivo = $motivo;
        $this->ativo = $ativo;
        $this->criado_em = $criado_em;
        $this->atualizado_em = $atualizado_em;
    }

    // Getters e Setters
    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getMotivo(): string
    {
        return $this->motivo;
    }

    public function setMotivo(string $motivo): void
    {
        $this->motivo = $motivo;
    }

    public function isAtivo(): bool
    {
        return $this->ativo;
    }

    public function setAtivo(bool $ativo): void
    {
        $this->ativo = $ativo;
    }

    public function getCriadoEm(): ?string
    {
        return $this->criado_em;
    }

    public function setCriadoEm(?string $criado_em): void
    {
        $this->criado_em = $criado_em;
    }

    public function getAtualizadoEm(): ?string
    {
        return $this->atualizado_em;
    }

    public function setAtualizadoEm(?string $atualizado_em): void
    {
        $this->atualizado_em = $atualizado_em;
    }
}
