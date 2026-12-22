// Check the login form in the browser before sending it to PHP
const form = document.getElementById("loginForm");

form.addEventListener("submit", function (event) {
  const email = document.getElementById("email").value.trim();
  const password = document.getElementById("password").value;
  let message = "";

  if (email === "" || password === "") {
    message = "Please fill in both fields.";
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    message = "Please enter a valid email address.";
  } else if (password.length < 6) {
    message = "Password must be at least 6 characters.";
  }

  if (message !== "") {
    event.preventDefault(); // stop the form from being sent
    document.getElementById("error").textContent = message;
  }
});
