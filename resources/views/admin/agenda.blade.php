@extends('layouts.app')

@section('title', 'Agenda - Admin')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Agenda (Admin)</h1>
    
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
</script>
@endpush

@endsection
