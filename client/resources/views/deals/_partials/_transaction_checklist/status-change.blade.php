<script>
(function() {
    var csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    var headers = { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' };

    // Status change
    document.querySelectorAll('.checklist-status-select').forEach(function(sel) {
        sel.addEventListener('change', function() {
            var itemId = this.getAttribute('data-item-id');
            fetch('{{ url("/checklist") }}/' + itemId, {
                method: 'PATCH',
                headers: headers,
                body: JSON.stringify({ status: this.value })
            }).then(function(r) { return r.json(); }).then(function(data) {
                if (data.success) location.reload();
            });
        });
    });

    // Deadline change
    document.querySelectorAll('.checklist-deadline-input').forEach(function(input) {
        input.addEventListener('change', function() {
            var itemId = this.getAttribute('data-item-id');
            fetch('{{ url("/checklist") }}/' + itemId, {
                method: 'PATCH',
                headers: headers,
                body: JSON.stringify({ deadline: this.value || null })
            }).then(function(r) { return r.json(); }).then(function(data) {
                if (data.success) location.reload();
            });
        });
    });

    // Notes toggle
    document.querySelectorAll('.checklist-notes-toggle').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var itemId = this.getAttribute('data-item-id');
            var notesEl = document.getElementById('checklist-notes-' + itemId);
            notesEl.style.display = notesEl.style.display === 'none' ? 'block' : 'none';
        });
    });

    // Save notes
    document.querySelectorAll('.checklist-notes-save').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var itemId = this.getAttribute('data-item-id');
            var notes = document.querySelector('.checklist-notes-input[data-item-id="' + itemId + '"]').value;
            var saveBtn = this;
            saveBtn.disabled = true;
            saveBtn.textContent = '{{ __('Saving...') }}';
            fetch('{{ url("/checklist") }}/' + itemId, {
                method: 'PATCH',
                headers: headers,
                body: JSON.stringify({ notes: notes })
            }).then(function(r) { return r.json(); }).then(function(data) {
                saveBtn.disabled = false;
                saveBtn.textContent = data.success ? '{{ __('Saved!') }}' : '{{ __('Save Notes') }}';
                if (data.success) {
                    setTimeout(function() { saveBtn.textContent = '{{ __('Save Notes') }}'; }, 2000);
                }
            }).catch(function() {
                saveBtn.disabled = false;
                saveBtn.textContent = '{{ __('Save Notes') }}';
            });
        });
    });

    // Delete item
    document.querySelectorAll('.checklist-delete-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            if (!confirm('{{ __('Remove this checklist item?') }}')) return;
            var itemId = this.getAttribute('data-item-id');
            fetch('{{ url("/checklist") }}/' + itemId, {
                method: 'DELETE',
                headers: headers
            }).then(function(r) { return r.json(); }).then(function(data) {
                if (data.success) location.reload();
            });
        });
    });

    // Add item
    var addBtn = document.getElementById('checklist-add-btn');
    if (addBtn) {
        addBtn.addEventListener('click', function() {
            var label = document.getElementById('checklist-new-label').value.trim();
            if (!label) return;
            var deadline = document.getElementById('checklist-new-deadline').value || null;
            addBtn.disabled = true;
            fetch('{{ url("/pipeline/" . $deal->id . "/checklist/add") }}', {
                method: 'POST',
                headers: headers,
                body: JSON.stringify({ label: label, deadline: deadline })
            }).then(function(r) { return r.json(); }).then(function(data) {
                if (data.success) location.reload();
                addBtn.disabled = false;
            }).catch(function() {
                addBtn.disabled = false;
            });
        });
    }
})();
</script>