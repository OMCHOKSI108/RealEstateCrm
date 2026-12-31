<script>
(function() {
    const months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
    let currentDate = new Date();
    let events = [];
    const MAX_VISIBLE = 3;

    function render() {
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();
        document.getElementById('cal-title').textContent = months[month] + ' ' + year;

        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const today = new Date();
        const todayStr = today.getFullYear() + '-' + String(today.getMonth()+1).padStart(2,'0') + '-' + String(today.getDate()).padStart(2,'0');

        let html = '';
        let day = 1;
        for (let row = 0; row < 6; row++) {
            if (day > daysInMonth) break;
            html += '<tr>';
            for (let col = 0; col < 7; col++) {
                if (row === 0 && col < firstDay || day > daysInMonth) {
                    html += '<td class="bg-light" style="height:110px;vertical-align:top;"></td>';
                } else {
                    const dateStr = year + '-' + String(month+1).padStart(2,'0') + '-' + String(day).padStart(2,'0');
                    const isToday = dateStr === todayStr;
                    const dayEvents = events.filter(e => e.date === dateStr);
                    html += '<td style="height:110px;vertical-align:top;" class="' + (isToday ? 'bg-azure-lt' : '') + '">';
                    html += '<div class="cal-day-num ' + (isToday ? 'cal-day-today' : 'cal-day-muted') + '">' + day + '</div>';

                    const visible = dayEvents.slice(0, MAX_VISIBLE);
                    const extra = dayEvents.length - MAX_VISIBLE;
                    visible.forEach(function(ev) {
                        const link = ev.url ? ' onclick="window.location=\'' + ev.url + '\'"' : '';
                        const cursor = ev.url ? 'cursor:pointer;' : '';
                        const strikethrough = ev.completed ? ' cal-event-line-through' : '';
                        html += '<div class="cal-event cal-event-' + ev.color + strikethrough + '" style="' + cursor + '"' + link + ' title="' + escapeAttr(ev.title) + '">';
                        html += '<span class="cal-event-dot"></span>';
                        html += '<span style="overflow:hidden;text-overflow:ellipsis;">' + escapeHtml(ev.title) + '</span>';
                        html += '</div>';
                    });
                    if (extra > 0) {
                        html += '<div class="cal-more" title="' + escapeAttr(dayEvents.slice(MAX_VISIBLE).map(e => e.title).join(', ')) + '">+' + extra + ' {{ __("more") }}</div>';
                    }

                    html += '</td>';
                    day++;
                }
            }
            html += '</tr>';
        }
        document.getElementById('cal-body').innerHTML = html;
    }

    function loadEvents() {
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();
        const start = year + '-' + String(month+1).padStart(2,'0') + '-01';
        const end = year + '-' + String(month+1).padStart(2,'0') + '-' + new Date(year, month+1, 0).getDate();

        fetch('{{ route('calendar.events') }}?start=' + start + '&end=' + end, {
            headers: { 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(data => { events = data; render(); });
    }

    document.getElementById('cal-prev').addEventListener('click', function() {
        currentDate.setMonth(currentDate.getMonth() - 1);
        loadEvents();
    });
    document.getElementById('cal-next').addEventListener('click', function() {
        currentDate.setMonth(currentDate.getMonth() + 1);
        loadEvents();
    });
    document.getElementById('cal-today').addEventListener('click', function() {
        currentDate = new Date();
        loadEvents();
    });

    function escapeHtml(s) { const d = document.createElement('div'); d.textContent = s; return d.innerHTML; }
    function escapeAttr(s) { return s.replace(/"/g, '&quot;').replace(/'/g, '&#39;'); }

    loadEvents();

    // Calendar keyboard navigation
    var calTable = document.querySelector('#cal-table tbody');
    if (calTable) {
        calTable.setAttribute('tabindex', '0');
        calTable.setAttribute('role', 'grid');
        calTable.setAttribute('aria-label', '{{ __("Calendar grid") }}');

        calTable.addEventListener('keydown', function(e) {
            var focusedCell = document.querySelector('.cal-day-focused');
            if (!focusedCell) {
                // Focus the first day cell with content
                focusedCell = calTable.querySelector('td[style*="vertical-align"]:not(.bg-light)');
                if (focusedCell) focusedCell.classList.add('cal-day-focused');
                return;
            }

            var allCells = Array.from(calTable.querySelectorAll('td[style*="vertical-align"]:not(.bg-light)'));
            var idx = allCells.indexOf(focusedCell);
            var newIdx = idx;

            if (e.key === 'ArrowRight') { newIdx = Math.min(idx + 1, allCells.length - 1); e.preventDefault(); }
            else if (e.key === 'ArrowLeft') { newIdx = Math.max(idx - 1, 0); e.preventDefault(); }
            else if (e.key === 'ArrowDown') { newIdx = Math.min(idx + 7, allCells.length - 1); e.preventDefault(); }
            else if (e.key === 'ArrowUp') { newIdx = Math.max(idx - 7, 0); e.preventDefault(); }
            else if (e.key === 'Enter') {
                var firstLink = focusedCell.querySelector('a, .cal-event[onclick]');
                if (firstLink) firstLink.click();
                e.preventDefault();
            }

            if (newIdx !== idx) {
                focusedCell.classList.remove('cal-day-focused');
                allCells[newIdx].classList.add('cal-day-focused');
                allCells[newIdx].scrollIntoView({ block: 'nearest' });
            }
        });
    }
})();
</script>