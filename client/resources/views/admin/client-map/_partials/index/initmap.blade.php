
    let map = null;
    let markersLayer = null;
    let abortController = null;
    let debounceTimer = null;
    let isFetching = false;

    document.addEventListener('DOMContentLoaded', function () {
        initMap();
    });

    function initMap() {
        @php
            $isIndia = (auth()->user()?->tenant?->country ?? 'US') === 'IN';
            $initLat = $isIndia ? 22.5 : 38.5;
            $initLng = $isIndia ? 79.0 : -96.5;
            $initZoom = $isIndia ? 5 : 4;
        @endphp
        map = L.map('cluster-map', {
            center: [{{ $initLat }}, {{ $initLng }}],
            zoom: {{ $initZoom }},
            minZoom: 2,
            maxZoom: 18,
            worldCopyJump: true
        });

        // OpenStreetMap tile layer with attribution
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors'
        }).addTo(map);

        markersLayer = L.layerGroup().addTo(map);

        // Add Legend control
        addLegend();

        // Listen for map movements and debounce cluster fetch
        map.on('moveend', function () {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(fetchClusters, 300);
        });

        // Initial fetch
        fetchClusters();
    }

    function addLegend() {
        const legend = L.control({ position: 'bottomleft' });
        legend.onAdd = function () {
            const div = L.DomUtil.create('div', 'map-legend');
            div.innerHTML = `
                <div class="fw-bold mb-2">{{ __('Client Clusters') }}</div>
                <div class="map-legend-item">
                    <span class="map-legend-color" style="background: #206bc4;"></span>
                    <span>1 - 9 clients</span>
                </div>
                <div class="map-legend-item">
                    <span class="map-legend-color" style="background: #0ca678;"></span>
                    <span>10 - 49 clients</span>
                </div>
                <div class="map-legend-item">
                    <span class="map-legend-color" style="background: #f59f00;"></span>
                    <span>50 - 99 clients</span>
                </div>
                <div class="map-legend-item">
                    <span class="map-legend-color" style="background: #d63939;"></span>
                    <span>100+ clients</span>
                </div>
                <div class="map-legend-item mt-1">
                    <span class="map-legend-color" style="background: #7952b3;"></span>
                    <span>{{ __('Single Client') }}</span>
                </div>
            `;
            return div;
        };
        legend.addTo(map);
    }

    function getClusterClass(count) {
        if (count >= 100) return { className: 'cluster-xl', size: 54 };
        if (count >= 50) return { className: 'cluster-lg', size: 46 };
        if (count >= 10) return { className: 'cluster-md', size: 38 };
        return { className: 'cluster-sm', size: 30 };
    }

    function fetchClusters() {
        if (!map) return;

        // Cancel previous pending request
        if (abortController) {
            abortController.abort();
        }
        abortController = new AbortController();

        const spinner = document.getElementById('map-spinner');
        spinner.style.display = 'flex';

        const errorAlert = document.getElementById('map-error-alert');
        errorAlert.classList.add('d-none');

        const zoom = map.getZoom();
        const bounds = map.getBounds();
        
        // Wrap coordinates to [-180, 180] and [-90, 90]
        let west = Math.max(-180, Math.min(180, bounds.getWest()));
        let south = Math.max(-90, Math.min(90, bounds.getSouth()));
        let east = Math.max(-180, Math.min(180, bounds.getEast()));
        let north = Math.max(-90, Math.min(90, bounds.getNorth()));

        // Format bbox: west,south,east,north
        const bboxStr = `${west.toFixed(4)},${south.toFixed(4)},${east.toFixed(4)},${north.toFixed(4)}`;

        const params = new URLSearchParams({
            bbox: bboxStr,
