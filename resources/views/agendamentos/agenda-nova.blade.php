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
                            @foreach($gradeAgenda['profissionais'] as $prof)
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

    <!-- Grade de Agenda Profissional -->
    <div class="bg-brand-surface rounded-lg shadow-lg overflow-hidden border border-brand-border">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr style="background: var(--brand-surface); border-bottom: 1px solid var(--brand-border);">
                        <th class="sticky left-0 z-20 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider border-r" style="min-width:80px; border-right:1px solid var(--brand-border); color: var(--text-light);">
                            Horário
                        </th>
                        @foreach($gradeAgenda['profissionais'] as $prof)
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
                    @foreach($gradeAgenda['grade'] as $linha)
                        <tr class="border-b hover:bg-gray-50 transition-colors">
                            <td class="sticky left-0 z-10 px-4 py-3 text-sm font-medium border-r bg-white" style="border-right:1px solid var(--brand-border);">
                                {{ $linha['horario']['hora'] }}
                            </td>
                            @foreach($linha['profissionais'] as $profId => $dadosProf)
                                <td class="px-2 py-2 border-r relative" style="border-right:1px solid var(--brand-border); min-height: 60px;">
                                    @if($dadosProf['tem_agendamento'])
                                        @foreach($dadosProf['agendamentos'] as $agendamento)
                                            <div class="mb-2 p-2 rounded-lg shadow-md cursor-pointer transition-all hover:shadow-lg hover:scale-[1.02]"
                                                 style="background: linear-gradient(135deg, #3B82F6 0%, #2563EB 100%); color: white;"
                                                 onclick="window.location.href='{{ route('agendamentos.edit', $agendamento) }}'">
                                                
                                                <div class="flex items-center justify-between mb-1">
                                                    <div class="flex items-center gap-1">
                                                        <div class="w-2 h-2 bg-white rounded-full"></div>
                                                        <span class="text-xs font-semibold">{{ $agendamento->nome_cliente }}</span>
                                                    </div>
                                                    <span class="text-xs opacity-75">{{ $agendamento->data_hora->format('H:i') }}</span>
                                                </div>
                                                
                                                @if($agendamento->servico)
                                                    <div class="text-xs opacity-90 truncate">{{ $agendamento->servico->nome }}</div>
                                                @endif
                                                
                                                <div class="flex items-center justify-between mt-2">
                                                    <span class="text-xs bg-white/20 px-2 py-1 rounded-full">
                                                        {{ $agendamento->servico ? $agendamento->servico->duracao_minutos : 30 }}min
                                                    </span>
                                                    
                                                    <div class="flex gap-1">
                                                        @if($agendamento->status == 'agendado')
                                                            <button onclick="event.stopPropagation(); window.location.href='{{ route('agendamentos.concluir', $agendamento) }}'" 
                                                                    class="w-6 h-6 bg-green-500/90 hover:bg-green-500 text-white rounded flex items-center justify-center transition-colors"
                                                                    title="Concluir">
                                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                                </svg>
                                                            </button>
                                                        @endif
                                                        <button onclick="event.stopPropagation(); removerAgendamento({{ $agendamento->id }}, event)" 
                                                                class="w-6 h-6 bg-red-500/90 hover:bg-red-500 text-white rounded flex items-center justify-center transition-colors"
                                                                title="Remover">
                                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <!-- Slot disponível -->
                                        <div class="h-full flex items-center justify-center">
                                            <a href="{{ route('agendamentos.create') }}?data={{ $data }}&profissional_id={{ $profId }}&horario={{ $linha['horario']['hora'] }}" 
                                               class="w-full h-full flex items-center justify-center border-2 border-dashed border-gray-300 rounded-lg hover:border-brand-primary hover:bg-brand-primary/5 transition-all group"
                                               title="Clique para agendar">
                                                <div class="text-gray-400 group-hover:text-brand-primary transition-colors">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                                    </svg>
                                                </div>
                                            </a>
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
</div>

<script>
function removerAgendamento(id, event) {
    if (confirm('Tem certeza que deseja remover este agendamento?')) {
        event.stopPropagation();
        window.location.href = `/agendamentos/${id}/delete`;
    }
}
</script>
@endsection
