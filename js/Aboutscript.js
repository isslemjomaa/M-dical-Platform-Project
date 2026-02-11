// Stats Counter Animation
function animateValue(element, start, end, duration) {
  let startTimestamp = null;
  const step = (timestamp) => {
    if (!startTimestamp) startTimestamp = timestamp;
    const progress = Math.min((timestamp - startTimestamp) / duration, 1);
    const current = Math.floor(progress * (end - start) + start);

    if (end >= 1000000) {
      element.textContent = (current / 1000000).toFixed(1) + "M";
    } else if (end >= 1000) {
      element.textContent = current.toLocaleString();
    } else {
      element.textContent = current;
    }

    if (progress < 1) {
      window.requestAnimationFrame(step);
    }
  };

  window.requestAnimationFrame(step);
}

// Intersection Observer for Stats
const statsObserver = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const statNumbers = document.querySelectorAll(".stat-number");
        statNumbers.forEach((stat) => {
          const end = parseInt(stat.getAttribute("data-count"));
          animateValue(stat, 0, end, 2000); // Animation duration of 2 seconds
        });
        statsObserver.unobserve(entry.target); // Stop observing after animation
      }
    });
  },
  { threshold: 0.1 }
);

// Observe stats section
const statsSection = document.querySelector(".stats");
if (statsSection) {
  statsObserver.observe(statsSection);
}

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
        window.location.href = "doctors.html";
      } else if (buttonText.includes("CONTACT NOW")) {
        window.location.href = "contact.html";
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
      window.location.href = "Aboutus.html";
    });
  }

  // Gestion des liens "Learn More" dans la section Doctors
  const doctorLinks = document.querySelectorAll(".doctor-link");
  doctorLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
      e.preventDefault();
      window.location.href = "doctors.html";
    });
  });

  // Gestion des liens "Learn More" dans la section Services
  const serviceLinks = document.querySelectorAll(".service-link");
  serviceLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
      e.preventDefault();
      window.location.href = "services.html";
    });
  });

  // Mise à jour de l'année dans le footer
  document.getElementById("year").textContent = new Date().getFullYear();
});
