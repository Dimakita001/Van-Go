<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>www.VanGo.com</title>
    <link rel="stylesheet" href="StyleSheet.Css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
.autocomplete-suggestions {
    border: none;
    background: transparent;
    position: absolute;
    z-index: 1000;
    max-height: 180px;
    overflow-y: auto;
    width: 60%;
    font-size: 14px;
    margin-top: 2px;
    padding-left: 0;
    list-style: none;
    color: #222;
}
.autocomplete-suggestions li {
    padding: 6px 10px;
    cursor: pointer;
    color: #222;
}
.autocomplete-suggestions li:hover {
    background: #f0f0f0;
}
</style>
</head>

<body>
    <header class="header">
        <a href="index.php" class="logo">Van Go</a>
        <nav class="navbar">
            <a href="index.php" class="Active">HOME</a>
            <a href="Service.php">SERVICES</a>
            <a href="Contacts.php">CONTACT</a>
        </nav>
        <div class="login">
           
        </div>
    </header>
    <div class="CostumerBody">
    <div class="Costumerform-container">
    <h1>Customer Information Form</h1>
    <form action="submit_form.php" method="POST" enctype="multipart/form-data" onsubmit="clearForm(event)">

                 
            <!-- Name -->
            <label for="name">Name (Last, First M.):</label>
            <input type="text" id="name" name="name" placeholder="Last, First M." required>

            <!-- Company Name (optional) -->
            <label for="company_name">Company Name (Optional):</label>
            <input type="text" id="company_name" name="company_name" placeholder="Company Name">

            <!-- Address -->
            <label for="address">Address:</label>
            <input type="text" id="address" name="address" placeholder="e.g., House No. Street Village, City" required>
            <span id="address-error" style="color: red; display: none;">Please enter a valid address in the format: House No. Street Village, City</span>
            

            <label for="contact_info">Contact Information</label>
            <div id="contact_info">
                 <!-- Phone Number Input (Mobile) -->
                 <label for="phone_number">Phone Number (Mobile):</label>
                 <input type="tel"id="phone_number"name="phone_number"pattern="09[0-9]{9}"placeholder="e.g. 09123456789">

                 <!-- Telephone Number Input (Landline) -->
                 <label for="telephone_number">Telephone Number (Landline):</label>
                 <input type="tel"id="telephone_number"name="telephone_number"pattern="(?:\+63|0)[2-9][0-9]{6,7}"placeholder="e.g. (02) 8123456">
            </div>


            <!-- ID for verification and discount -->
           <label for="id">ID for Verification and Discount (Senior, Student, Repeat Customer):</label>
           <input type="file" id="id" name="id" accept="image/*" required>
           <div id="image-preview"></div>


           <!-- pickup location -->
           <label for="pickup_location">Pick up Location (Any point in Rizal, except Talim Island or any island in Rizal):</label>
           <input type="text" id="pickup_location" name="pickup_location" placeholder="e.g., House No. Street Village, City" required>
           <span id="pickup-location-error" style="color: red; display: none;">Please enter a valid address in the format: Street Village, City</span>
            
            <!-- Land mark -->
            <label for="pickup_landmark">Pickup Landmark (Optional):</label>
            <input type="text" id="pickup_landmark" name="pickup_landmark" placeholder="Describe the pickup landmark">


             <!-- Drop off location -->
            <label for="dropoff_location">Drop off Location (Exact Address):</label>
            <input type="text" id="dropoff_location" name="dropoff_location" placeholder="e.g., House No. Street Village, City/ Street Village, City" required onchange="calculateTotalAmount()">
            <span id="dropoff-location-error" style="color: red; display: none;">Please enter a valid address in the format: Street Village, City</span>



              <!-- Rent Date -->
           <label for="rent_date">Rent Date and Time:</label>
           <input type="datetime-local" id="rent_date" name="rent_date" required onchange="updateReturnDate()" min="" />


          <!-- Return Date -->
          <label for="return_date">Return Date:</label>
          <input type="date" id="return_date" name="return_date" required min=" />
           
            <!-- Service Type -->
            <label for="service_type">Service Type:</label>
            <select id="service_type" name="service_type" onchange="calculateTotalAmount()"required>
            <option value="none"hidden disabled selected>Select Type Of Service</option>
              <option value="regular">Regular Service</option>
              <option value="rush">Rush Service </option>
            </select>


            <!-- Service Option -->
            <label for="service_option">Service Option:</label>
            <select id="service_option" name="service_option" required onchange="toggleServiceOptions(); calculateTotalAmount()">
                <option value="none"hidden disabled selected>Select Type Of Service Option</option>
                <option value="van_rental">Van Rental</option>
                <option value="cargo_shipment">Cargo Shipment</option>
            </select>

            <!-- Van options for rental/service -->
            <div id="van_options" class="service-options">
                <label for="van_model">Van Model (If Van Service or Rental):</label>
                <select id="van_model" name="van_model" onchange="calculateTotalAmount()">
                <option value=""hidden disabled selected>Select Van Model</option>
                    <option value="nissan_nv350">Nissan NV350</option>
                    <option value="toyota_hiace">Toyota Hi Ace</option>
                </select>
            </div>

            <!-- Cargo options for shipment -->
            <div id="cargo_options" class="service-options" style="display: none;">
                <label for="cargo_model">Cargo Model (If Shipment Cargo):</label>
                <select id="cargo_model" name="cargo_model" onchange="calculateTotalAmount()">
                    <option value="mitsubishi_l300">Mitsubishi L300</option>
                </select>
            </div>

    
            <!-- Discount Option -->
            <label for="discount_option">Discount Option:</label>
            <select id="discount_option" name="discount_option" onchange="calculateTotalAmount()"required>
                <option value=""hidden disabled selected>Select Discount</option>
                <option value="none">None</option>
                <option value="senior">Senior (30%)</option>
                <option value="student">Student (20%)</option>
                <option value="repeat_customer">Repeat Customer (15%)</option>
            </select>


          <label for="payment_method">Payment Method</label>
