// Appointment form validation (simple submit to PHP/MySQL)
document.addEventListener("DOMContentLoaded", () => {
  var appointmentForm = document.getElementById("appointmentForm");

  if (appointmentForm) {
    appointmentForm.addEventListener("submit", function (e) {
      var name = document.getElementById("name").value.trim();
      var age = parseInt(document.getElementById("age").value);
      var mobile = document.getElementById("mobile").value.trim();
      var complaint = document.getElementById("complaint").value.trim();

      // Basic validation
      if (!name || !age || !mobile || !complaint) {
        alert(" Please fill in all fields");
        e.preventDefault();
        return;
      }

      if (age < 1 || age > 120) {
        alert(" Please enter a valid age between 1 and 120");
        e.preventDefault();
        return;
      }

      if (!/^[0-9]{10}$/.test(mobile)) {
        alert(" Please enter a valid 10-digit mobile number");
        e.preventDefault();
        return;
      }

      // ✅ If all checks pass → allow form to submit to submit_appointment.php
      // No e.preventDefault() here
    });
  }
});
