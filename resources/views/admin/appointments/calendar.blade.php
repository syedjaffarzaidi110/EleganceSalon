<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Appointment Calendar') }}
        </h2>
    </x-slot>

    <!-- FullCalendar CSS -->
    <style>
        .fc .fc-toolbar-title { font-size: 1.5rem; font-family: 'Playfair Display', serif; }
        .fc .fc-button-primary { background-color: #CC9A1F; border-color: #CC9A1F; }
        .fc .fc-button-primary:hover { background-color: #A37B19; border-color: #A37B19; }
        .fc-event { cursor: pointer; }
    </style>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div id="calendar"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- FullCalendar JS -->
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'timeGridWeek',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                slotMinTime: '08:00:00',
                slotMaxTime: '20:00:00',
                allDaySlot: false,
                height: 'auto',
                events: '{{ route('admin.calendar.events') }}',
                eventClick: function(info) {
                    alert('Appointment: ' + info.event.title + '\nStaff: ' + info.event.extendedProps.staff + '\nStatus: ' + info.event.extendedProps.status);
                    // Could open a modal here for editing
                }
            });
            calendar.render();
        });
    </script>
</x-app-layout>
