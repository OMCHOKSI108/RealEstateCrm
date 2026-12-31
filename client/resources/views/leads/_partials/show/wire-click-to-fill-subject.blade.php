                list.innerHTML = '<div class="text-danger small py-1">' + res.error + '</div>';
                return;
            }
            var subjects = res.subject_lines;
            if (!subjects || !subjects.length) {
                list.innerHTML = '<div class="text-secondary small py-1">{{ __('No suggestions generated.') }}</div>';
                return;
            }
            var styleColors = { direct: 'bg-blue-lt', curiosity: 'bg-purple-lt', urgency: 'bg-red-lt' };
            var html = '';
            subjects.forEach(function(item) {
                var badgeClass = styleColors[item.style] || 'bg-secondary-lt';
                html += '<div class="d-flex align-items-center py-1 border-bottom ai-subject-option" style="cursor:pointer;" data-subject="' + (item.subject || '').replace(/"/g, '&quot;') + '">';
                html += '<span class="badge ' + badgeClass + ' me-2" style="font-size:0.7rem;">' + (item.style || 'direct') + '</span>';
                html += '<span class="flex-fill" style="font-size:0.85rem;">' + (item.subject || '') + '</span>';
                html += '</div>';
            });
            list.innerHTML = html;

            // Wire click to fill subject
            list.querySelectorAll('.ai-subject-option').forEach(function(opt) {
                opt.addEventListener('click', function() {
                    document.getElementById('email-subject').value = this.dataset.subject;
                    container.style.display = 'none';
                });
            });
        }).catch(function() {
            loading.style.display = 'none';
            suggestSubjectsBtn.disabled = false;
            list.innerHTML = '<div class="text-danger small py-1">{{ __('Request failed. Try again.') }}</div>';
        });
    });
}
// AI Draft Full Email button
var draftEmailBtn = document.getElementById('ai-draft-email-btn');
if (draftEmailBtn) {
    draftEmailBtn.addEventListener('click', function() {
        var btn = this;
        var loadingEl = document.getElementById('ai-draft-email-loading');
        btn.disabled = true;
        loadingEl.style.display = 'block';

        fetch('{{ url("/ai/draft-email") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ lead_id: leadId })
        }).then(function(r) { return r.json(); }).then(function(res) {
            loadingEl.style.display = 'none';
            btn.disabled = false;
            if (res.error) {
                alert(res.error);
                return;
            }
            if (res.body) {
                document.getElementById('email-body').value = res.body;
            }
            if (res.subject) {
                document.getElementById('email-subject').value = res.subject;
            }
            // Also show subject alternatives
            if (res.subject_lines && res.subject_lines.length > 1) {
                var container = document.getElementById('ai-subject-suggestions');
                var list = document.getElementById('ai-subject-list');
                var styleColors = { direct: 'bg-blue-lt', curiosity: 'bg-purple-lt', urgency: 'bg-red-lt' };
                var html = '<div class="text-secondary small mb-1">{{ __('Alternative subjects:') }}</div>';
                res.subject_lines.forEach(function(item, i) {
                    if (i === 0) return;
                    var badgeClass = styleColors[item.style] || 'bg-secondary-lt';
                    html += '<div class="d-flex align-items-center py-1 border-bottom ai-subject-option" style="cursor:pointer;" data-subject="' + (item.subject || '').replace(/"/g, '&quot;') + '">';
                    html += '<span class="badge ' + badgeClass + ' me-2" style="font-size:0.7rem;">' + (item.style || 'direct') + '</span>';
                    html += '<span class="flex-fill" style="font-size:0.85rem;">' + (item.subject || '') + '</span>';
                    html += '</div>';
                });
                list.innerHTML = html;
                container.style.display = 'block';
                list.querySelectorAll('.ai-subject-option').forEach(function(opt) {
                    opt.addEventListener('click', function() {
                        document.getElementById('email-subject').value = this.dataset.subject;
                        container.style.display = 'none';
                    });
                });
            }
        }).catch(function() {
            loadingEl.style.display = 'none';
            btn.disabled = false;
            alert('{{ __('Request failed. Please try again.') }}');
        });
    });
}

}); // end DOMContentLoaded
