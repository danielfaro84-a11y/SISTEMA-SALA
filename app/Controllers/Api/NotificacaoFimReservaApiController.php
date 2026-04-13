<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/Models/Reserva.php';

/**
 * API de notificações de encerramento iminente/concluído de reservas.
 */
class NotificacaoFimReservaApiController extends Controller {
    /**
     * Retorna lembretes do usuário autenticado em formato pronto para UI.
     */
    public function handle(): void {
        header('Content-Type: application/json; charset=utf-8');

        if (!isset($_SESSION['usuario'], $_SESSION['id'])) {
            $this->json(['status' => 'erro', 'msg' => 'Não autenticado'], 401);
        }

        $usuarioId = (int) $_SESSION['id'];
        $model = new Reserva();
        $lembretes = $model->listarLembretesFimUso($usuarioId, 10, 30);

        // Converte dados de banco em payload amigável para toasts/notificações.
        $items = array_map(function (array $item): array {
            $fim = $item['data_fim'] ?? '';
            $horaFim = $fim ? date('H:i', strtotime($fim)) : '';
            $tipo = $item['reminder_type'] ?? 'ended';

            if ($tipo === 'ending_soon') {
                $minutos = max(0, (int) ($item['minutes_until_end'] ?? 0));
                $titulo = 'Reserva terminando';
                $mensagem = $minutos > 0
                    ? "Sua reserva da sala {$item['nome_sala']} termina em {$minutos} min, às {$horaFim}. Ao sair, desligue as luzes e o ar-condicionado."
                    : "Sua reserva da sala {$item['nome_sala']} termina agora. Ao sair, desligue as luzes e o ar-condicionado.";
            } else {
                $titulo = 'Reserva encerrada';
                $mensagem = "Sua reserva da sala {$item['nome_sala']} encerrou às {$horaFim}. Verifique se as luzes e o ar-condicionado foram desligados.";
            }

            return [
                'id' => (int) $item['id'],
                'sala_id' => (int) $item['sala_id'],
                'sala' => $item['nome_sala'],
                'data_inicio' => $item['data_inicio'],
                'data_fim' => $item['data_fim'],
                'tipo' => $tipo,
                'titulo' => $titulo,
                'mensagem' => $mensagem,
                'severity' => $tipo === 'ending_soon' ? 'warning' : 'info',
            ];
        }, $lembretes);

        $this->json([
            'status' => 'ok',
            'data' => $items,
            'server_time' => date('c'),
        ]);
    }
}