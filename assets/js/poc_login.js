// assets/js/poc_login.js

document.addEventListener("DOMContentLoaded", function () {
  const loginForm = document.getElementById("poc-login-form");
  const passwordInput = document.getElementById("password");
  const togglePasswordBtn = document.getElementById("toggle-password");
  const eyeIcon = document.getElementById("eye-icon");
  const errorMessage = document.getElementById("error-message");
  const targetInput = document.getElementById("target");

  const EYE_OPEN = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
  const EYE_CLOSED = '<path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a20.3 20.3 0 0 1 5.06-6.06M9.9 4.24A10.94 10.94 0 0 1 12 4c7 0 11 8 11 8a20.3 20.3 0 0 1-3.16 4.44M14.12 14.12a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';

  togglePasswordBtn.addEventListener("click", function () {
    const isPassword = passwordInput.type === "password";
    passwordInput.type = isPassword ? "text" : "password";
    eyeIcon.innerHTML = isPassword ? EYE_CLOSED : EYE_OPEN;
    togglePasswordBtn.setAttribute("aria-label", isPassword ? "Hide password" : "Show password");
  });

  if (loginForm) {
    loginForm.addEventListener("submit", async function (e) {
      e.preventDefault();
      errorMessage.style.display = "none";

      try {
        const response = await fetch("poc_check.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ password: passwordInput.value })
        });

        const data = await response.json();

        if (response.status === 429) {
          errorMessage.textContent = "Too many attempts. Wait about 15 minutes and try again.";
          errorMessage.style.display = "block";
          return;
        }
        errorMessage.textContent = "Incorrect password. Try again.";

        if (data.success && data.token) {
          sessionStorage.setItem("poc_tab_token", data.token);

          let targetUrl = new URL(targetInput.value || "poc_afscs.php", window.location.href);
          // Never send the token to another website, whatever the link said
          if (targetUrl.origin !== window.location.origin) {
            targetUrl = new URL("poc_afscs.php", window.location.href);
          }
          targetUrl.searchParams.set("poc_token", data.token);

          window.location.href = targetUrl.toString();
        } else {
          errorMessage.style.display = "block";
        }
      } catch (err) {
        console.error("Login request failed:", err);
        errorMessage.style.display = "block";
      }
    });
  }
});