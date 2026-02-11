document.addEventListener("DOMContentLoaded", () => {
  // ========== INITIALISATION DES ÉLÉMENTS ==========
  const doctorsGrid = document.getElementById("doctorsGrid");
  const departmentBtns = document.querySelectorAll(".department-btn");
  const newsletterForm = document.getElementById("newsletterForm");
  const yearSpan = document.getElementById("year");
  const navLinks = document.querySelectorAll(".nav-links a");
  const mobileMenuBtn = document.querySelector(".mobile-menu-btn");
  const navMenu = document.querySelector(".nav-links");

  // ========== FONCTIONS UTILITAIRES ==========
  // Animation des chiffres (stats)
  function animateValue(el, start, end, duration) {
    let startTime = null;
    const step = (timestamp) => {
      if (!startTime) startTime = timestamp;
      const progress = Math.min((timestamp - startTime) / duration, 1);
      const value = Math.floor(progress * (end - start) + start);

      el.textContent =
        end >= 1000000
          ? `${(value / 1000000).toFixed(1)}M`
          : value.toLocaleString();

      if (progress < 1) window.requestAnimationFrame(step);
    };
    window.requestAnimationFrame(step);
  }

  // Filtrage des médecins
  function filterDoctors(department) {
    const doctorCards = document.querySelectorAll(".doctor-card");

    doctorCards.forEach((card) => {
      const cardDept = card.dataset.department;
      const shouldShow = department === "all" || cardDept === department;

      card.style.display = shouldShow ? "block" : "none";
      if (shouldShow) {
        card.style.animation = "fadeIn 0.5s ease-out";
      }
    });
  }

  // Gestion du département depuis l'URL
  function handleDepartmentFromURL() {
    const urlParams = new URLSearchParams(window.location.search);
    const department = urlParams.get("department");

    if (department) {
      const targetBtn = Array.from(departmentBtns).find(
        (btn) => btn.dataset.department === department
      );

      if (targetBtn) {
        setTimeout(() => {
          targetBtn.click();
          doctorsGrid?.scrollIntoView({ behavior: "smooth", block: "start" });
        }, 100);
      }

      // Récupération des données de réservation
      const bookingData = sessionStorage.getItem("bookingData");
      if (bookingData) {
        console.log("Données de réservation:", JSON.parse(bookingData));
        sessionStorage.removeItem("bookingData");
      }
    }
  }

  // ========== GESTION DES ÉVÉNEMENTS ==========
  // Boutons de filtre
  departmentBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      departmentBtns.forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");
      filterDoctors(btn.dataset.department);
    });
  });

  // Newsletter
  if (newsletterForm) {
    newsletterForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const emailInput = newsletterForm.querySelector('input[type="email"]');
      const submitBtn = newsletterForm.querySelector('button[type="submit"]');

      if (
        !emailInput?.value ||
        !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value)
      ) {
        Swal.fire(
          "Erreur",
          "Veuillez entrer une adresse email valide",
          "error"
        );
        return;
      }

      const originalBtnText = submitBtn.innerHTML;
      submitBtn.innerHTML = '<span class="spinner"></span> Envoi en cours...';
      submitBtn.disabled = true;

      try {
        const response = await fetch("subscribe_newsletter.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({
            email: emailInput.value,
            user_id: newsletterForm.dataset.userId || null,
          }),
        });

        const data = await response.json();
        if (!response.ok)
          throw new Error(data.message || "Échec de l'abonnement");

        Swal.fire("Succès!", "Vous êtes abonné à notre newsletter", "success");
        newsletterForm.reset();
      } catch (error) {
        Swal.fire("Erreur", error.message, "error");
      } finally {
        submitBtn.innerHTML = originalBtnText;
        submitBtn.disabled = false;
      }
    });
  }

  // Menu mobile
  if (mobileMenuBtn && navMenu) {
    mobileMenuBtn.addEventListener("click", () => {
      navMenu.classList.toggle("active");
      mobileMenuBtn
        .querySelector("i")
        .setAttribute(
          "data-lucide",
          navMenu.classList.contains("active") ? "x" : "menu"
        );
      lucide.createIcons();
    });
  }

  // Navigation
  navLinks.forEach((link) => {
    link.addEventListener("click", (e) => {
      if (link.hash) {
        e.preventDefault();
        document.querySelector(link.hash)?.scrollIntoView({
          behavior: "smooth",
        });
      }
    });
  });

  // ========== INITIALISATIONS ==========
  // Mise à jour de l'année
  if (yearSpan) yearSpan.textContent = new Date().getFullYear();

  // Activation du filtre depuis l'URL
  handleDepartmentFromURL();

  // Icônes Lucide
  if (typeof lucide !== "undefined") lucide.createIcons();

  // Styles dynamiques
  const style = document.createElement("style");
  style.textContent = `
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .doctor-card {
      opacity: 0;
      animation: fadeIn 0.5s ease-out forwards;
    }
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
