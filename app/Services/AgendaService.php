<?php

namespace App\Services;

use App\Models\Agendamento;
use App\Models\Profissional;
use App\Models\Setting;
use Carbon\Carbon;

class AgendaService
{
    /**
     * Gera horários disponíveis para a agenda
     */
    public function gerarHorariosAgenda()
    {
        $horarioInicial = '08:00'; // Setting::get('agenda.horario_inicial', '08:00');
        $horarioFinal = '20:00'; // Setting::get('agenda.horario_final', '20:00');
        
        $todosHorarios = [];
        $horaAtual = Carbon::createFromFormat('H:i', $horarioInicial);
        $horaFimLimite = Carbon::createFromFormat('H:i', $horarioFinal);
        
        // Gerar horários a cada 15 minutos para maior precisão
        while ($horaAtual->lte($horaFimLimite)) {
            $todosHorarios[] = [
                'hora' => $horaAtual->format('H:i'),
                'ehHoraCheia' => $horaAtual->minute == 0,
                'ehMeiaHora' => $horaAtual->minute == 30,
                'ehQuartoHora' => in_array($horaAtual->minute, [15, 45]),
                'alturaLinha' => $horaAtual->minute == 0 ? 60 : 30 // 60px para hora cheia, 30px para demais
            ];
            $horaAtual->addMinutes(15);
        }
        
        return $todosHorarios;
    }
    
    /**
     * Agrupa agendamentos por profissional
     */
    public function agruparAgendamentosPorProfissional($agendamentos)
    {
        $agendamentosPorProf = [];
        foreach ($agendamentos as $ag) {
            $profId = $ag->profissional_id;
            if (!isset($agendamentosPorProf[$profId])) {
                $agendamentosPorProf[$profId] = [];
            }
            $agendamentosPorProf[$profId][] = $ag;
        }
        return $agendamentosPorProf;
    }
    
    /**
     * Filtra profissionais para exibição
     */
    public function filtrarProfissionaisParaExibir($profissionais, $profissionalId)
    {
        $solo = false; // Setting::get('site.solo_mode');
        
        if ($solo) {
            return $profissionais->slice(0, 1);
        } else {
            return $profissionalId 
                ? $profissionais->where('id', $profissionalId) 
                : $profissionais;
        }
    }
    
    /**
     * Gera grade de agenda completa com agendamentos posicionados
     */
    public function gerarGradeAgenda($agendamentos, $profissionais, $data, $profissionalId = null)
    {
        // Filtrar profissionais
        $profissionaisFiltrados = $this->filtrarProfissionaisParaExibir($profissionais, $profissionalId);
        
        // Gerar horários
        $horarios = $this->gerarHorariosAgenda();
        
        // Agrupar agendamentos por profissional
        $agendamentosPorProf = [];
        foreach ($agendamentos as $ag) {
            $profId = $ag->profissional_id;
            if (!isset($agendamentosPorProf[$profId])) {
                $agendamentosPorProf[$profId] = [];
            }
            $agendamentosPorProf[$profId][] = $ag;
        }
        
        // Gerar grade completa
        $grade = [];
        foreach ($horarios as $horario) {
            $linha = ['horario' => $horario, 'profissionais' => []];
            
            foreach ($profissionaisFiltrados as $prof) {
                $agendamentosDoProf = $agendamentosPorProf[$prof->id] ?? [];
                $agendamentosNoHorario = $this->encontrarAgendamentosNoHorarioCompleto($agendamentosDoProf, $horario['hora']);
                
                $linha['profissionais'][$prof->id] = [
                    'profissional' => $prof,
                    'agendamentos' => $agendamentosNoHorario,
                    'tem_agendamento' => count($agendamentosNoHorario) > 0
                ];
            }
            
            $grade[] = $linha;
        }
        
        return [
            'grade' => $grade,
            'profissionais' => $profissionaisFiltrados,
            'data' => $data
        ];
    }
    
    /**
     * Encontra agendamentos no horário (versão melhorada)
     */
    private function encontrarAgendamentosNoHorarioCompleto($agendamentos, $horario)
    {
        $encontrados = collect($agendamentos)
            ->filter(function($ag) use ($horario) {
                $horaAgendamento = $ag->data_hora->format('H:i');
                
                // Verificar se o horário do agendamento coincide com o horário da grade
                // ou se está dentro do intervalo de 30 minutos
                $horarioCarbon = \Carbon\Carbon::createFromFormat('H:i', $horario);
                $horarioFim = $horarioCarbon->copy()->addMinutes(30);
                $agendamentoCarbon = \Carbon\Carbon::createFromFormat('H:i', $horaAgendamento);
                
                $dentroIntervalo = $agendamentoCarbon >= $horarioCarbon && $agendamentoCarbon < $horarioFim;
                
                // Debug temporário
                if ($dentroIntervalo) {
                    \Log::info("DEBUG - Agendamento ID {$ag->id} ({$horaAgendamento}) encontrado no bloco {$horario}");
                }
                
                return $dentroIntervalo;
            })
            ->values();
            
        return $encontrados;
    }
    
