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
    <div class="bg-brand-surface rounded-lg shadow-lg overflow-hidden border border-brand-border">
        <!-- Stats Bar -->
        <div class="bg-gradient-to-r from-brand-primary/10 to-brand-secondary/10 px-4 py-3 border-b border-brand-border">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-blue-500"></div>
                        <span class="text-sm font-medium text-brand-muted">{{ $agendamentos->where('status', 'agendado')->count() }} Agendados</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-amber-500"></div>
                        <span class="text-sm font-medium text-brand-muted">{{ $agendamentos->where('status', 'pre_concluido')->count() }} Pré-Concluídos</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-green-500"></div>
                        <span class="text-sm font-medium text-brand-muted">{{ $agendamentos->where('status', 'concluido')->count() }} Concluídos</span>
                    </div>
                </div>
                <div class="text-sm text-brand-muted">
                    <span class="font-medium">{{ \Carbon\Carbon::parse($data)->locale('pt_BR')->translatedFormat('l') }}</span>
                </div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr style="background: var(--brand-surface); border-bottom: 1px solid var(--brand-border);">
                        <th class="sticky left-0 z-20 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider border-r" style="min-width:80px; border-right:1px solid var(--brand-border); color: var(--text-light);">
                            Horário
                        </th>
                        @php
                            $profissionaisParaExibir = $agendaService->filtrarProfissionaisParaExibir($profissionais, $profissionalId);
                            $todosHorarios = $agendaService->gerarHorariosAgenda();
                            $agendamentosPorProf = $agendaService->agruparAgendamentosPorProfissional($agendamentos);
                            
                            // Pré-calcular agendamentos por profissional para cada horário
                            $agendamentosPorHorarioProf = [];
                            foreach($profissionaisParaExibir as $prof) {
                                foreach($todosHorarios as $horario) {
                                    $agendamentosPorHorarioProf[$prof->id][$horario['hora']] = $agendaService->encontrarAgendamentosNoHorario($agendamentosPorProf, $prof->id, $horario['hora'], 15);
                                }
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
                    @foreach($todosHorarios as $horarioInfo)
                        @php
                            // Verificar se há algum agendamento neste horário em qualquer profissional
                            $temAgendamentoNoHorario = false;
                            $corDoHorario = '';
                            foreach($profissionaisParaExibir as $prof) {
                                $agendamentosNoHorario = $agendaService->encontrarAgendamentosNoHorario($agendamentosPorProf, $prof->id, $horarioInfo['hora'], 15);
                                if($agendamentosNoHorario->count() > 0) {
                                    $temAgendamentoNoHorario = true;
                                    $primeiroAgendamento = $agendamentosNoHorario->first();
                                    $estiloPrimeiro = $agendaService->calcularEstiloAgendamento($primeiroAgendamento, 1);
                                    $corDoHorario = $estiloPrimeiro['corStatus'];
                                    break;
                                }
                            }
                            
                            // Calcular altura dinâmica para a célula do horário baseada nos agendamentos
                            $alturaHorario = $horarioInfo['alturaLinha'];
                            $temCorHorario = false;
                            $corHorarioCelula = '';
                            
                            foreach($profissionaisParaExibir as $prof) {
                                $agendamentosNoHorario = $agendaService->encontrarAgendamentosNoHorario($agendamentosPorProf, $prof->id, $horarioInfo['hora'], 15);
                                if($agendamentosNoHorario->count() > 0) {
                                    $temCorHorario = true;
                                    $primeiroAgendamento = $agendamentosNoHorario->first();
                                    $estiloHorario = $agendaService->calcularEstiloAgendamento($primeiroAgendamento, 1);
                                    $corHorarioCelula = $estiloHorario['corStatus'];
                                    // Usar a altura do agendamento para a célula do horário
                                    $alturaHorario = $estiloHorario['alturaCard'];
                                    break;
                                }
                            }
                        @endphp
                        @php
                            $borderStyle = $horarioInfo['ehHoraCheia'] ? '2px solid var(--brand-primary)' : 
                                         ($horarioInfo['ehMeiaHora'] ? '1px solid var(--brand-secondary)' : 
                                         ($horarioInfo['ehQuartoHora'] ? '1px dashed rgba(200,200,200,0.3)' : '1px solid rgba(200,200,200,0.2)'));
                            $bgStyle = $horarioInfo['ehHoraCheia'] ? 'var(--brand-surface)' : 'rgba(248,249,250,0.5)';
                            $fontStyle = $horarioInfo['ehHoraCheia'] ? '600' : '400';
                            $fontSize = $horarioInfo['ehHoraCheia'] ? '14px' : '12px';
                        @endphp
                        <tr class="transition-colors" style="border-bottom: {{ $borderStyle }}; background: {{ $bgStyle }};">
                            <td class="sticky left-0 z-10 px-4 py-1 text-sm font-semibold border-r" style="border-right:1px solid var(--brand-border); color: {{ $temCorHorario ? 'white' : 'var(--text-light)' }}; font-weight: {{ $fontStyle }}; font-size: {{ $fontSize }}; height: {{ $alturaHorario }}px; @if($temCorHorario) background: {{ $corHorarioCelula }} @endif">
                                {{ $horarioInfo['hora'] }}
                            </td>
                            @foreach($profissionaisParaExibir as $prof)
                                @php
                                    $agendamentosNoHorario = $agendamentosPorHorarioProf[$prof->id][$horarioInfo['hora']] ?? collect([]);
                                    $temCorFundo = $agendamentosNoHorario->count() > 0;
                                    $corCelula = '';
                                    if($temCorFundo) {
                                        $primeiroAgendamento = $agendamentosNoHorario->first();
                                        $estiloCelula = $agendaService->calcularEstiloAgendamento($primeiroAgendamento, 1);
                                        $corCelula = $estiloCelula['corStatus'];
                                    }
                                @endphp
                                <td class="px-2 py-1 border-r relative" style="height: {{ $horarioInfo['alturaLinha'] }}px; border-right:1px solid var(--brand-border); @if($horarioInfo['ehQuartoHora']) opacity: 0.7; @endif">
                                    
                                    @if($agendamentosNoHorario->count() > 0)
                                        @php
                                            $totalCards = $agendamentosNoHorario->count();
                                            $temConflito = $totalCards > 1;
                                        @endphp
                                        
                                        <!-- Container relativo para posicionamento absoluto dos agendamentos -->
                                        <div class="relative" style="height: 100%; width: 100%;">
                                            @foreach($agendamentosNoHorario as $index => $agendamento)
                                                @php
                                                    $estilo = $agendaService->calcularEstiloAgendamento($agendamento, $totalCards);
                                                    $posicionamento = $agendaService->calcularPosicionamentoAgendamento($agendamento, $horarioInfo['hora'], $horarioInfo['alturaLinha']);
                                                    
                                                    // Não exibir se o tipo for 'nao_exibir'
                                                    if ($posicionamento['tipo_exibicao'] === 'nao_exibir') {
                                                        continue;
                                                    }
                                                    
                                                    // Ajustar opacidade para horários de 15 minutos
                                                    $opacidadeCard = $horarioInfo['ehQuartoHora'] ? '0.9' : '1';
                                                @endphp
                                                
                                                <!-- Mostrar agendamento contínuo -->
                                                <div class="absolute rounded-xl shadow-lg overflow-hidden transition-all duration-300 cursor-pointer group hover:shadow-xl hover:scale-[1.02]"
                                                     style="background: linear-gradient(135deg, {{ $estilo['corStatus'] }} 0%, {{ $estilo['corStatus'] }}dd 100%); 
                                                            color: white; 
                                                            top: {{ $posicionamento['posicao_top'] }}px; 
                                                            height: {{ $posicionamento['altura_visual'] }}px; 
                                                            width: {{ $estilo['larguraCard'] }}%; 
                                                            left: {{ ($index * (100 / $totalCards)) }}%; 
                                                            z-index: 10;
                                                            opacity: {{ $opacidadeCard }};
                                                            backdrop-filter: blur(10px);
                                                            border: 1px solid rgba(255,255,255,0.1);"
                                                     onclick="window.location.href='{{ route('agendamentos.edit', $agendamento) }}'">
                                                    
                                                    <!-- Header do agendamento -->
                                                    <div class="flex items-center justify-between px-3 py-2 bg-gradient-to-r from-black/10 to-transparent">
                                                        <!-- Indicador de continuação ou início -->
                                                        @if($posicionamento['tipo_exibicao'] === 'continuacao')
                                                            <div class="flex items-center gap-1 text-xs font-medium">
                                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.293l-3-3a1 1 0 00-1.414 1.414L10.586 9.5H7a1 1 0 100 2h3.586l-1.293 1.293a1 1 0 101.414 1.414l3-3a1 1 0 000-1.414z" clip-rule="evenodd"/>
                                                                </svg>
                                                                <span>Continua</span>
                                                            </div>
                                                        @else
                                                            <div class="text-xs font-medium opacity-90">
                                                                {{ $posicionamento['duracao'] }}min
                                                            </div>
                                                        @endif
                                                        
                                                        <!-- Status indicator -->
                                                        <div class="flex items-center gap-1">
                                                            @if($agendamento->status == 'concluido')
                                                                <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                                                            @elseif($agendamento->status == 'pre_concluido')
                                                                <div class="w-2 h-2 bg-amber-400 rounded-full animate-pulse"></div>
                                                            @else
                                                                <div class="w-2 h-2 bg-blue-400 rounded-full"></div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Conteúdo principal -->
                                                    <div class="px-3 pb-3">
                                                        <div class="flex flex-col gap-1">
                                                            <!-- Nome do cliente (só no início) -->
                                                            @if($posicionamento['tipo_exibicao'] === 'inicio')
                                                                <div class="font-semibold text-sm leading-tight truncate group-hover:text-white/90 transition-colors">
                                                                    {{ $agendamento->nome_cliente }}
                                                                </div>
                                                                
                                                                <!-- Serviço (só no início e se tiver espaço) -->
                                                                @if($agendamento->servico && $posicionamento['altura_visual'] > 50)
                                                                    <div class="text-xs opacity-90 truncate flex items-center gap-1">
                                                                        <svg class="w-3 h-3 opacity-70" fill="currentColor" viewBox="0 0 20 20">
                                                                            <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                                                                        </svg>
                                                                        {{ $agendamento->servico->nome }}
                                                                    </div>
                                                                @endif
                                                            @endif
                                                            
                                                            <!-- Horário e duração -->
                                                            <div class="flex items-center justify-between mt-2">
                                                                <div class="flex items-center gap-1 text-xs font-medium bg-white/20 px-2 py-1 rounded-full">
                                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                                    </svg>
                                                                    <span>{{ $posicionamento['hora_inicio'] }}</span>
                                                                    @if($posicionamento['ultrapassa_bloco'])
                                                                        <span>→ {{ $posicionamento['hora_fim'] }}</span>
                                                                    @endif
                                                                </div>
                                                                
                                                                <!-- Indicador de duração total -->
                                                                @if($posicionamento['tipo_exibicao'] === 'inicio')
                                                                    <div class="text-xs font-bold bg-white/30 px-2 py-0.5 rounded-full">
                                                                        {{ $posicionamento['duracao'] }}min
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Actions overlay -->
                                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-center gap-2 pb-2">
                                                        <button onclick="event.stopPropagation(); window.location.href='{{ route('agendamentos.edit', $agendamento) }}'" 
                                                                class="w-8 h-8 bg-white/90 hover:bg-white text-gray-800 rounded-lg flex items-center justify-center transition-all duration-200 hover:scale-110 shadow-lg"
                                                                title="Editar">
                                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                                            </svg>
                                                        </button>
                                                        
                                                        @if($agendamento->status == 'agendado')
                                                            <button onclick="event.stopPropagation(); window.location.href='{{ route('agendamentos.concluir', $agendamento) }}'" 
                                                                    class="w-8 h-8 bg-green-500/90 hover:bg-green-500 text-white rounded-lg flex items-center justify-center transition-all duration-200 hover:scale-110 shadow-lg"
                                                                    title="Concluir">
                                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                                </svg>
                                                            </button>
                                                        @endif
                                                        
                                                        <button onclick="event.stopPropagation(); removerAgendamento({{ $agendamento->id }}, event)" 
                                                                class="w-8 h-8 bg-red-500/90 hover:bg-red-500 text-white rounded-lg flex items-center justify-center transition-all duration-200 hover:scale-110 shadow-lg"
                                                                title="Remover">
                                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <!-- Slot disponível -->
                                        <div class="absolute inset-1 border-2 border-dashed border-gray-300/50 rounded-xl flex flex-col items-center justify-center opacity-0 hover:opacity-100 transition-all duration-300 cursor-pointer group hover:border-brand-primary hover:bg-brand-primary/5"
                                             onclick="window.location.href='{{ route('agendamentos.create') }}?data={{ $data }}&profissional_id={{ $prof->id }}&horario={{ $horarioInfo['hora'] }}'"
                                             title="Clique para agendar">
                                            <div class="w-8 h-8 bg-brand-primary/20 rounded-full flex items-center justify-center group-hover:bg-brand-primary/30 transition-colors">
                                                <svg class="w-4 h-4 text-brand-primary group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
                                                </svg>
                                            </div>
                                            <span class="text-xs text-gray-500 mt-1 group-hover:text-brand-primary font-medium">Agendar</span>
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
    <div class="mt-6 rounded-xl p-4 bg-gradient-to-r from-brand-surface to-brand-primary/5 border border-brand-border/50 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-4">
                <span class="text-sm font-semibold text-brand-primary">Legenda:</span>
                <div class="flex items-center gap-2">
                    <div class="w-4 h-4 rounded-lg shadow-sm" style="background: #3B82F6;"></div>
                    <span class="text-sm text-brand-muted">Agendado</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-4 h-4 rounded-lg shadow-sm" style="background: #F59E0B;"></div>
                    <span class="text-sm text-brand-muted">Pré-Concluído</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-4 h-4 rounded-lg shadow-sm" style="background: #10B981;"></div>
                    <span class="text-sm text-brand-muted">Concluído</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-4 h-4 rounded-lg shadow-sm" style="background: #DC2626;"></div>
                    <span class="text-sm text-brand-muted">Conflito</span>
                </div>
                <div class="flex items-center gap-2 text-xs text-brand-muted border-l pl-4">
                    <span>• Cards ocupam o tempo exato do serviço</span>
                    <span>• Altura proporcional à duração</span>
                </div>
            </div>
            <div class="text-xs text-brand-muted">
                Última atualização: {{ now()->format('H:i:s') }}
            </div>
        </div>
    </div>
</div>

<!-- Enhanced JavaScript -->
<script>
// Auto-refresh a cada 30 segundos
setInterval(() => {
    const currentUrl = new URL(window.location);
    window.location.href = currentUrl.toString();
}, 30000);

// Keyboard shortcuts
document.addEventListener('keydown', (e) => {
    if (e.key === 'n' && e.ctrlKey) {
        e.preventDefault();
        window.location.href = '{{ route('agendamentos.create') }}';
    }
    if (e.key === 'ArrowLeft' && e.altKey) {
        e.preventDefault();
        window.location.href = '{{ route('agendamentos.agenda', ['data' => \Carbon\Carbon::parse($data)->subDay()->format('Y-m-d'), 'profissional_id' => $profissionalId]) }}';
    }
    if (e.key === 'ArrowRight' && e.altKey) {
        e.preventDefault();
        window.location.href = '{{ route('agendamentos.agenda', ['data' => \Carbon\Carbon::parse($data)->addDay()->format('Y-m-d'), 'profissional_id' => $profissionalId]) }}';
    }
});

// Smooth scroll animation
document.addEventListener('DOMContentLoaded', () => {
    const agendaTable = document.querySelector('.overflow-x-auto');
    if (agendaTable) {
        agendaTable.style.scrollBehavior = 'smooth';
    }
});

function removerAgendamento(id, event) {
    event.stopPropagation();
    if(confirm('Tem certeza que deseja remover permanentemente este agendamento?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/agendamentos/' + id + '/deletar';
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        
        const tokenInput = document.createElement('input');
        tokenInput.type = 'hidden';
        tokenInput.name = '_token';
        tokenInput.value = document.querySelector('meta[name=csrf-token]').getAttribute('content');
        
        form.appendChild(methodInput);
        form.appendChild(tokenInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection
