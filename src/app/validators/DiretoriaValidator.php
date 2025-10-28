<?php
// src/app/validators/DiretoriaValidator.php
declare(strict_types=1);

class DiretoriaValidator
{
    public function validateSigla(string $sigla): void
    {
        $sigla = trim($sigla);
        if ($sigla === '') {
            throw new InvalidArgumentException('Sigla é obrigatória.');
        }
        if (mb_strlen($sigla) > 25) { // conforme VARCHAR(25)
            throw new InvalidArgumentException('Sigla deve ter no máximo 25 caracteres.');
        }
    }

    public function validateDescricao(string $descricao): void
    {
        $descricao = trim($descricao);
        if ($descricao === '') {
            throw new InvalidArgumentException('Descrição é obrigatória.');
        }
        if (mb_strlen($descricao) > 255) { // conforme VARCHAR(255)
            throw new InvalidArgumentException('Descrição deve ter no máximo 255 caracteres.');
        }
    }
}
