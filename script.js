// ==========================
// Login Form Validation
// ==========================
document.getElementById('loginForm')?.addEventListener('submit', function (e) {
  const email = document.getElementById('email').value.trim();
  const password = document.getElementById('password').value;
  if (email === "" || password === "") {
    alert("Please fill in both email and password.");
    e.preventDefault();
  }
});

// ==========================
// Registration Form Validation
// ==========================
document.getElementById('registerForm')?.addEventListener('submit', function (e) {
  const email = document.getElementById('email').value.trim();
  const password = document.getElementById('password').value;
  const confirm = document.getElementById('confirm').value;
  const name = document.getElementById('name').value.trim();

  if (name === "") {
    alert("Full Name is required.");
    e.preventDefault();
    return;
  }
  if (!/^[^@]+@[^@]+\.[^@]+$/.test(email)) {
    alert("Please enter a valid email address.");
    e.preventDefault();
    return;
  }
  if (password.length < 6) {
    alert("Password must be at least 6 characters long.");
    e.preventDefault();
    return;
  }
  if (password !== confirm) {
    alert("Passwords do not match.");
    e.preventDefault();
  }
});

// ==========================
// Show/Hide Password Toggle
// ==========================
document.querySelectorAll("input[type='password']").forEach(input => {
  const toggle = document.createElement('span');
  toggle.textContent = "👁️👁️";
  toggle.style.cursor = "pointer";
  toggle.style.marginLeft = "10px";
  toggle.addEventListener("click", () => {
    input.type = input.type === "password" ? "text" : "password";
    toggle.textContent = input.type === "password" ? "👁️👁️" : "🙈";
  });
  input.parentNode.insertBefore(toggle, input.nextSibling);
});

// ==========================
// Load Requests (View Requests Page)
// ==========================
document.addEventListener("DOMContentLoaded", function () {
  const container = document.getElementById("requests-container");
  if (container) {
    fetch("viewrequest.php?t=" + new Date().getTime())
      .then(res => res.text())
      .then(data => {
        container.innerHTML = data;

        document.querySelectorAll(".donate-btn").forEach(button => {
          button.addEventListener("click", function () {
            const requestCard = this.closest(".request-card");
            const requestId = requestCard.dataset.requestId;
            const modal = document.getElementById("eligibility-modal");
            modal.dataset.requestId = requestId;
            openModal();
          });
        });
      })
      .catch(error => {
        container.innerHTML = "<p>Failed to load blood requests.</p>";
        console.error("Error:", error);
      });
  }
});

// ==========================
// Modal Logic
// ==========================
function openModal() {
  document.getElementById("eligibility-modal").style.display = "block";
}

function closeModal() {
  document.getElementById("eligibility-modal").style.display = "none";
}

// ==========================
// Confirm Donation
// ==========================
function submitConfirmation() {
  if (!document.getElementById("agree-checkbox").checked) {
    alert("You must confirm the eligibility agreement to donate.");
    return;
  }

  const modal = document.getElementById("eligibility-modal");
  const requestId = modal.dataset.requestId;

  fetch("confirm_donation.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify({ request_id: requestId }),
  })
    .then(res => res.text())
    .then(data => {
      alert(data);
      closeModal();
    })
    .catch(error => {
      alert("Failed to confirm donation.");
      console.error("Error:", error);
    });
}

// ==========================
// Close Modal on Outside Click
// ==========================
window.onclick = function (event) {
  const modal = document.getElementById("eligibility-modal");
  if (event.target === modal) {
    modal.style.display = "none";
  }
};

// ==========================
// Load Your Requests (My Requests Page)
// ==========================
document.addEventListener("DOMContentLoaded", function () {
  const yourContainer = document.getElementById("your-requests-container");
  if (yourContainer) {
    fetch("myrequest.php")
      .then(res => res.text())
      .then(data => {
        yourContainer.innerHTML = data;
      })
      .catch(error => {
        yourContainer.innerHTML = "<p>❌ Failed to load your requests.</p>";
        console.error("Error loading your requests:", error);
      });
  }
});


// ==========================
// Load Your Donations Page
// ==========================
document.addEventListener("DOMContentLoaded", function () {
  const donationContainer = document.getElementById("your-donations-container");
  if (donationContainer) {
    fetch("yourdonation.php")
      .then(res => res.text())
      .then(data => {
        donationContainer.innerHTML = data;
      })
      .catch(error => {
        donationContainer.innerHTML = "<p>❌ Failed to load your donations.</p>";
        console.error("Donation load error:", error);
      });
  }
});
