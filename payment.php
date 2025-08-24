<!DOCTYPE html>
<html lang="en">

<?php
$package = $_GET['package'] ?? '';
$total = $_GET['total'] ?? 0;
$adults = $_GET['adults'] ?? 0;
$children = $_GET['children'] ?? 0;
$companions = $_GET['companions'] ?? 0;
?>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Payment - TerraNova</title>
  <link href="https://fonts.googleapis.com/css2?family=Lato&family=Playfair+Display:wght@600&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    .confirm-button:disabled {
      cursor: not-allowed;
      background-color: #88aa99;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f7f6;
      margin: 0;
      padding: 0;
    }

    .companion-group {
      margin-bottom: 15px;
      border-bottom: 1px dashed #ccc;
      padding-bottom: 10px;
    }

    .add-button {
      background-color: #2c6e49;
      color: white;
      padding: 8px 14px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 0.95em;
      margin-top: 10px;
    }

    .add-button:hover {
      background-color: #1f4d37;
    }

    .payment-methods {
      display: flex;
      gap: 15px;
      margin: 15px 0;
      flex-wrap: wrap;
    }

    .payment-methods label {
      border: 2px solid #ccc;
      border-radius: 10px;
      padding: 10px;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 10px;
      background-color: #f9f9f9;
      transition: 0.3s;
    }

    .payment-methods input[type="radio"] {
      display: none;
    }

    .payment-methods input[type="radio"]:checked+img {
      border: 2px solid #2c6e49;
      border-radius: 5px;
    }

    .warning-box {
      background-color: #fff3cd;
      border-left: 4px solid #ffc107;
      padding: 10px;
      margin-top: 10px;
      border-radius: 5px;
      font-size: 0.9em;
    }

    .secure-badge {
      background-color: #e8f5e9;
      padding: 10px;
      border-left: 5px solid #2c6e49;
      font-size: 0.9em;
      margin-bottom: 20px;
      border-radius: 6px;
      color: #2c6e49;
    }

    .payment-layout {
      display: flex;
      flex-wrap: wrap;
      gap: 30px;
      max-width: 1100px;
      margin: 40px auto;
      padding: 20px;
    }

    .payment-summary {
      flex: 1;
      min-width: 280px;
      background-color: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .payment-form {
      flex: 2;
      min-width: 280px;
      background-color: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .address-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
    }

    .date-input {
      font-size: 1em;
      padding: 6px 10px;
      margin-left: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      color: #2c6e49;
      font-weight: 500;
    }

    .back-link {
      display: inline-block;
      margin-top: 20px;
      color: #2c6e49;
      text-decoration: underline;
    }

    .note-box {
      font-size: 0.9em;
      color: #444;
      background-color: #e7f3fe;
      padding: 10px;
      margin-top: 10px;
      border-left: 4px solid #2196F3;
      border-radius: 5px;
    }

    .form-buttons {
     display: flex;
     justify-content: center;
     align-items: center;
     gap: 20px;
    margin-top: 30px;
    flex-wrap: wrap;
    }


    .form-buttons button {
      font-size: 1em;
      padding: 10px 18px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    .confirm-button {
      background-color: #2c6e49;
      color: white;
    }

    .reset-button {
      background-color: #ccc;
      color: #333;
    }

    .error-message {
      color: #c0392b;
      font-size: 0.9em;
      margin-top: -10px;
      margin-bottom: 10px;
      display: none;
    }

    input:focus,
    select:focus,
    textarea:focus,
    button:focus {
      outline: 3px solid #66cc99;
      outline-offset: 2px;
    }

    @media screen and (max-width: 768px) {
      .payment-layout {
        padding: 10px;
        gap: 20px;
      }

      .payment-summary,
      .payment-form {
        padding: 20px;
      }

      .address-grid {
        grid-template-columns: 1fr;
      }

      .address-grid div[style*="grid-column: span 2"] {
        grid-column: span 1;
      }

      .payment-methods {
        justify-content: center;
      }

      .form-buttons {
        flex-direction: column;
      }

      .form-buttons button {
        width: 100%;
      }

      input[type="date"],
      input[type="month"],
      input[type="tel"],
      input[type="text"],
      input[type="email"],
      select {
        width: 100%;
        box-sizing: border-box;
        font-size: 16px; 
      }

      .date-input {
        width: 100%;
        margin-left: 0;
        margin-top: 5px;
      }

      #country-code {
        width: 120px;
      }

      #phone {
        flex: 1;
      }
    }
  </style>
</head>

