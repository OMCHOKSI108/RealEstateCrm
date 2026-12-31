<script>
    // Populate recently viewed dropdown (and register refresh for live updates)
    window._refreshRecentlyViewed = function() {
        var KEY = 'rrrgroupcrm_recently_viewed';
        var listEl = document.getElementById('recently-viewed-list');
        if (!listEl) return;
        var items = [];
        try { items = JSON.parse(localStorage.getItem(KEY)) || []; } catch(e) {}
        if (!items.length) return;

        var typeIcons = { lead: 'user', deal: 'briefcase', buyer: 'building', property: 'home' };
        var typeColors = { lead: 'bg-blue', deal: 'bg-purple', buyer: 'bg-green', property: 'bg-orange' };
        listEl.innerHTML = items.map(function(item) {
            var color = typeColors[item.type] || 'bg-secondary';
            return '<a href="' + item.url + '" class="dropdown-item d-flex align-items-center gap-2 py-2">' +
                '<span class="badge ' + color + '-lt" style="min-width:50px;font-size:10px">' + item.type.charAt(0).toUpperCase() + item.type.slice(1) + '</span>' +
                '<span class="text-truncate">' + item.name + '</span></a>';
        }).join('');
    };
    window._refreshRecentlyViewed();
    </script>