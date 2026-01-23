@extends('layouts.app')

@section('title', 'Agenda - Admin')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Agenda (Admin)</h1>
    
    <!-- Configuração de Horários Automáticos -->
    <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
        <h3 class="text-lg font-semibold mb-3 text-blue-800">⚙️ Configuração de Horários Automáticos</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Horário Inicial</label>
                <input type="time" id="horario-inicial" value="08:00" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Horário Final</label>
                <input type="time" id="horario-final" value="20:00" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Duração Atendimento</label>
                <div class="flex items-center gap-2">
                    <input type="number" id="duracao-atendimento" value="50" min="15" max="180" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                    <span class="text-sm text-gray-600">min</span>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Intervalo</label>
                <div class="flex items-center gap-2">
                    <input type="number" id="intervalo-atendimento" value="10" min="0" max="30" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                    <span class="text-sm text-gray-600">min</span>
                </div>
            </div>
        </div>
        
        <div class="mt-4 flex items-center justify-between">
            <div class="text-sm text-gray-600">
                <strong>Ciclo Total:</strong> <span id="ciclo-total">60</span> minutos | 
                <strong>Horários por dia:</strong> <span id="total-horarios">12</span>
            </div>
            
            <div class="flex gap-2">
                <button onclick="gerarHorarios()" 
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                    🔄 Gerar Horários
                </button>
                <button onclick="salvarConfiguracao()" 
                        class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors">
                    💾 Salvar Configuração
                </button>
            </div>
        </div>
        
        <!-- Preview dos Horários Gerados -->
        <div id="preview-horarios" class="mt-4 hidden">
            <h4 class="text-sm font-semibold mb-2 text-gray-700">Preview dos Horários:</h4>
            <div id="lista-horarios" class="flex flex-wrap gap-2"></div>
        </div>
    </div>
    
    <!-- Legenda de Cores por Duração -->
    <div class="mb-4 p-3 bg-gray-50 rounded-lg">
        <h3 class="text-sm font-semibold mb-2">Legenda de Cores (por duração):</h3>
        <div class="flex flex-wrap gap-3 text-xs">
            <div class="flex items-center gap-1">
                <div class="w-4 h-4 bg-blue-500 rounded"></div>
                <span>Até 30 min</span>
            </div>
            <div class="flex items-center gap-1">
                <div class="w-4 h-4 bg-purple-500 rounded"></div>
                <span>31-45 min</span>
            </div>
            <div class="flex items-center gap-1">
                <div class="w-4 h-4 bg-amber-500 rounded"></div>
                <span>46-60 min</span>
            </div>
            <div class="flex items-center gap-1">
                <div class="w-4 h-4 bg-red-600 rounded"></div>
                <span>Mais de 60 min</span>
            </div>
            <div class="flex items-center gap-1">
                <div class="w-4 h-4 bg-green-500 rounded"></div>
                <span>Concluído</span>
            </div>
            <div class="flex items-center gap-1">
                <div class="w-4 h-4 bg-red-500 rounded"></div>
                <span>Cancelado</span>
            </div>
        </div>
    </div>

    <!-- FullCalendar CSS/JS (v5 global build via CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/resource-timegrid.min.js"></script>

    <div id="calendar"></div>
</div>

<style>
    /* Ajustes visuais semelhantes ao mock */
    #calendar { max-width: 1200px; margin: 0 auto; }
    .fc-resource { display:flex; align-items:center; gap:8px }
    .fc-resource img { width:28px; height:28px; border-radius:50%; object-fit:cover }
</style>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        plugins: [ 'resourceTimeGrid' ],
        initialView: 'resourceTimeGridDay',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'resourceTimeGridDay,resourceTimeGridWeek'
        },
        slotMinTime: '08:00:00',
        slotMaxTime: '20:00:00',
        resources: function(fetchInfo, successCallback, failureCallback) {
            fetch('/admin/agenda/events?resources=1&start=' + fetchInfo.startStr + '&end=' + fetchInfo.endStr)
                .then(r => r.json())
                .then(data => successCallback(data.resources))
                .catch(err => failureCallback(err));
        },
        events: function(fetchInfo, successCallback, failureCallback) {
            fetch('/admin/agenda/events?start=' + fetchInfo.startStr + '&end=' + fetchInfo.endStr)
                .then(r => r.json())
                .then(data => successCallback(data.events))
                .catch(err => failureCallback(err));
        },
        resourceLabelContent: function(arg) {
            var html = '';
            if (arg.resource.extendedProps && arg.resource.extendedProps.avatar) {
                html += '<img src="' + arg.resource.extendedProps.avatar + '"/> ';
            }
            html += '<strong>' + arg.resource.title + '</strong>';
            return { html: html };
        },
        eventTimeFormat: { hour: '2-digit', minute: '2-digit', hour12: false },
        height: 'auto',
        nowIndicator: true,
        selectable: false,
        editable: false,
        eventDidMount: function(info) {
            // Tooltip melhorado com duração e status
            var duracao = info.event.extendedProps.duracao_text || '';
            var status = info.event.extendedProps.status || '';
            var observacoes = info.event.extendedProps.observacoes || '';
            
            var tooltipText = info.event.title;
            if (duracao) tooltipText += '\n⏱️ Duração: ' + duracao;
            if (status) tooltipText += '\n📋 Status: ' + status;
            if (observacoes) tooltipText += '\n📝 ' + observacoes;
            
            info.el.title = tooltipText;
            
            // Adicionar indicador visual de duração
            if (info.event.extendedProps.duracao > 60) {
                info.el.style.borderLeft = '4px solid #DC2626';
            } else if (info.event.extendedProps.duracao > 45) {
                info.el.style.borderLeft = '4px solid #F59E0B';
            } else if (info.event.extendedProps.duracao > 30) {
                info.el.style.borderLeft = '4px solid #8B5CF6';
            }
        }
    });

    calendar.render();
});