<body>

  <header>
    <a href="account.html" class="login-btn">Login / Register</a>
    <h1>TerraNova Adventures</h1>
    <p>Secure your next journey</p>
    <nav>
      <a href="index.html">Home</a>
      <a href="packages.html">Packages</a>
      <a href="booking.html">Booking</a>
      <a href="contact.html">Contact</a>
      <a href="faq.html">FAQs</a>
    </nav>
  </header>

  <form action="thankyou.html" method="get" onsubmit="return confirmSubmission();">
    <main class="payment-layout">
      <div class="payment-summary">
        <h2>Order Summary</h2>
        <p><strong>Package:</strong> <span id="package-name"><?php echo htmlspecialchars($package); ?></span></p>
        <p><strong>Total Price:</strong> £<span id="total-price"><?php echo number_format($total, 2); ?></span></p>
        <p><strong>Preferred Start Date:</strong> 
          <input type="date" class="date-input" name="start_date" required>
        </p>
        <p><strong>Total Travellers:</strong> <span id="total-travellers"><?php echo $companions; ?></span></p>
        <p><strong>Adults:</strong> <span id="adult-count"><?php echo $adults; ?></span></p>
        <p><strong>Children:</strong> <span id="child-count"><?php echo $children; ?></span></p>
        <div class="secure-badge">🔒 Your payment is protected by a secure encrypted system.</div>
        <a href="booking.html" class="back-link">← Go back to Booking</a>
      </div>
  
      <div class="payment-form">
        <h2>Payment and Traveller Information</h2>
  
        <label for="fullname">Full Name:</label>
        <input type="text" id="fullname" name="fullname" placeholder="e.g. Jane Smith" required>
        <p class="error-message" id="name-error">Please enter your full name.</p>
  
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" placeholder="e.g. you@example.com" required>
        <p class="error-message" id="email-error">Please enter a valid email address.</p>
  
        <label>Are you travelling?</label>
        <select id="is-traveller">
          <option value="yes">Yes</option>
          <option value="no">No</option>
        </select>
  
        <div id="traveller-section">
          <h3>Traveller List</h3>
          <p class="note-box">Note: Children under 18 cannot be the booking person and must be accompanied by an adult.</p>
          <div id="traveller-list"></div>
          <button class="add-button" type="button" onclick="addTraveller()">+ Add Traveller</button>
          <div id="child-warning" class="warning-box" style="display:none">🚸 Children under 18 must be accompanied by an adult.</div>
        </div>
  
        <h3>Payment Method</h3>
        <div class="payment-methods">
            <label><input type="radio" name="pay-method" value="visa"><img src="img/visa.png" alt="Visa" height="30"></label>
            <label><input type="radio" name="pay-method" value="mastercard"><img src="img/mastercard.png" alt="Mastercard" height="30"></label>
            <label><input type="radio" name="pay-method" value="paypal"><img src="img/paypal.png" alt="PayPal" height="30"></label>
        </div>

  
        <label for="cardholder">Cardholder Name:</label>
        <input type="text" id="cardholder" name="cardholder" placeholder="Jane Smith" required>
  
        <label for="cardnumber">Card Number:</label>
        <input type="text" id="cardnumber" name="cardnumber" placeholder="1234 5678 9012 3456" maxlength="19" required>
        <p class="error-message" id="card-error">Please enter a valid card number.</p>
  
        <div class="address-grid">
          <div>
            <label for="expiry">Expiry Date:</label>
            <input type="month" id="expiry" name="expiry"required>
          </div>
          <div>
            <label for="cvv">CVV:</label>
            <input type="text" id="cvv" name="cvv" placeholder="e.g. 123" maxlength="3" required>
            <p class="error-message" id="cvv-error">CVV must be 3 digits.</p>
          </div>
        </div>
  
        <h3>Mailing Address</h3>
        <p class="note-box">We will send your invoice, package guide, and important travel notes to your home. Please ensure your address and phone number are accurate.</p>
  
        <div id="phone-container">
            <label for="phone">Phone Number:</label>
            <div style="display: flex; gap: 10px;flex-wrap: wrap;"">
              <select id="country-code" required>
                <option value="+44">🇬🇧 +44 (UK)</option>
                <option value="+1">🇺🇸 +1 (USA)</option>
                <option value="+33">🇫🇷 +33 (France)</option>
                <option value="+49">🇩🇪 +49 (Germany)</option>
                <option value="+86">🇨🇳 +86 (China)</option>
              </select>
              <input type="tel" id="phone" name="phone" placeholder="1234567890" required>
            </div>
          </div>
          <div><label>Postcode:</label><input type="text" id="postcode" name="postcode" required></div>
          <div><label>Country:</label><input type="text" id="country" name="country" required></div>
          <div><label>County:</label><input type="text" id="county" name="county" required></div>
          <div><label>City:</label><input type="text" id="city" name="city" required></div>
          <div style="grid-column: span 2;"><label>Street:</label><input type="text" id="street" name="street" required></div>
        </div>
  
        <div id="confirm-msg"></div>
      </div>
    </main>
    <div class="form-buttons">
         <button class="confirm-button" type="submit">Confirm Payment</button>
         <button class="reset-button" type="reset">Reset</button>
        </div>
  </form>  

  <footer>
    <p>&copy; 2025 TerraNova Adventures | All rights reserved |
      <a href="about.html" style="color:white; text-decoration:underline;">About</a> | 
      <a href="legal.html" style="color:white; text-decoration:underline;">Legal</a>
    </p>
    <p style="font-size: 0.85em; margin-top: 10px; color: #eee;">
  Note: This is a fictitious website developed for academic demonstration purposes only.
