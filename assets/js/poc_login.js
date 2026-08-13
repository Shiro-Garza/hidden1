// poc_login.js
const CORRECT_PASSWORD = "godfather"; // change to your password

const passwordInput = document.getElementById("password");
const submitBtn = document.getElementById("submit");
const errorMessage = document.getElementById("error-message");
const togglePasswordBtn = document.getElementById("toggle-password");
const eyeIcon = document.getElementById("eye-icon");

const EYE_OPEN = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
const EYE_CLOSED = '<path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a20.3 20.3 0 0 1 5.06-6.06M9.9 4.24A10.94 10.94 0 0 1 12 4c7 0 11 8 11 8a20.3 20.3 0 0 1-3.16 4.44M14.12 14.12a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';

function submitPassword() {
  const urlParams = new URL(window.location.toLocaleString()).searchParams;
  const target = urlParams.get('target');
  const entered = passwordInput.value;

  if (entered === CORRECT_PASSWORD) {
    // redirect to ?target= in same folder
    window.location.href = target;
  } else {
    errorMessage.classList.add("show");
  }
}

submitBtn.addEventListener("click", submitPassword);

passwordInput.addEventListener("keydown", function(event) {
  if (event.key === "Enter") {
    event.preventDefault();
    submitPassword();
  }
});

// Clear the error as soon as the user starts fixing their input
passwordInput.addEventListener("input", function() {
  errorMessage.classList.remove("show");
});

togglePasswordBtn.addEventListener("click", function() {
  const isPassword = passwordInput.type === "password";

  passwordInput.type = isPassword ? "text" : "password";
  eyeIcon.innerHTML = isPassword ? EYE_CLOSED : EYE_OPEN;
  togglePasswordBtn.setAttribute("aria-label", isPassword ? "Hide password" : "Show password");
});