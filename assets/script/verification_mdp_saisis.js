

document.querySelector('form').addEventListener('submit', function(e) {
    if (document.getElementById('change_password_plainPassword_first').value !== document.getElementById('change_password_plainPassword_second').value) {
        e.preventDefault();
        alert('Le nouveau mot de passe et la confirmation ne correspondent pas.');
    }
});

