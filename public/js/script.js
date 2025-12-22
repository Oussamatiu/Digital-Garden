function validate() {
    const username = document.querySelector('input[name="username"]').value.trim();
    const password = document.querySelector('input[name="password"]').value;
    const confirmPassword = document.querySelector('input[name="confiremer_password"]').value;

    if (username === "") {
        alert("Le nom d’utilisateur est obligatoire.");
        return false;
    }
    if (username.length < 3) {
        alert("Le nom d’utilisateur doit contenir au moins 3 caractères.");
        return false;
    }
    if (password === "") {
        alert("Le mot de passe est obligatoire.");
        return false;
    }
    if (password.length < 6) {
        alert("Le mot de passe doit contenir au moins 6 caractères.");
        return false;
    }
    if (password !== confirmPassword) {
        alert("Les mots de passe ne correspondent pas.");
        return false;
    }
    return true;
}