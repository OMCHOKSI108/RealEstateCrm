<script>
document.addEventListener('DOMContentLoaded', function() {
    var usernameInput = document.getElementById('db_username');
    var secureSection = document.getElementById('secure-user-section');
    var secureCheckbox = document.getElementById('create_secure_user');
    var secureOptions = document.getElementById('secure-user-options');
    var securePassword = document.getElementById('secure_password');
    var regenerateBtn = document.getElementById('regenerate-password');
    var rootWarning = document.getElementById('root-warning');
    var dbNameInput = document.getElementById('db_database');
    var secureUsernameInput = document.getElementById('secure_username');

    function generatePassword() {
        var chars = 'abcdefghijkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789!@#$%&*';
        var password = '';
        for (var i = 0; i < 24; i++) {
            password += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        return password;
    }

    function isPrivilegedUser() {
        var val = usernameInput.value.trim().toLowerCase();
        return val === 'root' || val === 'admin' || val === 'mysql' || val === 'sa';
    }

    function updateVisibility() {
        var privileged = isPrivilegedUser();
        secureSection.style.display = privileged ? 'block' : 'none';
        rootWarning.style.display = (privileged && !secureCheckbox.checked) ? 'block' : 'none';

        if (!privileged) {
            secureCheckbox.checked = false;
        }

        updateSecureOptions();
    }

    function updateSecureOptions() {
        secureOptions.style.display = secureCheckbox.checked ? 'block' : 'none';
        rootWarning.style.display = (isPrivilegedUser() && !secureCheckbox.checked) ? 'block' : 'none';

        if (secureCheckbox.checked && !securePassword.value) {
            securePassword.value = generatePassword();
        }
    }

    dbNameInput.addEventListener('input', function() {
        if (secureUsernameInput && !secureUsernameInput.dataset.userEdited) {
            var base = dbNameInput.value.replace(/[^a-zA-Z0-9_]/g, '').substring(0, 16);
            secureUsernameInput.value = base || 'rrrgroupcrm';
        }
    });

    secureUsernameInput.addEventListener('input', function() {
        secureUsernameInput.dataset.userEdited = 'true';
    });

    usernameInput.addEventListener('input', updateVisibility);
    secureCheckbox.addEventListener('change', updateSecureOptions);
    regenerateBtn.addEventListener('click', function() {
        securePassword.value = generatePassword();
    });

    updateVisibility();
});
</script>