<script>
document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('attendee-form');
    var tbody = document.getElementById('attendees-body');
    var noMsg = document.getElementById('no-attendees-msg');
    var addUrl = '{{ url("/open-houses/" . $openHouse->id . "/attendees") }}';
    var leadsShowUrl = '{{ url("/leads") }}';
    var csrfToken = '{{ csrf_token() }}';

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        var btn = document.getElementById('add-attendee-btn');
        btn.disabled = true;

        var data = {
            first_name: form.first_name.value,
            last_name: form.last_name.value,
            email: form.email.value,
            phone: form.phone.value,
            interested: form.interested.checked ? 1 : 0
        };

        fetch(addUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(function(res) { return res.json(); })
        .then(function(json) {
            if (json.success) {
                var a = json.attendee;
                var tr = document.createElement('tr');
                tr.setAttribute('data-attendee-id', a.id);

                var leadHtml = '-';
                if (a.lead_id) {
                    leadHtml = '<a href="' + leadsShowUrl + '/' + a.lead_id + '">' + escapeHtml(a.lead_name || (a.first_name + ' ' + a.last_name)) + '</a>';
                }

                tr.innerHTML =
                    '<td>' + escapeHtml(a.first_name) + ' ' + escapeHtml(a.last_name) + '</td>' +
                    '<td>' + (a.email ? escapeHtml(a.email) : '-') + '</td>' +
                    '<td>' + (a.phone ? escapeHtml(a.phone) : '-') + '</td>' +
                    '<td>' + (a.interested ? '<span class="badge bg-green">{{ __("Yes") }}</span>' : '<span class="badge bg-secondary">{{ __("No") }}</span>') + '</td>' +
                    '<td>' + leadHtml + '</td>' +
                    '<td><button type="button" class="btn btn-sm btn-outline-danger remove-attendee-btn" data-id="' + a.id + '">' +
                    '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trash" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="4" y1="7" x2="20" y2="7"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>' +
                    '</button></td>';

                tbody.appendChild(tr);
                noMsg.style.display = 'none';

                form.reset();
            }
        })
        .catch(function(err) { console.error(err); })
        .finally(function() { btn.disabled = false; });
    });

    document.addEventListener('click', function(e) {
        var btn = e.target.closest('.remove-attendee-btn');
        if (!btn) return;
        if (!confirm('{{ __("Remove this attendee?") }}')) return;

        var attendeeId = btn.getAttribute('data-id');
        var removeUrl = '{{ url("/open-house-attendees") }}/' + attendeeId;

        fetch(removeUrl, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(function(res) { return res.json(); })
        .then(function(json) {
            if (json.success) {
                var row = btn.closest('tr');
                row.remove();
                if (tbody.children.length === 0) {
                    noMsg.style.display = '';
                }
            }
        })
        .catch(function(err) { console.error(err); });
    });

    function escapeHtml(text) {
        if (!text) return '';
        var div = document.createElement('div');
        div.appendChild(document.createTextNode(text));
        return div.innerHTML;
    }
});
</script>