// Mobile Menu Toggle
const mobileMenuBtn = document.querySelector(".mobile-menu-btn");
const navLinks = document.querySelector(".nav-links");

mobileMenuBtn.addEventListener("click", () => {
  navLinks.classList.toggle("active");
  mobileMenuBtn.innerHTML = navLinks.classList.contains("active")
    ? '<i class="fas fa-times"></i>'
    : '<i class="fas fa-bars"></i>';
});

// Navbar Scroll Effect
window.addEventListener("scroll", () => {
  const navbar = document.querySelector(".navbar");
  if (window.scrollY > 50) {
    navbar.classList.add("scrolled");
  } else {
    navbar.classList.remove("scrolled");
  }
});

// Back to Top Button
const backToTopBtn = document.querySelector(".back-to-top");

window.addEventListener("scroll", () => {
  if (window.scrollY > 300) {
    backToTopBtn.classList.add("active");
  } else {
    backToTopBtn.classList.remove("active");
  }
});

backToTopBtn.addEventListener("click", (e) => {
  e.preventDefault();
  window.scrollTo({
    top: 0,
    behavior: "smooth",
  });
});

// Smooth Scrolling for Anchor Links
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
  anchor.addEventListener("click", function (e) {
    e.preventDefault();

    const targetId = this.getAttribute("href");
    if (targetId === "#") return;

    const targetElement = document.querySelector(targetId);
    if (targetElement) {
      window.scrollTo({
        top: targetElement.offsetTop - 80,
        behavior: "smooth",
      });

      // Close mobile menu if open
      if (navLinks.classList.contains("active")) {
        navLinks.classList.remove("active");
        mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
      }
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
          window.location.href = "signin.php"; // Redirection vers signin.html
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
      window.location.href = "contact.php";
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