    /**
     * Encontra agendamentos em um horário específico
     */
    public function encontrarAgendamentosNoHorario($agendamentosPorProf, $profId, $horario, $cicloTotal)
    {
        $agendamentosNoHorario = collect($agendamentosPorProf[$profId] ?? [])
            ->filter(function($ag) use ($horario) {
                $horaAgendamento = $ag->data_hora->format('H:i');
                $horaAgendamentoCarbon = Carbon::createFromFormat('H:i', $horaAgendamento);
                $horarioCarbon = Carbon::createFromFormat('H:i', $horario);
                
                // Calcular duração real do serviço
                $duracao = $ag->servico ? $ag->servico->duracao_minutos : 30;
                $horaFimAgendamento = $horaAgendamentoCarbon->copy()->addMinutes($duracao);
                
                // Bloco de 15 minutos
                $horarioFimBloco = $horarioCarbon->copy()->addMinutes(15);
                
                // Mostrar se o agendamento começar neste bloco OU se estiver ativo durante este bloco
                return ($horaAgendamentoCarbon >= $horarioCarbon && $horaAgendamentoCarbon < $horarioFimBloco) || // Começa neste bloco
                       ($horaAgendamentoCarbon < $horarioCarbon && $horaFimAgendamento > $horarioCarbon); // Está ativo neste bloco
            })
            ->unique('id'); // EVITAR DUPLICAÇÃO DO MESMO AGENDAMENTO!
            
        return $agendamentosNoHorario;
    }
    
    /**
     * Calcula posicionamento visual correto do agendamento
     */
    public function calcularPosicionamentoAgendamento($agendamento, $horarioBloco, $alturaBloco)
    {
        $horaAgendamento = Carbon::parse($agendamento->data_hora);
        $horarioInicioBloco = Carbon::createFromFormat('H:i', $horarioBloco);
        
        // Calcular duração real do serviço
        $duracao = $agendamento->servico ? $agendamento->servico->duracao_minutos : 30;
        $horaFimAgendamento = $horaAgendamento->copy()->addMinutes($duracao);
        
        // Cada bloco tem 15 minutos
        $minutosBloco = 15;
        $horarioFimBloco = $horarioInicioBloco->copy()->addMinutes($minutosBloco);
        
        // Calcular pixels por minuto (baseado na altura do bloco)
        $pixelsPorMinuto = $alturaBloco / $minutosBloco;
        
        // Caso 1: Agendamento começa neste bloco
        if ($horaAgendamento >= $horarioInicioBloco && $horaAgendamento < $horarioFimBloco) {
            $minutosDesdeInicio = $horaAgendamento->diffInMinutes($horarioInicioBloco);
            $posicaoTop = $minutosDesdeInicio * $pixelsPorMinuto;
            
            // Calcular quanto do agendamento cabe neste bloco
            $tempoRestanteNoBloco = $horarioFimBloco->diffInMinutes($horaAgendamento);
            $tempoExibicao = min($duracao, $tempoRestanteNoBloco);
            $alturaVisual = $tempoExibicao * $pixelsPorMinuto;
            
            $tipoExibicao = 'inicio';
        }
        // Caso 2: Agendamento já começou antes e está ativo neste bloco
        elseif ($horaAgendamento < $horarioInicioBloco && $horaFimAgendamento > $horarioInicioBloco) {
            // Mostrar desde o início do bloco
            $posicaoTop = 0;
            
            // Calcular quanto tempo do agendamento cabe neste bloco
            $tempoExibicao = min($horaFimAgendamento->diffInMinutes($horarioInicioBloco), $minutosBloco);
            $alturaVisual = $tempoExibicao * $pixelsPorMinuto;
            
            $tipoExibicao = 'continuacao';
        }
        // Caso 3: Agendamento não deve aparecer neste bloco
        else {
            return [
                'posicao_top' => 0,
                'altura_visual' => 0,
                'minutos_desde_inicio' => 0,
                'duracao' => $duracao,
                'minutos_bloco' => $minutosBloco,
                'ultrapassa_bloco' => false,
                'tipo_exibicao' => 'nao_exibir'
            ];
        }
        
        // Garantir altura mínima para legibilidade, mas respeitar a proporção real
        $alturaFinal = max($alturaVisual, 15);
        
        return [
            'posicao_top' => $posicaoTop,
            'altura_visual' => $alturaFinal,
            'minutos_desde_inicio' => $minutosDesdeInicio ?? 0,
            'duracao' => $duracao,
            'minutos_bloco' => $minutosBloco,
            'ultrapassa_bloco' => ($horaFimAgendamento > $horarioFimBloco),
            'tipo_exibicao' => $tipoExibicao,
            'hora_inicio' => $horaAgendamento->format('H:i'),
            'hora_fim' => $horaFimAgendamento->format('H:i')
        ];
    }
    
    /**
     * Calcula a altura total de um agendamento baseado na duração
     */
    public function calcularAlturaTotalAgendamento($duracao)
    {
        // 4 pixels por minuto para melhor visualização
        // 15 min = 60px, 30 min = 120px, 60 min = 240px, etc.
        return max(40, $duracao * 4);
    }
    
    /**
     * Calcula cor e estilo do agendamento
     */
    public function calcularEstiloAgendamento($agendamento, $totalCards)
    {
        $duracao = $agendamento->servico ? $agendamento->servico->duracao_minutos : 30;
        
        // Usar o novo método de cálculo de altura
        $alturaCard = $this->calcularAlturaTotalAgendamento($duracao);
        
        // Cores modernas com gradientes
        $corStatus = match($agendamento->status) {
            'concluido' => '#10B981', // Verde emerald
            'pre_concluido' => '#F59E0B', // Âmbar
            'agendado' => '#3B82F6', // Azul blue
            default => '#6B7280' // Cinza
        };
        
        // Se houver múltiplos, todos ficam vermelhos
        $temConflito = $totalCards > 1;
        if ($temConflito) {
            $corStatus = '#EF4444'; // Vermelho
        }
        
        // Calcular largura baseada no número de cards
        $larguraCard = $temConflito ? (90 / $totalCards) : 90;
        
        return [
            'corStatus' => $corStatus,
            'alturaCard' => $alturaCard,
            'larguraCard' => $larguraCard,
            'temConflito' => $temConflito,
            'duracao' => $duracao
        ];
    }
}
