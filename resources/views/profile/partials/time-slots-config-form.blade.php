<!-- Configuração de Horários Automáticos -->
<div class="space-y-4">
    <div class="grid grid-cols-1 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Horário Inicial</label>
            <input type="time" id="horario-inicial" name="horario_inicial" value="{{ \App\Models\Setting::get('agenda.horario_inicial', '08:00') }}" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Horário Final</label>
            <input type="time" id="horario-final" name="horario_final" value="{{ \App\Models\Setting::get('agenda.horario_final', '20:00') }}" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Duração Atendimento</label>
            <div class="flex items-center gap-2">
                <input type="number" id="duracao-atendimento" name="duracao_atendimento" 
                       value="{{ \App\Models\Setting::get('agenda.duracao_atendimento', 50) }}" 
                       min="15" max="180" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                <span class="text-sm text-gray-600">min</span>
            </div>
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Intervalo</label>
            <div class="flex items-center gap-2">
                <input type="number" id="intervalo-atendimento" name="intervalo_atendimento" 
                       value="{{ \App\Models\Setting::get('agenda.intervalo_atendimento', 10) }}" 
                       min="0" max="30" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                <span class="text-sm text-gray-600">min</span>
            </div>
        </div>
    </div>
    
    <div class="mt-4 p-3 bg-gray-50 rounded-lg">
        <div class="text-sm text-gray-600">
            <strong>Ciclo Total:</strong> <span id="ciclo-total">{{ \App\Models\Setting::get('agenda.duracao_atendimento', 50) + \App\Models\Setting::get('agenda.intervalo_atendimento', 10) }}</span> minutos | 
            <strong>Horários por dia:</strong> <span id="total-horarios">12</span>
        </div>
    </div>
    
    <div class="flex gap-2">
        <button type="button" onclick="gerarHorariosPreview()" 
                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors text-sm">
            🔄 Preview Horários
        </button>
        <button type="button" onclick="salvarConfiguracaoHorarios()" 
                class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors text-sm">
            💾 Salvar
        </button>
    </div>
    
    <!-- Preview dos Horários Gerados -->
    <div id="preview-horarios" class="mt-4 hidden">
        <h4 class="text-sm font-semibold mb-2 text-gray-700">Preview dos Horários:</h4>
        <div id="lista-horarios" class="flex flex-wrap gap-2"></div>
    </div>
</div>

<script>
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

function gerarHorariosPreview() {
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
        span.className = 'px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-medium';
        span.textContent = horario;
        listaDiv.appendChild(span);
    });
    
    console.log('Horários gerados:', horarios);
    return horarios;
}

function salvarConfiguracaoHorarios() {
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
            alert('Configuração de horários salva com sucesso!');
            // Recarregar página para mostrar valores atualizados
            window.location.reload();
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

// Inicializar cálculos quando o documento estiver pronto
document.addEventListener('DOMContentLoaded', function() {
    atualizarCalculos();
});
</script>