</p>
  </footer>

  <script>
    const params = new URLSearchParams(window.location.search);
    const totalTravellers = parseInt(params.get("companions")) || 0;
    const adultCount = parseInt(params.get("adults")) || totalTravellers;
    const childCount = parseInt(params.get("children")) || 0;
    let travellerCount = 0;

    document.getElementById("package-name").innerText = decodeURIComponent(params.get("package") || "");
    document.getElementById("total-price").innerText = parseFloat(params.get("total") || 0).toFixed(2);
    document.getElementById("total-travellers").innerText = totalTravellers;
    document.getElementById("adult-count").innerText = adultCount;
    document.getElementById("child-count").innerText = childCount;
    document.querySelector('input[name="package"]').value = decodeURIComponent(params.get("package") || "");
    document.querySelector('input[name="total"]').value = parseFloat(params.get("total") || 0).toFixed(2);
    document.querySelector('input[name="adults"]').value = adultCount;
    document.querySelector('input[name="children"]').value = childCount;

    function addTraveller() {
      const div = document.createElement("div");
      div.classList.add("companion-group");
      div.innerHTML = `
        <label>Traveller ${travellerCount + 1} Name:</label>
        <input type="text" name="traveller_names[]" required>
        <label>Traveller ${travellerCount + 1} Age:</label>
        <input type="number" name="traveller_ages[]" min="0" required oninput="checkChildWarning()">
      `;
      document.getElementById("traveller-list").appendChild(div);
      travellerCount++;
    }

    document.getElementById("is-traveller").addEventListener("change", function () {
      const section = document.getElementById("traveller-section");
      section.style.display = "block";
      travellerCount = 0;
      document.getElementById("traveller-list").innerHTML = "";
      if (this.value === "yes") {
        addTraveller();
      }
    });

    function checkChildWarning() {
      const inputs = document.querySelectorAll("#traveller-list input[type='number']");
      let show = false;
      inputs.forEach(input => {
        if (parseInt(input.value) < 18) show = true;
      });
      document.getElementById("child-warning").style.display = show ? "block" : "none";
    }

    function confirmSubmission() {
  const name = document.getElementById("fullname").value.trim();
  const email = document.getElementById("email").value.trim();

  if (!name || !email) {
    alert("⚠️ Please enter your full name and email.");
    return false;
  }

  return confirm("Do you want to proceed with the payment?");
}


    function showError(inputId, messageId, message) {
      const input = document.getElementById(inputId);
      const msg = document.getElementById(messageId);
      if (!input.checkValidity()) {
        msg.textContent = message;
        msg.style.display = "block";
      } else {
        msg.style.display = "none";
      }
    }
    
    document.getElementById("fullname").addEventListener("input", () => {
      showError("fullname", "name-error", "Full name must contain at least 2 characters.");
    });

    document.getElementById("email").addEventListener("input", () => {
      const emailField = document.getElementById("email");
      const errorField = document.getElementById("email-error");
      if (emailField.value.trim() === "") {
        errorField.textContent = "Please enter your email address.";
        errorField.style.display = "block";
      } else if (!emailField.checkValidity()) {
        errorField.textContent = "Please enter a valid email format (e.g. you@example.com).";
        errorField.style.display = "block";
      } else {
        errorField.style.display = "none";
      }
    });

    document.getElementById("cardnumber").addEventListener("input", () => {
      const card = document.getElementById("cardnumber");
      const cardMsg = document.getElementById("card-error");
      const regex = /^\d{4} ?\d{4} ?\d{4} ?\d{4}$/;
      if (!regex.test(card.value)) {
        cardMsg.textContent = "Card number must be 16 digits (e.g. 1234 5678 9012 3456)";
        cardMsg.style.display = "block";
      } else {
        cardMsg.style.display = "none";
      }
    });

    document.getElementById("cvv").addEventListener("input", () => {
      const cvv = document.getElementById("cvv");
      const cvvMsg = document.getElementById("cvv-error");
      if (!/^\d{3}$/.test(cvv.value)) {
        cvvMsg.textContent = "CVV must be exactly 3 digits.";
        cvvMsg.style.display = "block";
      } else {
        cvvMsg.style.display = "none";
      }
    });

  </script>
  </form>
</body>

</html>