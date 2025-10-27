<?php
// src/app/models/Usuario.php

class Usuario
{
    private int $id_usuario;
    private string $nome_usuario;
    private string $email;
    private string $senha;      // hash armazenado no banco
    private int $id_perfil;
    private string $ativo;      // 'S' ou 'N'

    public function __construct(
        int $id_usuario,
        string $nome_usuario,
        string $email,
        string $senha,
        int $id_perfil,
        string $ativo
    ) {
        $this->id_usuario   = $id_usuario;
        $this->nome_usuario = $nome_usuario;
        $this->email        = $email;
        $this->senha        = $senha;
        $this->id_perfil    = $id_perfil;
        $this->ativo        = $ativo;
    }

    // --- ID ---
    public function getIdUsuario(): int
    {
        return $this->id_usuario;
    }

    public function setIdUsuario(int $id_usuario): void
    {
        $this->id_usuario = $id_usuario;
    }

    // --- Nome_usuario ---
    public function getNomeUsuario(): string
    {
        return $this->nome_usuario;
    }

    public function setNomeUsuario(string $nome_usuario): void
    {
        $this->nome_usuario = $nome_usuario;
    }

    // --- Email ---
    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    // --- Senha (hash já) ---
    public function getSenha(): string
    {
        return $this->senha;
    }

    public function setSenha(string $senhaHash): void
    {
        $this->senha = $senhaHash;
    }

    // --- Id_perfil ---
    public function getIdPerfil(): int
    {
        return $this->id_perfil;
    }

    public function setIdPerfil(int $id_perfil): void
    {
        $this->id_perfil = $id_perfil;
    }

    // --- Ativo ---
    public function getAtivo(): string
    {
        return $this->ativo;
    }

    public function setAtivo(string $ativo): void
    {
        $this->ativo = $ativo;
    }

    // Helper para trabalhar como boolean
    public function isAtivo(): bool
    {
        return strtoupper($this->ativo) === 'S';
    }
}
