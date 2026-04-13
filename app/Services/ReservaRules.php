<?php
/**
 * Regras de negócio puras do módulo de reservas/aprovação.
 *
 * Classe extraída para facilitar testes automatizados.
 */
class ReservaRules
{
    public static function periodoValido(string $inicioIso, string $fimIso): bool
    {
        $inicio = strtotime($inicioIso);
        $fim = strtotime($fimIso);

        if ($inicio === false || $fim === false) {
            return false;
        }

        return $inicio < $fim;
    }

    /** @param array<string,mixed> $sala */
    public static function salaDisponivelParaReserva(array $sala): bool
    {
        $status = strtolower(trim((string) ($sala['status'] ?? '')));
        $acStatus = strtolower(trim((string) ($sala['ac_status'] ?? '')));
        $manutencao = trim((string) ($sala['manutencao'] ?? ''));

        return $status === 'disponivel' && $acStatus !== 'manutencao' && $manutencao === '';
    }
}
