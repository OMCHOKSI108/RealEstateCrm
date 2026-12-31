<script>
    window.showToast = function(message, type) {
        var container = document.getElementById('toast-container');
        if (!container) return;
        var toast = document.createElement('div');
        toast.className = 'alert alert-' + (type === 'error' ? 'danger' : 'success') + ' alert-dismissible shadow-lg';
        toast.setAttribute('role', 'alert');
        toast.style.cssText = 'animation:slideIn .3s ease;margin:0;min-width:280px;';
        toast.innerHTML = message + '<a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>';
        container.appendChild(toast);
        setTimeout(function() {
            toast.style.transition = 'opacity .3s ease';
            toast.style.opacity = '0';
            setTimeout(function() { toast.remove(); }, 300);
        }, 4000);
    };
    </script>