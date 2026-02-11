document.addEventListener("DOMContentLoaded", () => {
  // ========== SERVICES GRID ==========
  const services = [
    {
      title: "Dental Surgery",
      description:
        "Expert dental surgical procedures with advanced care and precision",
      iconPath: "image/tooth.png",
    },
    {
      title: "Orthopedic",
      description:
        "Specialized care for bones, joints, and musculoskeletal conditions",
      iconPath: "image/bone.png",
    },
    {
      title: "General Surgery",
      description:
        "Comprehensive surgical services with experienced specialists",
      iconPath: "image/hospital-bed.png",
    },
    {
      title: "Neurology",
      description: "Advanced diagnosis and treatment of neurological disorders",
      iconPath: "image/brain.png",
    },
    {
      title: "Dermatology",
      description:
        "Expert heart care with state-of-the-art diagnostic services",
      iconPath: "image/health.png",
    },
    {
      title: "Laboratory",
      description:
        "Advanced diagnostic testing with quick and accurate results",
      iconPath: "image/blood-test.png",
    },
    {
      title: "Women's Care",
      description:
        "Specialized healthcare services focused on women's wellness",
      iconPath: "image/femenine.png",
    },
    {
      title: "Diagnostics",
      description: "Comprehensive diagnostic services with modern equipment",
      iconPath: "image/magnetic-resonance.png",
    },
  ];

  const servicesGrid = document.querySelector(".services-grid");
  if (servicesGrid) {
    services.forEach((service) => {
      const card = document.createElement("div");
      card.className = "service-card";
      card.innerHTML = `
        <div class="service-icon">
          <img src="${service.iconPath}" alt="${service.title}">
        </div>
        <h3>${service.title}</h3>
        <p>${service.description}</p>
        <a href="#" class="learn-more">Learn More <span>→</span></a>
      `;
      servicesGrid.appendChild(card);
    });

    // Bloque les liens "Learn More"
    document.querySelectorAll(".learn-more").forEach((link) => {
      link.addEventListener("click", (e) => e.preventDefault());
    });
  }

  // ========== NAVIGATION ACTIVE ==========
  const navLinks = document.querySelectorAll(".nav-links a");
  const currentPath = window.location.pathname.split("/").pop();

  navLinks.forEach((link) => {
    const linkHref = link.getAttribute("href");
    if (linkHref === currentPath) {
      link.classList.add("active");
    } else {
      link.classList.remove("active");
    }

    // Redirection
    link.addEventListener("click", (e) => {
      e.preventDefault();
      const label = link.textContent.trim();

      switch (label) {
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
          window.location.href = "signin.php";
          break;
      }
    });
  });

  // ========== HERO BUTTONS ==========
  const heroButtons = document.querySelectorAll(".hero-buttons a");
  heroButtons.forEach((btn) => {
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      const text = btn.textContent.trim();
      if (text.includes("GET A DOCTOR")) {
        window.location.href = "doctors.php";
      } else if (text.includes("CONTACT NOW")) {
        window.location.href = "contact.php";
      }
    });
  });

  // ========== CTA & SERVICE BUTTONS ==========
  const appointmentBtn = document.querySelector(
    ".appointment-cta .btn-primary"
  );
  if (appointmentBtn) {
    appointmentBtn.addEventListener("click", (e) => {
      e.preventDefault();
      window.location.href = "contact.html";
    });
  }

  const seeMoreBtn = document.querySelector(".quality-content .btn-primary");
  if (seeMoreBtn) {
    seeMoreBtn.addEventListener("click", (e) => {
      e.preventDefault();
      window.location.href = "Aboutus.php";
    });
  }

  const doctorLinks = document.querySelectorAll(".doctor-link");
  doctorLinks.forEach((link) => {
    link.addEventListener("click", (e) => {
      e.preventDefault();
      window.location.href = "doctors.php";
    });
  });

  const serviceLinks = document.querySelectorAll(".service-link");
  serviceLinks.forEach((link) => {
    link.addEventListener("click", (e) => {
      e.preventDefault();
      window.location.href = "services.php";
    });
  });
  // ========== BOOKING FORM REDIRECTION ==========
  const bookingForm = document.getElementById("bookingForm");
  if (bookingForm) {
    bookingForm.addEventListener("submit", (e) => {
      e.preventDefault();

      const formData = new FormData(bookingForm);
      const service = formData.get("service");

      // Stocker les données pour une utilisation ultérieure
      sessionStorage.setItem(
        "bookingData",
        JSON.stringify({
          fullname: formData.get("fullname"),
          phone: formData.get("phone"),
          service: service,
        })
      );

      // Rediriger vers doctors.php avec le paramètre department
      window.location.href = `doctors.php?department=${service}`;
    });
  }
  // ========== FOOTER YEAR ==========
  const yearSpan = document.getElementById("year");
  if (yearSpan) {
    yearSpan.textContent = new Date().getFullYear();
  }

  // ========== MENU BURGER ==========
  const menuToggle = document.querySelector(".menu-toggle");
  const navMenu = document.querySelector(".nav-links");

  if (menuToggle && navMenu) {
    menuToggle.addEventListener("click", () => {
      navMenu.classList.toggle("active");

      const spans = menuToggle.querySelectorAll("span");
      spans[0].style.transform = navMenu.classList.contains("active")
        ? "rotate(45deg) translate(8px, 8px)"
        : "";
      spans[1].style.opacity = navMenu.classList.contains("active") ? "0" : "1";
      spans[2].style.transform = navMenu.classList.contains("active")
        ? "rotate(-45deg) translate(7px, -7px)"
        : "";
    });
  }

  // ========== COMPTEUR DE STATS ==========
  function animateValue(el, start, end, duration) {
    let startTime = null;
    const step = (timestamp) => {
      if (!startTime) startTime = timestamp;
      const progress = Math.min((timestamp - startTime) / duration, 1);
      const value = Math.floor(progress * (end - start) + start);

      el.textContent =
        end >= 1_000_000
          ? (value / 1_000_000).toFixed(1) + "M"
          : end >= 1000
          ? value.toLocaleString()
          : value;

      if (progress < 1) window.requestAnimationFrame(step);
    };
    window.requestAnimationFrame(step);
  }

  const statsSection = document.querySelector(".stats");
  if (statsSection) {
    const statsObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            const statNumbers = document.querySelectorAll(".stat-number");
            statNumbers.forEach((el) => {
              const end = parseInt(el.getAttribute("data-count"));
              animateValue(el, 0, end, 2000);
            });
            statsObserver.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.1 }
    );
    statsObserver.observe(statsSection);
  }

  // ========== SCROLL DOUX ==========
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute("href"));
      if (target) {
        target.scrollIntoView({ behavior: "smooth", block: "start" });
      }
    });
  });
});
