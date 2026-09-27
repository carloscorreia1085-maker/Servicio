document.addEventListener('DOMContentLoaded', function () {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: 'get_events_usuario.php',
        eventDisplay: 'block',
        eventTimeFormat: {
            hour: '2-digit',
            minute: '2-digit',
            meridiem: 'short'
        },
        eventColor: '#2196F3',
        eventBackgroundColor: '#2196F3',
        eventBorderColor: '#1976D2',
        eventTextColor: '#ffffff',
        dayMaxEvents: true,
        dayPopoverFormat: { month: 'long', day: 'numeric', year: 'numeric' },
        eventContent: function (info) {
            return {
                html: `
                <div class="fc-event-content">
                    <div class="event-title">${info.event.title}</div>
                </div>
                `
            };
        }
    });
    calendar.render();
});