<?php

use PHPUnit\Framework\TestCase;

final class ReservaRulesTest extends TestCase
{
    public function testPeriodoValidoComInicioAntesDoFim(): void
    {
        $this->assertTrue(ReservaRules::periodoValido('2026-04-12 08:00:00', '2026-04-12 10:00:00'));
    }

    public function testPeriodoInvalidoComDatasInvertidas(): void
    {
        $this->assertFalse(ReservaRules::periodoValido('2026-04-12 10:00:00', '2026-04-12 08:00:00'));
    }

    public function testSalaDisponivelParaReserva(): void
    {
        $sala = [
            'status' => 'Disponivel',
            'ac_status' => 'OK',
            'manutencao' => '',
        ];

        $this->assertTrue(ReservaRules::salaDisponivelParaReserva($sala));
    }

    public function testSalaIndisponivelPorManutencao(): void
    {
        $sala = [
            'status' => 'Disponivel',
            'ac_status' => 'manutencao',
            'manutencao' => 'troca de filtro',
        ];

        $this->assertFalse(ReservaRules::salaDisponivelParaReserva($sala));
    }
}
