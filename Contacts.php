<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>www.VanGo.com/Contacts</title>
    <link rel="stylesheet" href="StyleSheet.Css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600&display=swap" rel="stylesheet">
</head>
<body>
    <header class="header"> 

        <a href="index.php" class="logo">Van Go</a>

        <nav class="navbar">

            <a href="index.php" >HOME</a>
            <a href="Service.php">SERVICES</a>
            <a href="Contacts.php" class="Active">CONTACT</a>

        </nav>

        <div class="login">
            <a href="NewCostumer.php">
                <button class="login-btn">RENT NOW</button>
            </a>
           
        </div>
        
    </header>
    <section class="contact-us">
        <h2>Contact Us</h2>
        <p>We'd love to hear from you! Reach out to us using the form below or the contact details provided.</p>
        
        <div class="contact-container">
            <!-- Contact Form -->
            <form class="contact-form" action="Feedback_form.php" method="post">
                <label for="name">Your Name:</label>
                <input type="text" id="name" name="name" placeholder=" Mang Jose G. Osmenia " required>
                
                <label for="email">Your Email:</label>
                <input type="email" id="email" name="email" placeholder=" Mang.jose@gmail.com " required>
                
                <label for="message">Message:</label>
                <textarea id="message" name="message" rows="12" placeholder="Write your message" required></textarea>
                
                <button type="submit" class="submit-btn">Send Message</button>
            </form>
    
            <!-- Contact Details -->
            <div class="contact-details">
                <h3>Our Contact Info:</h3>
                <p><strong>Email:</strong> 
                    <a href="mailto:info@example.com">www.VanGo@gmail.com </a>
                </p>
                <p><strong>Phone:</strong> 
                    <a href="tel:+639319935597">+63 9319935597</a>
                </p>
                <p><strong>Address: 521 bilibiran Binangonan, Rizal.</strong> 
                    <button class="toggle-map">Show Map</button>
                </p>
                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3862.7259568423274!2d121.17400557186753!3d14.500414986961305!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397c3fe080c18dd%3A0x652584e7c942a2e0!2sMontevilla%20Subdivision!5e0!3m2!1sen!2sph!4v1755567129180!5m2!1sen!2sph"
                        width="100%" 
                        height="450" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                
                
            </div>
            
        </div>
    </section>
    <script>
        document.querySelector(".toggle-map").addEventListener("click", function() {
            const mapContainer = document.querySelector(".map-container");
            if (mapContainer.style.display === "none") {
                mapContainer.style.display = "block";
                this.textContent = "Hide Map";
            } else {
                mapContainer.style.display = "none";
                this.textContent = "Show Map";
            }
        });
    </script>
    
    


    <div class="footer">
        <div class="footer-container">
            <p>This website was created solely for educational purposes.</p>
        </div>
    </div>
    
    
</body>
</html>