<select id="payment_method" name="payment_method" required onchange="togglePaymentOptions()">
  <option value="none"hidden disabled selected>Select Payment Method</option>
  <option value="e_wallet">E-wallet</option>
  <option value="credit_card">Credit/Debit Card</option>
</select>

<!-- Dynamic Payment Details based on Payment Method -->
<div id="payment_details">
  <label for="payment_detail_input" id="payment_label" style="display: none;">Transaction Details</label>
  <input type="text" id="payment_detail_input" name="payment_detail_input" placeholder="Enter details based on payment method" required style="display: none;">
  
  <!-- QR Code Section (Only show for E-wallet) -->
  <div id="qr_code_section" style="display: none;">
    <div id="qr_code_container">
      <img src="IMAGE/Gcash_QR_code.png" alt="QR Code for Payment" id="qr_code" style="width: 250px; height: 250px; padding: 10px auto;" />
    </div>
  </div>
</div>

            
            <!-- Total Amount (PHP) -->
            <label for="initial_amount">Initial Amount (12%):</label>
            <input type="number" id="initial_amount" name="initial_amount" readonly>

            <!-- Submit Button -->
            <button type="submit">Submit</button>

        </form>
        </div>
        </div>

    

    <script>
    // Toggle the visibility of van and cargo options based on service choice
    function toggleServiceOptions() {
        const serviceOption = document.getElementById('service_option').value;
        const vanOptions = document.getElementById('van_options');
        const cargoOptions = document.getElementById('cargo_options');

        if (serviceOption === 'van_rental') {
            vanOptions.style.display = 'block';
            cargoOptions.style.display = 'none';
        } else if (serviceOption === 'cargo_shipment') {
            vanOptions.style.display = 'none';
            cargoOptions.style.display = 'block';
        } else if (serviceOption === 'none') {
            vanOptions.style.display = 'none';
            cargoOptions.style.display = 'none';
        }
    }

    // Rates for locations (as per your reference)
    const locationRates = {
        'manila': 4000,
        'laguna': 4000,
        'cavite': 3000,
        'batangas': 4000,
        'tagaytay': 4500,
        'bulacan': 3000,
        'pampanga': 3000,
        'subic': 4000,
        'quezon': 5500,
        'legaspi': 6000,
        'bicol': 6000,
        'la_union': 5000,
        'baguio': 5000,
        'sagada': 6000,
        'banaue': 6000,
        'ilocos_sur': 6000,
        'ilocos_norte': 6000
    };

    // Prices for service options
    const vehiclePrices = {
        'mitsubishi_l300': 2500, // Cargo Vehicle
        'toyota_hiace': 2000, // Van rental/service
        'nissan_nv350': 2000 // Van rental/service
    };

    // Function to validate pickup location
    function validatePickupLocation() {
        const pickupLocation = document.getElementById('pickup_location').value.toLowerCase();
        const invalidLocations = ["talim island", "any island in rizal"]; // Add more locations if necessary

        // Check if the pickup location contains invalid terms
        for (let location of invalidLocations) {
            if (pickupLocation.includes(location)) {
                alert("Please enter a valid pickup location within Rizal (excluding Talim Island or any island in Rizal).");
                return false; // Invalid location
            }
        }
        return true; // Valid location
    }

    // Add the validation check on form submission
    document.querySelector('form').addEventListener('submit', function(event) {
        if (!validatePickupLocation()) {
            event.preventDefault(); // Prevent form submission if invalid location
        }
    });

    window.onload = function() {
        toggleServiceOptions(); // Hide/show options based on initial selection
        calculateTotalAmount();

        // Add event listeners after window load
        document.getElementById('dropoff_location').addEventListener('change', calculateTotalAmount);
        document.getElementById('service_type').addEventListener('change', calculateTotalAmount);
        document.getElementById('service_option').addEventListener('change', calculateTotalAmount);
        document.getElementById('van_model').addEventListener('change', calculateTotalAmount);
        document.getElementById('cargo_model').addEventListener('change', calculateTotalAmount);
        document.getElementById('discount_option').addEventListener('change', calculateTotalAmount);

        // Set up rent date logic
        const now = new Date();
        const formattedNow = now.toISOString().slice(0, 16); // Keeps date and time up to minutes
        document.getElementById('rent_date').setAttribute('min', formattedNow);

        document.getElementById('rent_date').addEventListener('change', function() {
            const rentDate = this.value;
            document.getElementById('return_date').setAttribute('min', rentDate);
        });

        document.getElementById('service_type').addEventListener('change', function() {
            const rentDateField = document.getElementById('rent_date');
            const serviceType = this.value;
            const rentDate = new Date(rentDateField.value);

            if (serviceType === "rush") {
                const minDate = new Date(now);
                minDate.setHours(minDate.getHours() + 4); // Set to 4 hours from now
                const tomorrow = new Date();
                tomorrow.setDate(tomorrow.getDate() + 1);
                tomorrow.setHours(0, 0, 0, 0);

                if (rentDate < minDate) {
                    alert("For Rush Service, the rent date must be at least 4 hours from now.");
                    rentDateField.value = formattedNow; // Reset the field
                } else if (rentDate >= tomorrow) {
                    alert("For Rush Service, rent date cannot be tomorrow.");
                    rentDateField.value = formattedNow; // Reset the field
                }
            } else if (serviceType === "regular") {
                const minDate = new Date(now);
                minDate.setDate(minDate.getDate() + 1); // Set to tomorrow

                if (rentDate < minDate) {
                    alert("For Regular Service, rent date must be at least 1 day in advance.");
                    rentDateField.value = formattedNow; // Reset the field
                }
            }
        });
    };

    // Function to calculate total amount
    function calculateTotalAmount() {
        const dropoffLocationElement = document.getElementById('dropoff_location');
        if (!dropoffLocationElement) return; // Exit if the element doesn't exist

        const dropoffLocation = dropoffLocationElement.value;
        let baseAmount = 0;

        // Get base amount from location rates
        for (let city in locationRates) {
            if (dropoffLocation.toLowerCase().includes(city)) {
                baseAmount = locationRates[city];
                break;
            }
        }

        if (baseAmount === 0) {
            alert("Please enter a valid drop-off location.");
            return;
        }

        const serviceOption = document.getElementById('service_option').value;
        const serviceType = document.getElementById('service_type').value;
        const vehicleModel = document.getElementById(serviceOption === 'van_rental' ? 'van_model' : 'cargo_model').value;
        const discountOption = document.getElementById('discount_option').value;

        const rentDate = new Date(document.getElementById('rent_date').value);
        const returnDate = new Date(document.getElementById('return_date').value);

        if (isNaN(rentDate) || isNaN(returnDate)) {
            alert("Please ensure both rent and return dates are valid.");
            return;
        }

        const rentDuration = Math.ceil((returnDate - rentDate) / (1000 * 3600 * 24));

        let vehiclePrice = vehiclePrices[vehicleModel];
        baseAmount += vehiclePrice;

        let discount = 0;
        if (discountOption === 'senior') {
            discount = 0.30;
        } else if (discountOption === 'student') {
            discount = 0.20;
        } else if (discountOption === 'repeat_customer') {
            discount = 0.15;
        }

        let rushCharge = 0;
        if (serviceType === 'rush') {
            const currentTime = new Date();
            const rentTime = new Date(rentDate);
            if (rentTime.setHours(rentTime.getHours()) >= currentTime.setHours(currentTime.getHours() + 4) && rentTime.toDateString() === currentTime.toDateString()) {
                rushCharge = 500;
            }
        }

        const totalAmount = (baseAmount * rentDuration) - (baseAmount * rentDuration * discount) + rushCharge;
        const initialAmount = totalAmount * 0.12;

        document.getElementById('initial_amount').value = initialAmount.toFixed(2);
        document.getElementById('total_amount').value = totalAmount.toFixed(2);
    }

   // Function to update the payment details and QR code based on selected payment method
   function togglePaymentOptions() {
    const paymentMethod = document.getElementById('payment_method').value;
    const paymentDetailInput = document.getElementById('payment_detail_input');
    const qrCodeSection = document.getElementById('qr_code_section');
    const paymentLabel = document.getElementById('payment_label');

    if (paymentMethod === 'e_wallet') {
        paymentLabel.style.display = 'block';
        paymentDetailInput.style.display = 'block';
        paymentDetailInput.required = true;
        paymentDetailInput.placeholder = "Please put the reference number here";
        qrCodeSection.style.display = 'block'; // Show QR Code section for E-wallet
    } else if (paymentMethod === 'credit_card') {
        paymentLabel.style.display = 'block';
        paymentDetailInput.style.display = 'block';
        paymentDetailInput.required = true;
        paymentDetailInput.placeholder = "Please put the card number here";
        qrCodeSection.style.display = 'none'; // Hide QR section for credit card
    } else {
        paymentLabel.style.display = 'none';
        paymentDetailInput.style.display = 'none';
        paymentDetailInput.required = false;
        qrCodeSection.style.display = 'none'; // Hide QR section when no payment method selected
    }
}
// for Address , Pick up Location and Drop off location address verification 
document.getElementById("address").addEventListener("blur", function() {
    const address = this.value;
    const regex = /^[A-Za-z0-9\s\.\-\'\,]+(,\s[A-Za-z0-9\s\.\-\'\,]+)*,\s[A-Za-z\s\.\-\'\,]+$/; 
    const errorMessage = document.getElementById("address-error");

    if (!regex.test(address)) {
        errorMessage.style.display = "block";  // Show error message if format is incorrect
    } else {
        errorMessage.style.display = "none";  // Hide error message if format is correct
    }
});

document.getElementById("address").addEventListener("input", function() {
    const address = this.value;
    const regex = /^[A-Za-z0-9\s\.\-\'\,]+(,\s[A-Za-z0-9\s\.\-\'\,]+)*,\s[A-Za-z\s\.\-\'\,]+$/;
    const errorMessage = document.getElementById("address-error");

    if (regex.test(address)) {
        errorMessage.style.display = "none"; // Hide error on input change if format is correct
    }
});

const addressRegex = /^[A-Za-z0-9\s\.\-\'\,]+(,\s[A-Za-z0-9\s\.\-\'\,]+)*,\s[A-Za-z\s\.\-\'\,]+$/;

document.getElementById("pickup_location").addEventListener("blur", function() {
    const pickup_location = this.value;
    const errorMessage = document.getElementById("pickup-location-error");

    if (!addressRegex.test(pickup_location)) {
        errorMessage.style.display = "block"; // Show error if the format is incorrect
    } else {
        errorMessage.style.display = "none"; // Hide error if the format is correct
    }
});

document.getElementById("pickup_location").addEventListener("input", function() {
    const pickup_location = this.value;
    const errorMessage = document.getElementById("pickup-location-error");

    if (addressRegex.test(pickup_location)) {
        errorMessage.style.display = "none"; // Hide error message on real-time valid input
    }
});

document.getElementById("dropoff_location").addEventListener("blur", function() {
    const dropoff_location = this.value;
    const errorMessage = document.getElementById("dropoff-location-error");

    if (!addressRegex.test(dropoff_location)) {
        errorMessage.style.display = "block"; // Show error if the format is incorrect
    } else {
        errorMessage.style.display = "none"; // Hide error if the format is correct
    }
});

document.getElementById("dropoff_location").addEventListener("input", function() {
    const dropoff_location = this.value;
    const errorMessage = document.getElementById("dropoff-location-error");

    if (addressRegex.test(dropoff_location)) {
        errorMessage.style.display = "none"; // Hide error message on real-time valid input
    }
});
// ID Preview 
document.getElementById('id').addEventListener('change', function(event) {
    const files = event.target.files;
    const preview = document.getElementById('image-preview');
    preview.innerHTML = ""; // Clear previous previews

    Array.from(files).forEach(file => {
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.width = '100px';
                img.style.margin = '5px';
                img.style.borderRadius = '5px';
                img.style.boxShadow = '0 0 5px rgba(0, 0, 0, 0.3)';
                preview.appendChild(img);
            };
            reader.readAsDataURL(file);
        }
    });
});

// Clear Form with in  4 mins ETA
function clearForm(event) {
    console.log('clearForm triggered!');

    // Allow the form to submit
    const form = event.target;

   
    setTimeout(() => {
        form.reset();
        console.log('Form cleared after submission!');

        // Reset dynamically updated fields
        document.getElementById('qr_code_section').style.display = 'none';
        document.getElementById('payment_detail_input').style.display = 'none';
        document.getElementById('payment_label').style.display = 'none';
        document.getElementById('van_options').style.display = 'none';
        document.getElementById('cargo_options').style.display = 'none';

        // Reset amount fields
        document.getElementById('initial_amount').value = '';
        document.getElementById('total_amount').value = '';

      
    }, 240000); // 4-mins delay
}

// Autocomplete setup
function setupAutocomplete(inputId, errorId) {
    const input = document.getElementById(inputId);
    const errorSpan = document.getElementById(errorId);

    // Create a Bootstrap-styled suggestion box
    let suggestionBox = document.createElement('ul');
    suggestionBox.className = 'list-group position-absolute w-100';
    suggestionBox.style.zIndex = '1000';
    suggestionBox.style.display = 'none';

    // Make sure the parent is position-relative for absolute dropdown
     const wrapper = document.createElement('div');
      wrapper.classList.add('position-relative');
      input.parentNode.insertBefore(wrapper, input);
      wrapper.appendChild(input);
      wrapper.appendChild(errorSpan);

    // Insert the suggestion box after the error span
    errorSpan.parentNode.insertBefore(suggestionBox, errorSpan.nextSibling);

    input.addEventListener('input', function() {
        const query = input.value;
        if (query.length < 3) {
            suggestionBox.style.display = 'none';
            return;
        }
        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&addressdetails=1&countrycodes=ph`)
            .then(response => response.json())
            .then(data => {
                suggestionBox.innerHTML = '';
                data.slice(0, 5).forEach(item => {
                    const li = document.createElement('li');
                    li.className = 'list-group-item list-group-item-action';
                    li.textContent = item.display_name;
                    li.onclick = () => {
                        input.value = item.display_name;
                        suggestionBox.style.display = 'none';
                        input.dispatchEvent(new Event('input')); // trigger validation
                    };
                    suggestionBox.appendChild(li);
                });
                suggestionBox.style.display = data.length ? 'block' : 'none';
            });
    });

    document.addEventListener('click', function(e) {
        if (e.target !== input) suggestionBox.style.display = 'none';
    });
}

// Initialize autocomplete for all three fields
setupAutocomplete('address', 'address-error');
setupAutocomplete('pickup_location', 'pickup-location-error');
setupAutocomplete('dropoff_location', 'dropoff-location-error');
</script>

</body>
</html>