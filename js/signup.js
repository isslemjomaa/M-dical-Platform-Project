document.addEventListener("DOMContentLoaded", () => {
  // Initialize Lucide icons
  lucide.createIcons();

  // DOM References
  const form = document.getElementById("signupForm");
  const steps = document.querySelectorAll(".form-step");
  const progress = document.getElementById("progress");
  const stepIndicators = document.querySelectorAll(".step");
  const userTypeCards = document.querySelectorAll(".user-type-card");
  const prevBtn = document.getElementById("prevBtn");
  const nextBtn = document.getElementById("nextBtn");
  const submitBtn = document.getElementById("submitBtn");
  const formUserType = document.getElementById("formUserType");
  const patientFields = document.getElementById("patientFields");
  const doctorFields = document.getElementById("doctorFields");
  const passwordInput = document.querySelector('input[name="password"]');
  const confirmPasswordInput = document.querySelector(
    'input[name="confirmPassword"]'
  );
  const photoInput = document.querySelector('input[name="doctorPhoto"]');
  const photoPreview = document.getElementById("photoPreview");
  const btnRemovePhoto = document.querySelector(".btn-remove-photo");
  const uploadArea = document.querySelector(".upload-area");

  // Current step tracker
  let currentStep = 0;

  // Initialize UI
  updateUI();

  // User type selection
  userTypeCards.forEach((card) => {
    card.addEventListener("click", function () {
      // Update UI
      userTypeCards.forEach((c) => c.classList.remove("active"));
      this.classList.add("active");

      // Update hidden input
      const userType = this.dataset.type;
      formUserType.value = userType;
      document.getElementById("userTypeError").textContent = "";

      // Show/hide relevant fields on step 3
      if (userType === "patient") {
        patientFields.style.display = "block";
        doctorFields.style.display = "none";

        // Make doctor fields not required
        toggleRequiredFields(doctorFields, false);
        toggleRequiredFields(patientFields, true);
      } else {
        patientFields.style.display = "none";
        doctorFields.style.display = "block";

        // Make patient fields not required
        toggleRequiredFields(patientFields, false);
        toggleRequiredFields(doctorFields, true);
      }
    });
  });

  // Helper function to toggle required attribute on fields
  function toggleRequiredFields(container, required) {
    const inputs = container.querySelectorAll("input, select, textarea");
    inputs.forEach((input) => {
      if (input.name !== "bloodGroup") {
        // Blood group is optional
        input.required = required;
      }
    });
  }

  // Photo upload handling
  if (photoInput) {
    photoInput.addEventListener("change", handleFileUpload);

    // Drag and drop functionality
    uploadArea.addEventListener("click", () => photoInput.click());

    uploadArea.addEventListener("dragover", (e) => {
      e.preventDefault();
      uploadArea.classList.add("dragover");
    });

    uploadArea.addEventListener("dragleave", () => {
      uploadArea.classList.remove("dragover");
    });

    uploadArea.addEventListener("drop", (e) => {
      e.preventDefault();
      uploadArea.classList.remove("dragover");

      if (e.dataTransfer.files.length) {
        photoInput.files = e.dataTransfer.files;
        handleFileUpload();
      }
    });

    // Remove photo button
    btnRemovePhoto.addEventListener("click", () => {
      photoInput.value = "";
      photoPreview.src = "";
      photoPreview.classList.add("hidden");
      btnRemovePhoto.classList.add("hidden");
    });
  }

  function handleFileUpload() {
    const file = photoInput.files[0];

    if (file) {
      // Validate file type and size
      const validTypes = ["image/jpeg", "image/png"];
      const maxSize = 2 * 1024 * 1024; // 2MB

      if (!validTypes.includes(file.type)) {
        showError(photoInput, "Seuls les formats JPG et PNG sont acceptés");
        photoInput.value = "";
        return;
      }

      if (file.size > maxSize) {
        showError(photoInput, "La taille maximale est de 2MB");
        photoInput.value = "";
        return;
      }

      // Preview the image
      const reader = new FileReader();
      reader.onload = function (e) {
        photoPreview.src = e.target.result;
        photoPreview.classList.remove("hidden");
        btnRemovePhoto.classList.remove("hidden");
      };
      reader.readAsDataURL(file);

      // Clear any error
      clearError(photoInput);
    }
  }

  // Password validation
  if (passwordInput) {
    passwordInput.addEventListener("input", validatePassword);
    confirmPasswordInput.addEventListener("input", validateConfirmPassword);
  }

  function validatePassword() {
    const password = passwordInput.value;
    const requirements = document.querySelectorAll(".password-requirements li");

    // Check each requirement
    const checks = {
      length: password.length >= 8,
      uppercase: /[A-Z]/.test(password),
      lowercase: /[a-z]/.test(password),
      number: /\d/.test(password),
      special: /[@$!%*?&]/.test(password),
    };

    // Update UI for each requirement
    requirements.forEach((req) => {
      const requirement = req.dataset.requirement;
      req.classList.toggle("valid", checks[requirement]);
    });

    // Validate if all requirements are met
    const isValid = Object.values(checks).every((check) => check);

    if (!isValid && password.length > 0) {
      showError(passwordInput, "Le mot de passe ne respecte pas les exigences");
    } else {
      clearError(passwordInput);
    }

    return isValid;
  }

  function validateConfirmPassword() {
    const password = passwordInput.value;
    const confirmPassword = confirmPasswordInput.value;

    if (password !== confirmPassword && confirmPassword.length > 0) {
      showError(confirmPasswordInput, "Les mots de passe ne correspondent pas");
      return false;
    } else {
      clearError(confirmPasswordInput);
      return true;
    }
  }

  // Form navigation
  prevBtn.addEventListener("click", () => navigateForm(-1));
  nextBtn.addEventListener("click", () => navigateForm(1));

  function navigateForm(direction) {
    // Validate current step before proceeding
    if (direction > 0 && !validateStep()) {
      return;
    }

    // Calculate new step
    const newStep = currentStep + direction;

    // Boundary check
    if (newStep < 0 || newStep >= steps.length) {
      return;
    }

    // Update current step
    currentStep = newStep;

    // Update UI
    updateUI();
  }

  function validateStep() {
    let isValid = true;
    const currentStepEl = steps[currentStep];

    // Clear all errors in current step
    currentStepEl.querySelectorAll(".error-message").forEach((el) => {
      el.textContent = "";
    });

    // Validation for specific steps
    switch (currentStep) {
      case 0: // User Type
        if (!formUserType.value) {
          document.getElementById("userTypeError").textContent =
            "Veuillez sélectionner un type d'utilisateur";
          isValid = false;
        }
        break;

      case 1: // Basic Information
        // Validate required fields
        currentStepEl.querySelectorAll("[required]").forEach((field) => {
          if (!validateField(field)) {
            isValid = false;
          }
        });

        // Validate email format
        const emailField = currentStepEl.querySelector('input[type="email"]');
        if (
          emailField &&
          emailField.value &&
          !validateEmail(emailField.value)
        ) {
          showError(emailField, "Format d'email invalide");
          isValid = false;
        }
        break;

      case 2: // Specific Information
        // Validate visible fields based on user type
        const fieldsContainer =
          formUserType.value === "patient" ? patientFields : doctorFields;

        fieldsContainer.querySelectorAll("[required]").forEach((field) => {
          if (!validateField(field)) {
            isValid = false;
          }
        });

        // Special validation for doctor photo
        if (
          formUserType.value === "doctor" &&
          photoInput &&
          photoInput.required &&
          !photoInput.files.length
        ) {
          const errorEl =
            photoInput.parentElement.querySelector(".error-message") ||
            photoInput.parentElement.nextElementSibling;
          errorEl.textContent = "La photo professionnelle est requise";
          isValid = false;
        }
        break;

      case 3: // Security
        if (!validatePassword()) {
          isValid = false;
        }

        if (!validateConfirmPassword()) {
          isValid = false;
        }
        break;
    }

    return isValid;
  }

  function validateField(field) {
    // Skip validation for hidden fields
    if (isHidden(field)) {
      return true;
    }

    if (!field.value.trim()) {
      showError(field, "Ce champ est obligatoire");
      return false;
    }

    clearError(field);
    return true;
  }

  function isHidden(el) {
    const style = window.getComputedStyle(el);
    return (
      style.display === "none" ||
      style.visibility === "hidden" ||
      el.offsetParent === null
    );
  }

  function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
  }

  function showError(field, message) {
    const errorEl = field.parentElement.querySelector(".error-message");
    if (errorEl) {
      errorEl.textContent = message;
    }
    field.classList.add("invalid");
  }

  function clearError(field) {
    const errorEl = field.parentElement.querySelector(".error-message");
    if (errorEl) {
      errorEl.textContent = "";
    }
    field.classList.remove("invalid");
  }

  function updateUI() {
    // Show/hide steps
    steps.forEach((step, index) => {
      step.classList.toggle("active", index === currentStep);
    });

    // Update progress bar
    const progressWidth = (currentStep / (steps.length - 1)) * 100;
    progress.style.width = `${progressWidth}%`;

    // Update step indicators
    stepIndicators.forEach((indicator, index) => {
      indicator.classList.toggle("active", index <= currentStep);
    });

    // Show/hide navigation buttons
    prevBtn.style.display = currentStep > 0 ? "block" : "none";
    nextBtn.style.display = currentStep < steps.length - 1 ? "block" : "none";
    submitBtn.style.display =
      currentStep === steps.length - 1 ? "block" : "none";
  }

  // Form submission
  form.addEventListener("submit", function (e) {
    if (!validateStep()) {
      e.preventDefault();
      return;
    }

    // Disable submit button to prevent double submission
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner"></span> Traitement...';
  });
});
