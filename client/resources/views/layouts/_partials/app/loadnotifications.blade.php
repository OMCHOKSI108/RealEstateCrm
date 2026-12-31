<script>
    (function() {
        const badge = document.getElementById('notif-badge');
        const list = document.getElementById('notif-list');
        const empty = document.getElementById('notif-empty');
        const markAllBtn = document.getElementById('notif-mark-all');
        const toggle = document.getElementById('notif-toggle');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

        const iconMap = {
            'user-plus': '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z"/><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 014-4h4a4 4 0 014 4v2"/><path d="M16 11h6M19 8v6"/></svg>',
            'arrow-right': '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z"/><line x1="5" y1="12" x2="19" y2="12"/><line x1="13" y1="18" x2="19" y2="12"/><line x1="13" y1="6" x2="19" y2="12"/></svg>',
            'alert-triangle': '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z"/><path d="M12 9v2m0 4v.01"/><path d="M5 19h14a2 2 0 001.84-2.75l-7.1-12.25a2 2 0 00-3.5 0l-7.1 12.25a2 2 0 001.75 2.75"/></svg>',
            'users': '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z"/><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 014-4h4a4 4 0 014 4v2"/><path d="M16 3.13a4 4 0 010 7.75"/><path d="M21 21v-2a4 4 0 00-3-3.85"/></svg>',
            'user-check': '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z"/><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 014-4h4a4 4 0 014 4v2"/><path d="M16 11l2 2 4-4"/></svg>',
            'bell': '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z"/><path d="M10 5a2 2 0 014 0 7 7 0 014 6v3a4 4 0 002 3H4a4 4 0 002-3v-3a7 7 0 014-6"/><path d="M9 17v1a3 3 0 006 0v-1"/></svg>'
        };

        const colorMap = {
            blue: 'bg-blue-lt', purple: 'bg-purple-lt', orange: 'bg-orange-lt',
            green: 'bg-green-lt', cyan: 'bg-cyan-lt', red: 'bg-red-lt'
        };

        function loadNotifications() {
            fetch('{{ route('notifications.recent') }}')
                .then(r => r.json())
                .then(data => {
                    if (data.unread_count > 0) {
                        badge.textContent = data.unread_count > 99 ? '99+' : data.unread_count;
                        badge.style.display = '';
                        markAllBtn.style.display = '';
                    } else {
                        badge.style.display = 'none';
                        markAllBtn.style.display = 'none';
                    }

                    if (data.notifications.length === 0) {
                        empty.style.display = '';
                        return;
                    }
                    empty.style.display = 'none';

                    let html = '';
                    data.notifications.forEach(n => {
                        const d = n.data;
                        const icon = iconMap[d.icon] || iconMap.bell;
                        const bg = colorMap[d.color] || 'bg-blue-lt';
                        const unreadClass = n.read ? '' : 'notif-unread';
                        const dot = n.read ? '' : '<span class="badge bg-blue badge-pill ms-1"></span>';
                        const safeUrl = (d.url && /^https?:\/\//.test(d.url)) ? escapeHtml(d.url) : '#';
                        const safeId = escapeHtml(String(n.id));
                        html += `<a href="${safeUrl}" class="d-flex align-items-start gap-2 px-3 py-2 text-decoration-none text-reset border-bottom ${unreadClass}" onclick="markNotificationRead('${safeId}')">
                            <span class="avatar avatar-sm ${bg} flex-shrink-0 mt-1">${icon}</span>
                            <div class="flex-fill" style="min-width:0;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong class="small">${escapeHtml(d.title || '')}</strong>
                                    ${dot}
                                </div>
                                <div class="text-muted small text-truncate">${escapeHtml(d.body || '')}</div>
                                <div class="text-muted" style="font-size:0.7rem;">${escapeHtml(n.time || '')}</div>
                            </div>
                        </a>`;
                    });
                    list.innerHTML = html + (empty.outerHTML);
                    document.getElementById('notif-empty').style.display = 'none';
                })
                .catch(() => {});
        }

        window.markNotificationRead = function(id) {
            fetch('{{ url("/notifications") }}/' + id + '/read', {
                method: 'POST',
                headers: {'X-CSRF-TOKEN': csrfToken}
            });
        };

        window.markAllNotificationsRead = function(e) {
            e.preventDefault();
            fetch('{{ route('notifications.markAllRead') }}', {
                method: 'POST',
                headers: {'X-CSRF-TOKEN': csrfToken}
            }).then(() => {
                badge.style.display = 'none';
                markAllBtn.style.display = 'none';
                list.querySelectorAll('.notif-unread').forEach(el => el.classList.remove('notif-unread'));
                list.querySelectorAll('.badge-pill').forEach(el => el.remove());
            });
        };

        // Load on page load and refresh every 60 seconds
        loadNotifications();
        setInterval(loadNotifications, 60000);

        // Also refresh when dropdown opens
        if (toggle) {
            toggle.addEventListener('click', loadNotifications);
        }
    })();

    // Dark mode toggle
    (function() {
        const body = document.body;
        const lightIcon = document.querySelector('.theme-icon-light');
        const darkIcon = document.querySelector('.theme-icon-dark');
        if (body.getAttribute('data-bs-theme') === 'dark') {
            if (lightIcon) lightIcon.style.display = 'none';
            if (darkIcon) darkIcon.style.display = '';
        }
        window.toggleTheme = function() {
            const isDark = body.getAttribute('data-bs-theme') === 'dark';
            body.setAttribute('data-bs-theme', isDark ? 'light' : 'dark');
            if (lightIcon) lightIcon.style.display = isDark ? '' : 'none';
            if (darkIcon) darkIcon.style.display = isDark ? 'none' : '';
            fetch('{{ route('theme.toggle') }}', {
                method: 'POST',
                headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content, 'Accept': 'application/json'}
            });
        };
    })();

    // Global search with live results
    (function() {
        const input = document.getElementById('global-search-input');
        const dropdown = document.getElementById('search-results-dropdown');
        if (!input || !dropdown) return;

        let debounceTimer;
        const typeColors = { lead: 'bg-blue', deal: 'bg-purple', buyer: 'bg-green', property: 'bg-orange' };

        input.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            const q = this.value.trim();
            if (q.length < 2) { dropdown.style.display = 'none'; return; }

            debounceTimer = setTimeout(function() {
                fetch('{{ route('search') }}?q=' + encodeURIComponent(q), {
                    headers: { 'Accept': 'application/json' }
                })
                .then(r => r.json())
                .then(data => {
                    if (!data.results || data.results.length === 0) {
                        dropdown.innerHTML = '<div class="p-3 text-muted small text-center">{{ __("No results found") }}</div>';
                    } else {
                        dropdown.innerHTML = data.results.map(r =>
                            '<a href="' + r.url + '" class="dropdown-item d-flex align-items-center gap-2 py-2">' +
                            '<span class="badge ' + (typeColors[r.type] || 'bg-secondary') + '-lt" style="min-width:65px">' + r.type.charAt(0).toUpperCase() + r.type.slice(1) + '</span>' +
                            '<div><div class="fw-bold small">' + escapeHtml(r.title) + '</div>' +
                            (r.subtitle ? '<div class="text-muted" style="font-size:12px">' + escapeHtml(r.subtitle) + '</div>' : '') +
                            '</div></a>'
                        ).join('');
                    }
                    dropdown.style.display = 'block';
                });
            }, 300);
        });

        input.addEventListener('focus', function() {
            if (dropdown.innerHTML && this.value.trim().length >= 2) dropdown.style.display = 'block';
        });

        document.addEventListener('click', function(e) {
            if (!document.getElementById('global-search-wrap').contains(e.target)) {
                dropdown.style.display = 'none';
            }
        });

        function escapeHtml(str) {
            const div = document.createElement('div');
            div.textContent = str;
            return div.innerHTML;
        }
    })();
    </script>