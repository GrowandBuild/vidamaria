<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profissional;
use App\Models\Agendamento;
use App\Models\Setting;

class AdminAgendaController extends Controller
{
    // Tela do dashboard de agenda (admin)
    public function index()
    {
        return view('admin.agenda');
    }

    // Salvar configuração de horários automáticos
    public function saveConfiguracao(Request $request)
    {
        try {
            $config = $request->validate([
                'horario_inicial' => 'required|string',
                'horario_final' => 'required|string',
                'duracao_atendimento' => 'required|integer|min:15|max:180',
                'intervalo_atendimento' => 'required|integer|min:0|max:30',
                'ciclo_total' => 'required|integer'
            ]);

            // Salvar nas configurações do sistema
            Setting::set('agenda.horario_inicial', $config['horario_inicial']);
            Setting::set('agenda.horario_final', $config['horario_final']);
            Setting::set('agenda.duracao_atendimento', $config['duracao_atendimento']);
            Setting::set('agenda.intervalo_atendimento', $config['intervalo_atendimento']);
            Setting::set('agenda.ciclo_total', $config['ciclo_total']);

            return response()->json([
                'success' => true,
                'message' => 'Configuração salva com sucesso!',
                'config' => $config
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao salvar configuração: ' . $e->getMessage()
            ], 500);
        }
    }

    // Endpoint que retorna profissionais (resources) e eventos
    public function events(Request $request)
    {
        $start = $request->query('start');
        $end = $request->query('end');

        // carregar profissionais ativos
        $professionals = Profissional::with('user')->where('ativo', true)->get();

        $resources = $professionals->map(function ($p) {
            return [
                'id' => (int)$p->id,
                'title' => $p->getNomeAttribute(),
                'avatar' => $p->getAvatarUrlAttribute(),
            ];
        })->values();

        // Buscar agendamentos no intervalo (se informado)
        $query = Agendamento::with(['servicos', 'cliente', 'profissional.user']);
        if ($start) $query->where('data_hora', '>=', $start);
        if ($end) $query->where('data_hora', '<=', $end);

        $agendamentos = $query->get();

        $events = $agendamentos->map(function ($a) {
            // duração: soma dos serviços ou 30 minutos padrão
            $duracao = 0;
            if ($a->servicos && $a->servicos->count() > 0) {
                foreach ($a->servicos as $s) {
                    $duracao += (int)($s->duracao_minutos ?? 0);
                }
            }
            if ($duracao <= 0) $duracao = 30;

            $start = $a->data_hora->format('c');
            $end = $a->data_hora->copy()->addMinutes($duracao)->format('c');

            $title = $a->getNomeClienteAttribute();
            $service = $a->servico ? $a->servico->nome : null;
            if ($service) $title .= ' — ' . $service;

            // Cores baseadas no status e duração
            if ($a->status === 'concluido') {
                $color = '#10B981'; // verde
            } elseif ($a->status === 'cancelado') {
                $color = '#EF4444'; // vermelho
            } else {
                // Cores baseadas na duração para agendamentos pendentes/em andamento
                if ($duracao <= 30) {
                    $color = '#3B82F6'; // azul - serviços curtos
                } elseif ($duracao <= 45) {
                    $color = '#8B5CF6'; // roxo - serviços médios
                } elseif ($duracao <= 60) {
                    $color = '#F59E0B'; // laranja - serviços longos
                } else {
                    $color = '#DC2626'; // vermelho - serviços muito longos
                }
            }

            return [
                'id' => (int)$a->id,
                'resourceId' => (int)$a->profissional_id,
                'title' => $title,
                'start' => $start,
                'end' => $end,
                'color' => $color,
                'extendedProps' => [
                    'status' => $a->status,
                    'observacoes' => $a->observacoes,
                    'duracao' => $duracao,
                    'duracao_text' => $duracao . ' min',
                ],
            ];
        })->values();

        return response()->json([
            'resources' => $resources,
            'events' => $events,
        ]);
    }
}
