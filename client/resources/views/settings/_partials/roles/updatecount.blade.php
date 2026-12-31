<script>
(function() {
    // Toggle all checkboxes in a permission group
    document.querySelectorAll('.toggle-group-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var group = this.dataset.group;
            var boxes = document.querySelectorAll('.perm-checkbox[data-group="' + group + '"]');
            var allChecked = Array.from(boxes).every(function(cb) { return cb.checked; });
            boxes.forEach(function(cb) { cb.checked = !allChecked; });
            updateCount();
        });
    });

    // Live permission counter
    function updateCount() {
        var el = document.getElementById('checkedCount');
        if (el) {
            el.textContent = document.querySelectorAll('.perm-checkbox:checked').length;
        }
    }

    document.querySelectorAll('.perm-checkbox').forEach(function(cb) {
        cb.addEventListener('change', updateCount);
    });

    // Scroll to editor if editing
    var editor = document.getElementById('permission-editor');
    if (editor && window.location.search.indexOf('role=') > -1) {
        setTimeout(function() { editor.scrollIntoView({ behavior: 'smooth', block: 'start' }); }, 200);
    }

    // Show modal if validation failed on create
    @if($errors->has('display_name'))
    var modal = new bootstrap.Modal(document.getElementById('createRoleModal'));
    modal.show();
    @endif
})();
</script>