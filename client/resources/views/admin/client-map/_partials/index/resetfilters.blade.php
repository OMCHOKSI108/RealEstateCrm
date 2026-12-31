                if (cluster.bounds) {
                    const b = cluster.bounds;
                    // Zoom into cluster bounds
                    map.fitBounds([
                        [b.south, b.west],
                        [b.north, b.east]
                    ], { padding: [50, 50], maxZoom: 16 });
                } else {
                    map.setView([lat, lng], map.getZoom() + 2);
                }
            });

            marker.bindTooltip(`<strong>${count.toLocaleString()} clients</strong><br><small class="text-muted">Click to zoom in</small>`, {
                direction: 'top',
                offset: [0, -style.size / 2]
            });

            markersLayer.addLayer(marker);
        });
    }

    function resetFilters() {
        document.getElementById('filter-from').value = '';
        document.getElementById('filter-to').value = '';
        document.getElementById('filter-assigned').value = '';
        document.getElementById('filter-status').value = '';
        fetchClusters();
    }