// Sistema de Geração Automática de Horários
function atualizarCalculos() {
    const duracao = parseInt(document.getElementById('duracao-atendimento').value) || 50;
    const intervalo = parseInt(document.getElementById('intervalo-atendimento').value) || 10;
    const cicloTotal = duracao + intervalo;
    
    document.getElementById('ciclo-total').textContent = cicloTotal;
    
    // Calcular total de horários
    const horarioInicial = document.getElementById('horario-inicial').value;
    const horarioFinal = document.getElementById('horario-final').value;
    
    if (horarioInicial && horarioFinal) {
        const [horaIni, minIni] = horarioInicial.split(':').map(Number);
        const [horaFim, minFim] = horarioFinal.split(':').map(Number);
        
        const minutosIni = horaIni * 60 + minIni;
        const minutosFim = horaFim * 60 + minFim;
        const minutosTotal = minutosFim - minutosIni;
        
        const totalHorarios = Math.floor(minutosTotal / cicloTotal);
        document.getElementById('total-horarios').textContent = totalHorarios;
    }
}

function gerarHorarios() {
    const horarioInicial = document.getElementById('horario-inicial').value;
    const horarioFinal = document.getElementById('horario-final').value;
    const duracao = parseInt(document.getElementById('duracao-atendimento').value) || 50;
    const intervalo = parseInt(document.getElementById('intervalo-atendimento').value) || 10;
    const cicloTotal = duracao + intervalo;
    
    if (!horarioInicial || !horarioFinal) {
        alert('Por favor, preencha o horário inicial e final');
        return;
    }
    
    const [horaIni, minIni] = horarioInicial.split(':').map(Number);
    const [horaFim, minFim] = horarioFinal.split(':').map(Number);
    
    let minutosAtuais = horaIni * 60 + minIni;
    const minutosFim = horaFim * 60 + minFim;
    
    const horarios = [];
    
    while (minutosAtuais + duracao <= minutosFim) {
        const hora = Math.floor(minutosAtuais / 60);
        const minuto = minutosAtuais % 60;
        const horarioFormatado = `${hora.toString().padStart(2, '0')}:${minuto.toString().padStart(2, '0')}`;
        
        horarios.push(horarioFormatado);
        minutosAtuais += cicloTotal;
    }
    
    // Mostrar preview
    const previewDiv = document.getElementById('preview-horarios');
    const listaDiv = document.getElementById('lista-horarios');
    
    previewDiv.classList.remove('hidden');
    listaDiv.innerHTML = '';
    
    horarios.forEach(horario => {
        const span = document.createElement('span');
        span.className = 'px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium';
        span.textContent = horario;
        listaDiv.appendChild(span);
    });
    
    console.log('Horários gerados:', horarios);
    return horarios;
}

function salvarConfiguracao() {
    const config = {
        horario_inicial: document.getElementById('horario-inicial').value,
        horario_final: document.getElementById('horario-final').value,
        duracao_atendimento: parseInt(document.getElementById('duracao-atendimento').value),
        intervalo_atendimento: parseInt(document.getElementById('intervalo-atendimento').value),
        ciclo_total: parseInt(document.getElementById('ciclo-total').textContent)
    };
    
    // Salvar via AJAX
    fetch('/admin/agenda/configuracao', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(config)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Configuração salva com sucesso!');
            // Recarregar calendar com novos horários
            calendar.refetchEvents();
        } else {
            alert('Erro ao salvar configuração: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao salvar configuração');
    });
}

// Event listeners para atualizar cálculos em tempo real
document.getElementById('duracao-atendimento').addEventListener('input', atualizarCalculos);
document.getElementById('intervalo-atendimento').addEventListener('input', atualizarCalculos);
document.getElementById('horario-inicial').addEventListener('change', atualizarCalculos);
document.getElementById('horario-final').addEventListener('change', atualizarCalculos);

// Inicializar cálculos
document.addEventListener('DOMContentLoaded', function() {
    atualizarCalculos();
});
</script>
@endpush

@endsection
