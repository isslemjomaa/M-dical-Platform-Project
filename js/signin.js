document.addEventListener("DOMContentLoaded", function () {
  // DOM Elements
  const form = document.getElementById("authForm");
  const emailInput = form.querySelector('input[name="email"]');
  const passwordInput = form.querySelector('input[name="password"]');
  const emailError = document.getElementById("emailError");
  const passwordError = document.getElementById("passwordError");
  const submitButton = form.querySelector(".submit-btn");
  const authAlert = document.querySelector(".alert.error");

  // Validation functions
  const validators = {
    email: {
      validate: (value) => {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return {
          isValid: emailRegex.test(value.trim()),
          message: !value.trim()
            ? "L'email est requis"
            : "Adresse email invalide",
        };
      },
    },
    password: {
      validate: (value) => ({
        isValid: value.length > 0,
        message: "Le mot de passe est requis",
      }),
    },
  };

  // Helper functions
  function showError(element, message) {
    if (element) {
      element.textContent = message;
      element.style.display = "block";
      element.closest(".form-group").classList.add("has-error");
    }
  }

  function hideError(element) {
    if (element) {
      element.textContent = "";
      element.style.display = "none";
      element.closest(".form-group").classList.remove("has-error");
    }
  }

  function validateField(input, errorElement) {
    const validator = validators[input.name];
    if (!validator) return true;

    const { isValid, message } = validator.validate(input.value);

    if (!isValid) {
      showError(errorElement, message);
      return false;
    }

    hideError(errorElement);
    return true;
  }

  // Form submission
  form.addEventListener("submit", async function (e) {
    e.preventDefault();

    const isEmailValid = validateField(emailInput, emailError);
    const isPasswordValid = validateField(passwordInput, passwordError);

    if (!isEmailValid || !isPasswordValid) {
      return;
    }

    // Disable submit button to prevent double submission
    submitButton.disabled = true;
    submitButton.innerHTML = '<span class="spinner"></span> Connexion...';

    // Submit the form after validation
    try {
      // Create FormData object
      const formData = new FormData(form);

      // Send data to server
      const response = await fetch(form.action, {
        method: "POST",
        body: formData,
      });

      // If the response is a redirect, follow it
      if (response.redirected) {
        window.location.href = response.url;
      } else {
        // If not redirected, there was an error
        const responseHTML = await response.text();
        const parser = new DOMParser();
        const doc = parser.parseFromString(responseHTML, "text/html");
        const newError = doc.querySelector(".alert.error");

        if (newError) {
          if (authAlert) {
            authAlert.textContent = newError.textContent;
            authAlert.style.display = "block";
          } else {
            // Create error alert if it doesn't exist
            const alertDiv = document.createElement("div");
            alertDiv.className = "alert error";
            alertDiv.textContent = newError.textContent;
            form.insertBefore(alertDiv, form.firstChild);
          }
        }
      }
    } catch (error) {
      console.error("Error:", error);
      if (authAlert) {
        authAlert.textContent = "Une erreur est survenue. Veuillez réessayer.";
        authAlert.style.display = "block";
      }
    } finally {
      submitButton.disabled = false;
      submitButton.textContent = "Sign In";
    }
  });

  // Real-time validation
  emailInput.addEventListener("input", () => {
    validateField(emailInput, emailError);
    if (authAlert) authAlert.style.display = "none";
  });
  emailInput.addEventListener("blur", () => {
    validateField(emailInput, emailError);
  });

  passwordInput.addEventListener("input", () => {
    validateField(passwordInput, passwordError);
    if (authAlert) authAlert.style.display = "none";
  });
  passwordInput.addEventListener("blur", () => {
    validateField(passwordInput, passwordError);
  });

  // Reset form state when starting to type again after an error
  form.addEventListener("input", function (e) {
    if (submitButton.disabled) {
      submitButton.disabled = false;
      submitButton.textContent = "Sign In";
    }
    if (
      authAlert &&
      e.target.name !== "email" &&
      e.target.name !== "password"
    ) {
      authAlert.style.display = "none";
    }
  });
});
