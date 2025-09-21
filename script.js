// Simple JavaScript for basic interactions

// Smooth scrolling for anchor links
document.addEventListener("DOMContentLoaded", () => {
  // Add smooth scrolling to all links
  var links = document.querySelectorAll('a[href^="#"]')

  links.forEach((link) => {
    link.addEventListener("click", function (e) {
      e.preventDefault()

      var targetId = this.getAttribute("href")
      var targetSection = document.querySelector(targetId)

      if (targetSection) {
        targetSection.scrollIntoView({
          behavior: "smooth",
        })
      }
    })
  })

  // Add loading animation to buttons
  var buttons = document.querySelectorAll(".btn-primary, .btn-secondary")

  buttons.forEach((button) => {
    button.addEventListener("click", function () {
      // Add a simple loading effect
      var originalText = this.textContent
      this.textContent = "Loading..."
      this.style.opacity = "0.7"

      setTimeout(() => {
        button.textContent = originalText
        button.style.opacity = "1"
      }, 1000)
    })
  })

  // Simple fade-in animation for cards
  var cards = document.querySelectorAll(".card")

  var observerOptions = {
    threshold: 0.1,
    rootMargin: "0px 0px -50px 0px",
  }

  var observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = "1"
        entry.target.style.transform = "translateY(0)"
      }
    })
  }, observerOptions)

  cards.forEach((card) => {
    card.style.opacity = "0"
    card.style.transform = "translateY(20px)"
    card.style.transition = "opacity 0.6s ease, transform 0.6s ease"
    observer.observe(card)
  })
})

// Simple mobile menu toggle (if needed)
function toggleMobileMenu() {
  var nav = document.querySelector(".nav")
  nav.classList.toggle("mobile-open")
}

// Add some hover effects
document.addEventListener("DOMContentLoaded", () => {
  var serviceItems = document.querySelectorAll(".service-item")

  serviceItems.forEach((item) => {
    item.addEventListener("mouseenter", function () {
      this.style.transform = "translateY(-2px)"
    })

    item.addEventListener("mouseleave", function () {
      this.style.transform = "translateY(0)"
    })
  })
})
