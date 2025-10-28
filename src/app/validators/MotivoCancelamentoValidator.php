<?php
// src/app/validators/MotivoCancelamentoValidator.php
declare(strict_types=1);

class MotivoCancelamentoValidator
{
    /**
     * Valida o campo motivo_cancelamento.
     */
    public function validateMotivo(string $motivo): void
    {
        $motivo = trim($motivo);

        if ($motivo === '') {
            throw new InvalidArgumentException('O motivo de cancelamento é obrigatório.');
        }

        // conforme VARCHAR(255) no banco
        if (mb_strlen($motivo) > 255) {
            throw new InvalidArgumentException('O motivo de cancelamento deve ter no máximo 255 caracteres.');
        }
    }
}
