<?php
/**
 * Validador simples e centralizado para entradas de API e formulários.
 */
class InputValidator
{
    /** @param array<string,mixed> $data */
    public static function required(array $data, array $fields): ?string
    {
        foreach ($fields as $field) {
            $value = $data[$field] ?? null;
            if ($value === null || trim((string) $value) === '') {
                return "Campo obrigatório ausente: {$field}";
            }
        }

        return null;
    }

    public static function validEmail(string $email): bool
    {
        return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    /**
     * Política de senha forte:
     * - 8+ caracteres
     * - ao menos 1 maiúscula, 1 minúscula, 1 número e 1 símbolo
     */
    public static function strongPassword(string $password, ?string &$reason = null): bool
    {
        if (strlen($password) < 8) {
            $reason = 'A senha deve ter pelo menos 8 caracteres.';
            return false;
        }
        if (!preg_match('/[A-Z]/', $password)) {
            $reason = 'A senha deve conter pelo menos 1 letra maiúscula.';
            return false;
        }
        if (!preg_match('/[a-z]/', $password)) {
            $reason = 'A senha deve conter pelo menos 1 letra minúscula.';
            return false;
        }
        if (!preg_match('/\d/', $password)) {
            $reason = 'A senha deve conter pelo menos 1 número.';
            return false;
        }
        if (!preg_match('/[^A-Za-z0-9]/', $password)) {
            $reason = 'A senha deve conter pelo menos 1 caractere especial.';
            return false;
        }

        $reason = null;
        return true;
    }
}
