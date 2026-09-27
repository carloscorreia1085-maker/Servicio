document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: './get_events.php',
        
        // Configuración mejorada para eventos
        eventDisplay: 'block',
        eventTimeFormat: {
            hour: '2-digit',
            minute: '2-digit',
            meridiem: 'short'
        },
        
        // Configuración de colores (estos serán sobrescritos por los colores de la BD)
        eventColor: '#2196F3',
        eventBackgroundColor: '#2196F3',
        eventBorderColor: '#1976D2',
        eventTextColor: '#ffffff',
        
        // Ajustes para mostrar el contenido completo
        dayMaxEvents: true,
        dayPopoverFormat: { month: 'long', day: 'numeric', year: 'numeric' },
        
        dateClick: function(info) {
            showEventModal(info);
        },

        eventContent: function(info) {
            return {
                html: `
                <div class="fc-event-content">
                    <div class="event-title">${info.event.title}</div>
                </div>
                `
            }
        },

        eventClick: function(info) {
            const confirmation = confirm(`¿Desea eliminar el evento "${info.event.title}"?`);
            if (confirmation) {
                const loadingToast = Toastify({
                    text: "Eliminando evento...",
                    duration: -1,
                    close: true,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
                }).showToast();

                fetch('delete_event.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: info.event.id })
                })
                .then(response => {
                    if (!response.ok) throw new Error('Error al eliminar evento');
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        info.event.remove();
                        Toastify({
                            text: "✅ Evento eliminado correctamente",
                            duration: 3000,
                            backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                        }).showToast();
                    } else {
                        Toastify({
                            text: `❌ Error al eliminar: ${data.error || 'Razón desconocida'}`,
                            duration: 3000,
                            backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
                        }).showToast();
                    }
                })
                .catch(error => {
                    Toastify({
                        text: `❌ Error: ${error.message}`,
                        duration: 3000,
                        backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
                    }).showToast();
                })
                .finally(() => loadingToast.hideToast());
            }
        }
    });
    
    calendar.render();
    window.calendar = calendar;
});
