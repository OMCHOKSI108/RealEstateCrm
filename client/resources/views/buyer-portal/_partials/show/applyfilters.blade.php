<script>
    document.addEventListener('DOMContentLoaded', function() {
        var filterSearch = document.getElementById('filter-search');
        var filterType = document.getElementById('filter-type');
        var filterCity = document.getElementById('filter-city');
        var filterBeds = document.getElementById('filter-beds');
        var filterReset = document.getElementById('filter-reset');
        var noResults = document.getElementById('no-results');
        var items = document.querySelectorAll('.property-item');

        if (!filterType) return;

        function applyFilters() {
            var searchVal = filterSearch ? filterSearch.value.trim().toLowerCase() : '';
            var typeVal = filterType.value;
            var cityVal = filterCity.value;
            var bedsVal = parseInt(filterBeds.value) || 0;
            var visibleCount = 0;

            items.forEach(function(item) {
                var show = true;
                if (searchVal && (item.dataset.search || '').indexOf(searchVal) === -1) show = false;
                if (typeVal && item.dataset.type !== typeVal) show = false;
                if (cityVal && item.dataset.city !== cityVal) show = false;
                if (bedsVal && parseInt(item.dataset.beds) < bedsVal) show = false;

                item.style.display = show ? '' : 'none';
                if (show) visibleCount++;
            });

            if (noResults) {
                noResults.style.display = visibleCount === 0 ? '' : 'none';
            }
        }

        if (filterSearch) filterSearch.addEventListener('input', applyFilters);
        filterType.addEventListener('change', applyFilters);
        filterCity.addEventListener('change', applyFilters);
        filterBeds.addEventListener('change', applyFilters);
        filterReset.addEventListener('click', function() {
            if (filterSearch) filterSearch.value = '';
            filterType.value = '';
            filterCity.value = '';
            filterBeds.value = '';
            applyFilters();
        });
    });
    </script>