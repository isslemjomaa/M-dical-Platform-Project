document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("appointmentForm");
  if (!form) return;

  // Initialisation
  initDatePicker();
  initFormSubmission();

  function initDatePicker() {
    const dateInput = form.querySelector('input[type="date"]');
    if (dateInput) {
      dateInput.min = new Date().toISOString().split("T")[0];
    }
  }

  function initFormSubmission() {
    form.addEventListener("submit", async function (e) {
      e.preventDefault();

      const submitBtn = form.querySelector('button[type="submit"]');
      const originalContent = submitBtn.innerHTML;

      // État de chargement
      submitBtn.disabled = true;
      submitBtn.innerHTML = `
        <span class="spinner"></span>
        Envoi en cours...
      `;

      try {
        const formData = new FormData(form);
        const response = await fetch("book_appointment.php", {
          method: "POST",
          body: formData,
        });

        const result = await response.json();

        if (!response.ok) {
          throw new Error(result.message || "Erreur serveur");
        }

        if (result.success) {
          showSuccessAlert(result);
          form.reset();
        } else {
          throw new Error(result.message || "Erreur inconnue");
        }
      } catch (error) {
        showErrorAlert(error);
      } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalContent;
      }
    });
  }

  function showSuccessAlert(data) {
    Swal.fire({
      icon: "success",
      title: "Succès !",
      html: `
        <p>${data.message}</p>
        <p class="text-muted small">
          Votre numéro de suivi: <strong>RDV-${data.appointment_id}</strong>
        </p>
        <p>Le médecin vous confirmera ce rendez-vous par email.</p>
      `,
      confirmButtonText: "Fermer",
    });
  }

  function showErrorAlert(error) {
    Swal.fire({
      icon: "error",
      title: "Erreur",
      text: error.message,
      confirmButtonText: "OK",
    });
  }
});
