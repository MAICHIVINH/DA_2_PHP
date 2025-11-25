<?php ob_start(); ?>
<div class="container-fluid">
    <h2 class="mb-4">Lịch đặt phòng lab</h2>
    <div id="calendar"></div>
</div>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            events: '<?= BASE_URL ?>/bookings/events',
            eventClick: function(info) {
                alert('Phòng: ' + info.event.title + '\nTừ: ' + info.event.start.toLocaleString());
            }
        });
        calendar.render();
    });
</script>
<?php $content = ob_get_clean();
require '../app/views/layouts/admin.php'; ?>