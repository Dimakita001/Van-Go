<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>www.VanGo.com/Quotes</title>
    <link rel="stylesheet" href="StyleSheet.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600&display=swap" rel="stylesheet">
   
    <!-- Free Address Autocomplete using OpenStreetMap Nominatim -->
    <style>

    .autocomplete-suggestions {
    border: 1px solid #ccc;
    background: #ffffffce;
    position: absolute;
    z-index: 1000;
    max-height: 180px;
    overflow-y: auto;
    width: 30%;         /* match input width */
    font-size: 14px;
    margin-top: 2px;
    padding-left: 0;
    list-style: none;
    color: #222;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

    .autocomplete-suggestions li {
        padding: 6px 10px;
        cursor: pointer;
        color: #222;
    }
    .autocomplete-suggestions li:hover {
        background: #f0f0f0;
        transition: ease 0.6s;
    }

    #dropoff-location-error {
        display: block;
        margin-bottom: 2px;
    }
    </style>
</head>
<body>
    <header class="header">
        <a href="index.php" class="logo">Van Go</a>
        <nav class="navbar">
            <a href="index.php">HOME</a>
            <a href="Service.php" class="Active">SERVICES</a>
            <a href="Contacts.php">CONTACT</a>
        </nav>
        <div class="login">
            <a href="NewCostumer.php"><button class="login-btn">RENT NOW</button></a>
        </div>
    </header>

    <div class="Quota-container">
        <div class="calculationform">
            <form id="quoteForm" method="POST">
                <label for="service">Service Type:</label>
                <select name="service" id="service" onchange="toggleVanType()">
                    <option value="van_rental">Van Rental</option>
                    <option value="cargo_delivery">Cargo Delivery</option>
                </select>

                <label for="van_type" id="van_type_label" style="display:none;">Van Type:</label>
                <select name="van_type" id="van_type" style="display:none;">
                    <option value="Nissan NV350">Nissan NV350</option>
                    <option value="Toyota Hi Ace">Toyota Hi Ace</option>
                </select>

                <!-- Drop-off Location (Exact Address) -->
                <label for="dropoff_location">Drop-off Location (Exact Address):</label>
                <div class="position-relative" style="width:100%;">
                    <input type="text" id="dropoff_location" name="dropoff_location" class="form-control" placeholder="e.g., House No. Street Village, City" required>
                    <span id="dropoff-location-error" style="color: red; display: none;">Please enter a valid address in the format: Street Village, City</span>
                    <!-- The suggestion box will be inserted here by JS -->
                </div>

                <label for="duration">Duration (in days):</label>
                <input type="number" id="duration" name="duration" required>

                <label for="discount">Need a Discount?</label>
                <select name="discount" id="discount">
                    <option value="none">No Discount</option>
                    <option value="repeat">Loyal Customer (15%)</option>
                    <option value="senior">Senior Citizen (30%)</option>
                    <option value="student">Student (20%)</option>
                </select>

                <input type="submit" value="Get Quote">
            </form>
        </div>

        <!-- Output box on the right -->
        <div class="output-box">
            <h2>Quote Summary</h2>
            <p style="color: #222;" id="quoteMessage">Your quotation will appear here.</p>

            <div class="Quotebtns">
                <br>
                <a href="NewCostumer.php">Rent now</a>
            </div>
        </div>
    </div>

    <script>
        function toggleVanType() {
            const service = document.getElementById('service').value;
            const vanTypeLabel = document.getElementById('van_type_label');
            const vanType = document.getElementById('van_type');

            if (service === 'van_rental') {
                vanTypeLabel.style.display = 'block';
                vanType.style.display = 'block';
            } else {
                vanTypeLabel.style.display = 'none';
                vanType.style.display = 'none';
            }
        }

        // Validate drop-off location
        document.getElementById("dropoff_location").addEventListener("blur", function() {
            const dropoff_location = this.value;
            const errorMessage = document.getElementById("dropoff-location-error");
            const addressRegex = /^[A-Za-z0-9\s\.\-\'\,]+(,\s[A-Za-z0-9\s\.\-\'\,]+)*,\s[A-Za-z\s\.\-\'\,]+$/;

            if (!addressRegex.test(dropoff_location)) {
                errorMessage.style.display = "block";
            } else {
                errorMessage.style.display = "none";
            }
        });

        document.getElementById("quoteForm").addEventListener("submit", function(event) {
            event.preventDefault();
            const formData = new FormData(this);
            fetch('calculate_quote.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                document.getElementById('quoteMessage').innerText = data;
            })
            .catch(error => console.error('Error:', error));
        });

        document.addEventListener('DOMContentLoaded', toggleVanType);

            (function() {
    const input = document.getElementById('dropoff_location');
    const errorSpan = document.getElementById('dropoff-location-error');

    // wrap input + error together
    const wrapper = document.createElement('div');
    wrapper.classList.add('position-relative');
    input.parentNode.insertBefore(wrapper, input);
    wrapper.appendChild(input);
    wrapper.appendChild(errorSpan);

    // suggestion box
    let suggestionBox = document.createElement('ul');
    suggestionBox.className = 'autocomplete-suggestions';
    suggestionBox.style.display = 'none';
    wrapper.appendChild(suggestionBox);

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
                            li.textContent = item.display_name;
                            li.onclick = () => {
                                input.value = item.display_name;
                                suggestionBox.style.display = 'none';
                            };
                            suggestionBox.appendChild(li);
                        });
                        suggestionBox.style.display = data.length ? 'block' : 'none';
                    });
            });

            document.addEventListener('click', function(e) {
                if (e.target !== input) suggestionBox.style.display = 'none';
            });
        })();
    </script>

    <div class="footer">
        <div class="footer-container">
            <p>This website was created solely for educational purposes.</p>
        </div>
    </div>
</body>
</html>
