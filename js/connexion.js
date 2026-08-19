document.addEventListener("DOMContentLoaded", function() {
  const togglePassword = document.getElementById("togglePassword");
  const passwordInput = document.getElementById("password");
  const icon = togglePassword.querySelector("i");

  // Révéler ou masquer le mot de passe
  togglePassword.addEventListener("click", function() {
    // Vérifie le type actuel
    const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
    passwordInput.setAttribute("type", type);
    
    // Change l'icône
    if (type === "text") {
      icon.classList.remove("bi-eye");
      icon.classList.add("bi-eye-slash");
    } else {
      icon.classList.remove("bi-eye-slash");
      icon.classList.add("bi-eye");
    }
  });

  // Éviter l'envoi du formulaire par défaut pour le test
  const loginForm = document.getElementById("loginForm");
  loginForm.addEventListener("submit", function(e) {
    e.preventDefault();
    alert("Tentative de connexion au compte dom...");
  });
});