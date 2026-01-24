@extends('layouts.app')

@section('title', 'Agenda')

@section('content')
<div class="max-w-full mx-auto sm:px-6 lg:px-8">
    <!-- Header com Navegação e Filtros -->
    <div class="shadow-lg mb-4 sm:mb-6 rounded-lg site-header" style="background: linear-gradient(90deg, var(--brand-primary), var(--brand-secondary)); color: var(--brand-header-text);">
        <div class="p-4 sm:p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <!-- Navegação de Data -->
                <div class="flex items-center gap-3 flex-wrap">
                    <a href="{{ route('agendamentos.agenda', ['data' => \Carbon\Carbon::parse($data)->subDay()->format('Y-m-d'), 'profissional_id' => $profissionalId]) }}" 
                       class="p-2 rounded-lg transition-colors shadow-sm" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.06); color: var(--brand-header-text);">
                        <svg class="w-5 h-5 text-vm-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <a href="{{ route('agendamentos.agenda', ['data' => today()->format('Y-m-d'), 'profissional_id' => $profissionalId]) }}" 
                       class="px-4 py-2 rounded-lg font-bold transition-colors shadow-sm" style="background: rgba(255,255,255,0.08); color: var(--brand-header-text); border: 1px solid rgba(255,255,255,0.06);">
                        Hoje
                    </a>
                    <a href="{{ route('agendamentos.agenda', ['data' => \Carbon\Carbon::parse($data)->addDay()->format('Y-m-d'), 'profissional_id' => $profissionalId]) }}" 
                       class="p-2 rounded-lg transition-colors shadow-sm" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.06); color: var(--brand-header-text);">
                        <svg class="w-5 h-5 text-vm-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                    <div class="px-4 py-2 rounded-lg" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.04);">
                        <input type="date" 
                            value="{{ $data }}" 
                            onchange="window.location.href='{{ route('agendamentos.agenda') }}?data=' + this.value + '&profissional_id={{ $profissionalId }}'"
                            class="border-0 focus:ring-0 font-bold text-sm" style="background: transparent; color: var(--brand-header-text);">
                    </div>
                    <div class="px-4 py-2 rounded-lg" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.04);">
                        <span class="font-bold text-lg" style="color: var(--brand-header-text);">
                            {{ \Carbon\Carbon::parse($data)->locale('pt_BR')->translatedFormat('d M Y - l') }}
                        </span>
                    </div>
                </div>

                <!-- Filtros e Ações -->
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
                    @can('isProprietaria')
                    <form method="GET" action="{{ route('agendamentos.agenda') }}" class="flex gap-2">
                        <input type="hidden" name="data" value="{{ $data }}">
                        <select name="profissional_id" 
                                onchange="this.form.submit()"
                                class="rounded-lg border-2 border-white/50 bg-white text-gray-900 font-semibold shadow-md px-3 py-2 focus:ring-2 focus:ring-white focus:border-white">
                            <option value="">Todos os Profissionais</option>
                            @foreach($profissionais as $prof)
                                <option value="{{ $prof->id }}" {{ $profissionalId == $prof->id ? 'selected' : '' }}>
                                    {{ $prof->nome }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                    @endcan
                    
                    <a href="{{ route('agendamentos.create') }}" 
                       class="px-5 py-2 rounded-lg font-bold flex items-center gap-2 transition-all" style="background: var(--brand-secondary); color: var(--brand-on-secondary); box-shadow: 0 6px 18px rgba(0,0,0,0.12);">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                        Agendar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Grade de Agenda -->
    <div class="bg-brand-surface rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr style="background: var(--brand-surface); border-bottom: 1px solid var(--brand-border);">
                        <th class="sticky left-0 z-20 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider border-r" style="min-width:80px; border-right:1px solid var(--brand-border); color: var(--text-light);">
                            Horário
                        </th>
                        @php
                            $solo = \App\Models\Setting::get('site.solo_mode');
                            if ($solo) {
                                $profissionaisParaExibir = $profissionais->slice(0,1);
                            } else {
                                $profissionaisParaExibir = $profissionalId 
                                    ? $profissionais->where('id', $profissionalId) 
                                    : $profissionais;
                            }
                        @endphp
                        @foreach($profissionaisParaExibir as $prof)
                            <th class="px-4 py-3 text-center border-r min-w-[200px]" style="border-right:1px solid var(--brand-border); color: var(--text-light);">
                                <div class="flex flex-col items-center gap-2">
                                    <x-avatar 
                                        :src="$prof->avatar_url" 
                                        :name="$prof->nome" 
                                        size="md" />
                                    <span class="text-sm font-semibold" style="color: var(--text-light);">{{ $prof->nome }}</span>
                                </div>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @php
                        $horarioInicial = \App\Models\Setting::get('agenda.horario_inicial', '08:00');
                        $horarioFinal = \App\Models\Setting::get('agenda.horario_final', '20:00');
                        $duracaoAtendimento = \App\Models\Setting::get('agenda.duracao_atendimento', 50);
                        $intervaloAtendimento = \App\Models\Setting::get('agenda.intervalo_atendimento', 10);
                        $cicloTotal = $duracaoAtendimento + $intervaloAtendimento;
                        
                        // Gerar horários
                        $todosHorarios = [];
                        $horaAtual = \Carbon\Carbon::createFromFormat('H:i', $horarioInicial);
                        $horaFimLimite = \Carbon\Carbon::createFromFormat('H:i', $horarioFinal);
                        
                        while ($horaAtual->lte($horaFimLimite)) {
                            $todosHorarios[] = $horaAtual->format('H:i');
                            $horaAtual->addMinutes($cicloTotal);
                        }
                        
                        // Agrupar agendamentos por profissional
                        $agendamentosPorProf = [];
                        foreach ($agendamentos as $ag) {
                            $profId = $ag->profissional_id;
                            if (!isset($agendamentosPorProf[$profId])) {
                                $agendamentosPorProf[$profId] = [];
                            }
                            $agendamentosPorProf[$profId][] = $ag;
                        }
                    @endphp
                    
                    @foreach($todosHorarios as $horario)
                        @php
                            $ehHoraCheia = \Carbon\Carbon::createFromFormat('H:i', $horario)->minute == 0;
                            $alturaLinha = $ehHoraCheia ? 35 : 25;
                        @endphp
                        <tr class="transition-colors" style="border-bottom: {{ $ehHoraCheia ? '1px solid var(--brand-border)' : '1px dashed rgba(128,128,128,0.2)' }}; background: {{ $ehHoraCheia ? 'var(--brand-surface)' : 'rgba(248,249,250,0.5)' }};">
                            <td class="sticky left-0 z-10 px-4 py-1 text-sm font-semibold border-r" style="border-right:1px solid var(--brand-border); color: var(--text-light); font-weight: {{ $ehHoraCheia ? '600' : '400' }}; font-size: {{ $ehHoraCheia ? '14px' : '12px' }};">
                                {{ $horario }}
                            </td>
                            @foreach($profissionaisParaExibir as $prof)
                                <td class="px-2 py-1 border-r relative" style="height: {{ $alturaLinha }}px; border-right:1px solid var(--brand-border); background: transparent;">
                                    @php
                                        // Encontrar agendamentos que começam neste horário
                                        $agendamentosNoHorario = collect($agendamentosPorProf[$prof->id] ?? [])
                                            ->filter(function($ag) use ($horario, $cicloTotal) {
                                                $horaAgendamento = $ag->data_hora->format('H:i');
                                                $horaAgendamentoCarbon = \Carbon\Carbon::createFromFormat('H:i', $horaAgendamento);
                                                $horarioCarbon = \Carbon\Carbon::createFromFormat('H:i', $horario);
                                                $horarioFimCarbon = $horarioCarbon->copy()->addMinutes($cicloTotal);
                                                
                                                return $horaAgendamentoCarbon >= $horarioCarbon && $horaAgendamentoCarbon < $horarioFimCarbon;
                                            });
                                    @endphp
                                    
                                    @if($agendamentosNoHorario->count() > 0)
                                        @php
                                            $totalCards = $agendamentosNoHorario->count();
                                            $temConflito = $totalCards > 1;
                                        @endphp
                                        
                                        <div class="flex gap-1 p-1" style="height: auto; align-items: flex-start;">
                                            @foreach($agendamentosNoHorario as $index => $agendamento)
                                                @php
                                                    $duracao = $agendamento->servico ? $agendamento->servico->duracao_minutos : 30;
                                                    $alturaCard = max(60, $duracao);
                                                    
                                                    // Cor baseada no status
                                                    $corStatus = match($agendamento->status) {
                                                        'concluido' => '#10B981',
                                                        'pre_concluido' => '#F59E0B',
                                                        'agendado' => '#3B82F6',
                                                        default => '#6B7280'
                                                    };
                                                    
                                                    // Se houver múltiplos, todos ficam vermelhos
                                                    if ($temConflito) {
                                                        $corStatus = '#DC2626';
                                                    }
                                                    
                                                    // Calcular largura baseada no número de cards
                                                    $larguraCard = $temConflito ? (90 / $totalCards) : 90;
                                                @endphp
                                                
                                                <div class="rounded-lg shadow-sm p-2 overflow-hidden transition hover:scale-105 cursor-pointer"
                                                     style="background: {{ $corStatus }}; color: white; min-height: {{ $alturaCard }}px; width: {{ $larguraCard }}%; border-left: 3px solid rgba(0,0,0,0.2); flex-shrink: 0;"
                                                     onclick="window.location.href='{{ route('agendamentos.edit', $agendamento) }}'">
                                                    <div class="flex flex-col justify-between text-xs">
                                                        @if($temConflito)
                                                            <div class="font-bold mb-1">⚠️</div>
                                                        @endif
                                                        <div>
                                                            <div class="font-bold truncate">{{ $agendamento->nome_cliente }}</div>
                                                            @if($agendamento->servico)
                                                                <div class="opacity-90 truncate">{{ $agendamento->servico->nome }}</div>
                                                            @endif
                                                        </div>
                                                        <div class="flex items-center justify-between mt-1">
                                                            <span class="font-medium">{{ $agendamento->data_hora->format('H:i') }}</span>
                                                            <span class="opacity-75">{{ $duracao }}min</span>
                                                        </div>
                                                        <div class="flex gap-1 mt-2">
                                                            <button onclick="event.stopPropagation(); window.location.href='{{ route('agendamentos.edit', $agendamento) }}'" 
                                                                    class="flex-1 text-xs px-1 py-1 rounded transition-colors bg-white/20 hover:bg-white/30"
                                                                    title="Editar">✏️</button>
                                                            @if($agendamento->status == 'agendado')
                                                                <button onclick="event.stopPropagation(); window.location.href='{{ route('agendamentos.concluir', $agendamento) }}'" 
                                                                        class="flex-1 text-xs px-1 py-1 rounded transition-colors bg-green-500/30 hover:bg-green-500/40"
                                                                        title="Concluir">✅</button>
                                                            @endif
                                                            <button onclick="event.stopPropagation(); removerAgendamento({{ $agendamento->id }}, event)" 
                                                                    class="flex-1 text-xs px-1 py-1 rounded transition-colors bg-red-500/30 hover:bg-red-500/40"
                                                                    title="Remover">🗑️</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <!-- Slot disponível -->
                                        <div class="absolute inset-1 border-2 border-dashed border-gray-300 rounded flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity cursor-pointer" 
                                             onclick="window.location.href='{{ route('agendamentos.create') }}?data={{ $data }}&profissional_id={{ $prof->id }}&horario={{ $horario }}'"
                                             title="Clique para agendar">
                                            <span class="text-xs text-gray-500">+</span>
                                        </div>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Legenda -->
    <div class="mt-4 rounded-lg p-4" style="background: var(--brand-surface); border: 1px solid var(--brand-border);">
        <div class="flex flex-wrap items-center gap-4">
            <span class="text-sm font-semibold" style="color: var(--text-light);">Legenda:</span>
            <div class="flex items-center gap-2">
                <div class="w-4 h-4" style="background: #3B82F6; border-radius:6px;"></div>
                <span class="text-sm" style="color: var(--text-light);">Agendado</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="w-4 h-4" style="background: #F59E0B; border-radius:6px;"></div>
                <span class="text-sm" style="color: var(--text-light);">Pré-Concluído</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="w-4 h-4" style="background: #10B981; border-radius:6px;"></div>
                <span class="text-sm" style="color: var(--text-light);">Concluído</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="w-4 h-4" style="background: #DC2626; border-radius:6px;"></div>
                <span class="text-sm" style="color: var(--text-light);">Conflito</span>
            </div>
        </div>
    </div>
</div>

<script>
function removerAgendamento(id, event) {
    event.stopPropagation();
    if(confirm('Tem certeza que deseja remover permanentemente este agendamento?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/agendamentos/' + id + '/deletar';
        const csrfToken = document.querySelector('meta[name=csrf-token]').getAttribute('content');
        form.innerHTML = '<input type=hidden name=_method value=DELETE><input type=hidden name=_token value=' + csrfToken + '>';
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection
