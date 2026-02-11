// Initialize the page
document.addEventListener("DOMContentLoaded", () => {
  const doctorsGrid = document.getElementById("doctorsGrid");
  const departmentBtns = document.querySelectorAll(".department-btn");
  const newsletterForm = document.querySelector(".newsletter-form");
  const yearSpan = document.getElementById("year");

  // Set current year in footer
  yearSpan.textContent = new Date().getFullYear();

  // Form Submissions (Booking Form & Newsletter Form)
  const bookingForm = document.querySelector(".booking-form");
  if (bookingForm) {
    bookingForm.addEventListener("submit", (e) => {
      e.preventDefault();
      alert("Thank you for your booking request! We will contact you shortly.");
      bookingForm.reset();
    });
  }
});

// Form Submissions (Booking Form & Newsletter Form)
const bookingForm = document.querySelector(".booking-form");
if (bookingForm) {
  bookingForm.addEventListener("submit", (e) => {
    e.preventDefault();
    alert("Thank you for your booking request! We will contact you shortly.");
    bookingForm.reset();
  });
}

const newsletterForm = document.querySelector(".newsletter-form");
if (newsletterForm) {
  newsletterForm.addEventListener("submit", (e) => {
    e.preventDefault();
    alert("Thank you for subscribing to our newsletter!");
    newsletterForm.reset();
  });
}

// Smooth Scrolling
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

document.addEventListener("DOMContentLoaded", function () {
  // Gestion de la navigation
  const navLinks = document.querySelectorAll(".nav-links a");

  navLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
      e.preventDefault();

      // Retirer la classe active de tous les liens
      navLinks.forEach((item) => item.classList.remove("active"));

      // Ajouter la classe active au lien cliqué
      this.classList.add("active");

      // Redirection vers les pages correspondantes
      const linkText = this.textContent.trim();

      switch (linkText) {
        case "Home":
          window.location.href = "interface1.php";
          break;
        case "About":
          window.location.href = "Aboutus.php";
          break;
        case "Service":
          window.location.href = "services.php";
          break;
        case "Doctor":
          window.location.href = "doctors.php";
          break;
        case "Sign In":
          // Ici vous pouvez ajouter la logique pour la connexion
          break;
        default:
          break;
      }
    });
  });

  // Gestion des boutons dans le hero section
  const heroButtons = document.querySelectorAll(".hero-buttons a");

  heroButtons.forEach((button) => {
    button.addEventListener("click", function (e) {
      e.preventDefault();

      const buttonText = this.textContent.trim();

      if (buttonText.includes("GET A DOCTOR")) {
        window.location.href = "doctors.php";
      } else if (buttonText.includes("CONTACT NOW")) {
        window.location.href = "contact.php";
      }
    });
  });

  // Gestion du bouton "GET AN APPOINTMENT"
  const appointmentBtn = document.querySelector(
    ".appointment-cta .btn-primary"
  );
  if (appointmentBtn) {
    appointmentBtn.addEventListener("click", function (e) {
      e.preventDefault();
      window.location.href = "contact.html";
    });
  }

  // Gestion du bouton "See More" dans la section Quality Healthcare
  const seeMoreBtn = document.querySelector(".quality-content .btn-primary");
  if (seeMoreBtn) {
    seeMoreBtn.addEventListener("click", function (e) {
      e.preventDefault();
      window.location.href = "Aboutus.php";
    });
  }

  // Gestion des liens "Learn More" dans la section Doctors
  const doctorLinks = document.querySelectorAll(".doctor-link");
  doctorLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
      e.preventDefault();
      window.location.href = "doctors.php";
    });
  });

  // Gestion des liens "Learn More" dans la section Services
  const serviceLinks = document.querySelectorAll(".service-link");
  serviceLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
      e.preventDefault();
      window.location.href = "services.php";
    });
  });

  // Mise à jour de l'année dans le footer
  document.getElementById("year").textContent = new Date().getFullYear();
});
