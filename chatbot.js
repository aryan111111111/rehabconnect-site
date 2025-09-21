// Simple chatbot functionality

function getBotResponse(userInput) {
  var input = userInput.toLowerCase()

  if (
    input.includes("hour") ||
    input.includes("time") ||
    input.includes("open") ||
    input.includes("close") ||
    input.includes("timing")
  ) {
    return "Our clinic hours are:\nMonday to Saturday: 11:00 AM - 2:00 PM and 6:00 PM - 9:30 PM\nClosed on Sundays"
  }

  if (input.includes("location") || input.includes("address") || input.includes("where")) {
    return "We are located at:\n123 Wellness Road, Your City\nParking is available on-site. Contact us at 7768014940 for directions."
  }

  if (input.includes("service") || input.includes("treatment") || input.includes("therapy")) {
    return "We offer:\n• Joint Pain Therapy\n• Sciatica Treatment\n• Frozen Shoulder Care\n• Knee Pain & Osteoarthritis\n• Post-Surgery Rehabilitation\n• Sports Injury Recovery\n• Back Pain Management\n• Posture Correction"
  }

  if (input.includes("book") || input.includes("appointment") || input.includes("schedule")) {
    return "To book an appointment:\n1. Call us at 7768014940\n2. Use our online booking form\n3. Visit us in person\n\nWe recommend booking in advance as slots fill up quickly."
  }

  if (input.includes("doctor") || input.includes("shriya") || input.includes("about")) {
    return "Dr. Shriya is a licensed physiotherapist with over 4 years of experience in treating musculoskeletal and neurological conditions. She specializes in pain management, recovery, and mobility improvement."
  }

  if (input.includes("contact") || input.includes("phone") || input.includes("email")) {
    return "Contact Information:\nPhone: 7768014940\nEmail: patilshriya333@gmail.com\nAddress: 123 Wellness Road, Your City"
  }

  if (input.includes("hi") || input.includes("hello") || input.includes("hey")) {
    return "Hello! Welcome to Healing Hands Physiotherapy. How can I help you today?"
  }

  if (input.includes("thank") || input.includes("bye") || input.includes("goodbye")) {
    return "You're welcome! Feel free to contact us if you have any other questions. Have a great day!"
  }

  return "I can help you with information about:\n• Clinic hours\n• Our location\n• Services we offer\n• Booking appointments\n• Contact details\n• Doctor information\n\nWhat would you like to know?"
}

function askQuestion(question) {
  document.getElementById("question").value = question
  handleChatSubmit()
}

function handleChatSubmit() {
  var questionInput = document.getElementById("question")
  var question = questionInput.value.trim()

  if (!question) return

  var sendBtn = document.getElementById("sendBtn")
  var sendText = document.getElementById("sendText")
  var loadingSpinner = document.getElementById("loadingSpinner")
  var responseArea = document.getElementById("responseArea")
  var botResponse = document.getElementById("botResponse")

  // Show loading
  sendText.style.display = "none"
  loadingSpinner.style.display = "inline"
  sendBtn.disabled = true

  setTimeout(() => {
    var response = getBotResponse(question)
    botResponse.textContent = response
    responseArea.style.display = "block"

    // Hide loading
    sendText.style.display = "inline"
    loadingSpinner.style.display = "none"
    sendBtn.disabled = false

    // Clear input
    questionInput.value = ""

    // Scroll to response
    responseArea.scrollIntoView({ behavior: "smooth" })
  }, 1000)
}

// Initialize chatbot
document.addEventListener("DOMContentLoaded", () => {
  var chatForm = document.getElementById("chatForm")

  if (chatForm) {
    chatForm.addEventListener("submit", (e) => {
      e.preventDefault()
      handleChatSubmit()
    })
  }
})
