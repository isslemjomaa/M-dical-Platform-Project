document.addEventListener("DOMContentLoaded", () => {
  // 1. Initialisation des éléments DOM
  const yearSpan = document.getElementById("year");
  const navLinks = document.querySelectorAll(".nav-links a");

  // 2. Mise à jour de l'année dans le footer
  if (yearSpan) {
    yearSpan.textContent = new Date().getFullYear();
  }

  // 3. Mise en surbrillance du lien actif
  const currentPath = window.location.pathname.split("/").pop();
  navLinks.forEach((link) => {
    const linkPath = link.getAttribute("href").split("/").pop();
    link.classList.toggle("active", linkPath === currentPath);
  });

  // 4. Initialisation des icônes Lucide
  if (typeof lucide !== "undefined") {
    lucide.createIcons();
  }

  // 5. Form submission handling
  const appointmentForm = document.getElementById("appointmentForm");
  if (appointmentForm) {
    appointmentForm.addEventListener("submit", async function (e) {
      e.preventDefault();

      // Show loading state
      const submitBtn = this.querySelector('button[type="submit"]');
      const originalBtnText = submitBtn.textContent;
      submitBtn.innerHTML = '<span class="spinner"></span> Envoi en cours...';
      submitBtn.disabled = true;

      try {
        // Get form data
        const formData = new FormData(this);

        // Send data to server
        const response = await fetch("book_appointment.php", {
          method: "POST",
          body: formData,
        });

        // Check if request was successful
        if (!response.ok) {
          throw new Error("Erreur lors de la soumission");
        }

        // Parse JSON response
        const result = await response.json();

        if (result.success) {
          // Show beautiful success message
          Swal.fire({
            title: "Demande envoyée !",
            html: `
              <div style="text-align: center;">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" fill="#4CAF50"/>
                </svg>
                <p style="margin-top: 20px; font-size: 18px;">
                  Votre demande de rendez-vous a été envoyée avec succès.
                </p>
                <p style="color: #666; margin-top: 10px;">
                  Vous recevrez une confirmation par email sous peu.
                </p>
              </div>
            `,
            confirmButtonText: "OK",
            confirmButtonColor: "#4CAF50",
            customClass: {
              popup: "custom-swal-popup",
            },
          });

          this.reset();
        } else {
          throw new Error(
            result.message || "Erreur lors de la prise de rendez-vous"
          );
        }
      } catch (error) {
        // Show error message
        Swal.fire({
          title: "Erreur",
          text: error.message,
          icon: "error",
          confirmButtonText: "OK",
          confirmButtonColor: "#F44336",
        });
        console.error("Erreur:", error);
      } finally {
        // Reset button state
        submitBtn.textContent = originalBtnText;
        submitBtn.disabled = false;
      }
    });
  }

  // 6. Newsletter form handling
  const newsletterForm = document.querySelector(".newsletter-form");
  if (newsletterForm) {
    newsletterForm.addEventListener("submit", function (e) {
      e.preventDefault();

      Swal.fire({
        title: "Merci !",
        html: `
          <div style="text-align: center;">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" fill="#2196F3"/>
            </svg>
            <p style="margin-top: 20px; font-size: 18px;">
              Vous êtes maintenant abonné à notre newsletter !
            </p>
          </div>
        `,
        confirmButtonText: "Super !",
        confirmButtonColor: "#2196F3",
      });

      this.reset();
    });
  }

  // 7. Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute("href"));
      if (target) {
        target.scrollIntoView({
          behavior: "smooth",
          block: "start",
        });
      }
    });
  });

  // 8. Ajout des styles d'animation dynamiquement
  const style = document.createElement("style");
  style.textContent = `
    .spinner {
      display: inline-block;
      width: 1rem;
      height: 1rem;
      border: 2px solid currentColor;
      border-radius: 50%;
      border-right-color: transparent;
      animation: spin 0.75s linear infinite;
      margin-right: 0.5rem;
    }
    @keyframes spin {
      to { transform: rotate(360deg); }
    }
  `;
  document.head.appendChild(style);
});
