            zoom: zoom,
            limit: 500
        });

        const fromVal = document.getElementById('filter-from').value;
        const toVal = document.getElementById('filter-to').value;
        const assignedVal = document.getElementById('filter-assigned').value;
        const statusVal = document.getElementById('filter-status').value;

        if (fromVal) params.append('from', fromVal);
        if (toVal) params.append('to', toVal);
        if (assignedVal) params.append('assignedUserId', assignedVal);
        if (statusVal) params.append('status', statusVal);

        fetch(`/api/v1/admin/analytics/client-map/clusters?${params.toString()}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            signal: abortController.signal
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => {
                    throw new Error(err.message || err.error || 'Server returned status ' + response.status);
                });
            }
            return response.json();
        })
        .then(res => {
            spinner.style.display = 'none';
            renderClusters(res.data);
        })
        .catch(err => {
            if (err.name === 'AbortError') {
                return; // Normal cancellation on fast panning
            }
            spinner.style.display = 'none';
            console.error('Failed to load clusters:', err);
            document.getElementById('map-error-text').innerText = err.message || 'An error occurred while fetching client clusters.';
            errorAlert.classList.remove('d-none');
        });
    }

    function renderClusters(data) {
        if (!data || !markersLayer) return;

        markersLayer.clearLayers();

        const summary = data.summary || {};
        const clusters = data.clusters || [];

        // Update KPI metrics
        document.getElementById('kpi-total-clients').innerText = Number(summary.totalMatchingClients || 0).toLocaleString();
        document.getElementById('kpi-with-coords').innerText = Number(summary.clientsWithCoordinates || 0).toLocaleString();
        document.getElementById('kpi-without-coords').innerText = Number(summary.clientsWithoutCoordinates || 0).toLocaleString();
        document.getElementById('kpi-viewport-clusters').innerText = clusters.length.toLocaleString();

        // Missing coordinates notice
        const missingNotice = document.getElementById('missing-coords-alert');
        const missingText = document.getElementById('missing-coords-text');
        if (summary.clientsWithoutCoordinates > 0) {
            missingText.innerText = `${summary.clientsWithoutCoordinates} matching client(s) lack latitude/longitude coordinates and cannot be displayed on the map.`;
            missingNotice.classList.remove('d-none');
        } else {
            missingNotice.classList.add('d-none');
        }

        clusters.forEach(cluster => {
            const count = cluster.clientCount;
            const lat = cluster.latitude;
            const lng = cluster.longitude;

            // Single client detailed marker at high zoom
            if (cluster.client) {
                const singleIcon = L.divIcon({
                    className: 'custom-single-marker-wrapper',
                    html: `<div class="client-single-marker" style="width: 24px; height: 24px;" title="${cluster.client.name}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5"><path d="M12 2a5 5 0 0 1 5 5v3a5 5 0 0 1-10 0V7a5 5 0 0 1 5-5z"/><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/></svg>
                          </div>`,
                    iconSize: [24, 24],
                    iconAnchor: [12, 12]
                });

                const marker = L.marker([lat, lng], { icon: singleIcon });
                const leadUrl = `/leads/${cluster.client.id}`;
                marker.bindPopup(`
                    <div style="min-width: 180px;">
                        <h4 class="mb-1 fw-bold">${cluster.client.name}</h4>
                        <div class="mb-2">
                            <span class="badge bg-blue-lt text-uppercase">${cluster.client.status}</span>
                        </div>
                        <div class="text-secondary small mb-2">
                            ${cluster.client.city ? cluster.client.city + ', ' : ''}${cluster.client.state || ''}
                        </div>
                        <a href="${leadUrl}" class="btn btn-sm btn-primary w-100" target="_blank">{{ __('View Client') }}</a>
                    </div>
                `);
                markersLayer.addLayer(marker);
                return;
            }

            // Cluster marker
            const style = getClusterClass(count);
            const icon = L.divIcon({
                className: 'custom-cluster-wrapper',
                html: `<div class="cluster-marker-icon ${style.className}" style="width: ${style.size}px; height: ${style.size}px;">${count}</div>`,
                iconSize: [style.size, style.size],
                iconAnchor: [style.size / 2, style.size / 2]
            });

            const marker = L.marker([lat, lng], { icon: icon });

            marker.on('click', function () {
