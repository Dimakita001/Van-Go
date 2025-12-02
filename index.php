<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>www.VanGo.com</title>
    <link rel="stylesheet" href="StyleSheet.Css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600&display=swap" rel="stylesheet">
</head>
<style>
   .home {
    background-image: url('IMAGE/Orig01.jpg'); /* Use your 4K image */
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    width: 100%;
    height: 100vh;
    display: flex;
    justify-content: flex-start;
    align-items: center;
}
</style>
<body>
    <header class="header">
       
        <a href="index.php" class="logo">
           <img src="IMAGE/logo01.png" alt="Van Go Logo"
            style="height: 80px;width:80px;vertical-align:middle;margin-right:8px; border: none;">
           Van Go</a>


        <nav class="navbar">

            <a href="index.php" class="Active">HOME</a>
            <a href="Service.php">SERVICES</a>
            <a href="Contacts.php">CONTACT</a>

        </nav>

        <div class="login">
            <a href="NewCostumer.php">
                <button class="login-btn">RENT NOW</button>
            </a>
           
        </div>
        
    </header>

<Section class = "container">
    <div class="slider slides1">
    <div class="home">
        <div class="home-content">
            <H1 style="color: beige;">Van Go</H1>
            <h2>From Rizal to Anywhere in Luzon – Vans Ready,<br> We've Got You Covered!</h2>
            <div class="btns">
                <br>
                <a href="Service.php">Check our fleet</a>
               
            </div>
        </div>
    </div>
    </div>
    
        <div class="slider slides2">
            
            <div class="abouthome-content">
                <H1>About Us</H1>
                <br>
                <br>
                <div>
                <H2>Van Go</H2>
                <br>
                <h2>Your Trusted Transportation Partner in Rizal !!!</h2>
                <br>
                <p>at Van Go , we specialize in reliable van rentals and transportation services across Luzon.</p>
                <br>
                <p>Whether you’re looking to move goods or need a ride for a group, 
                    our diverse fleet and customer-first approach make us the go-to choice for both individuals and businesses.</p>
                </div>
                <br>
                <div>
                    <br>
                    <br>
                    <h2>Founded by Mr. Mark Levin Limpante along side with Ms. Czarina Mae Viray and Mr. Patrick Saato , Van Go.</h2>
                    <br>
                    <p>Was born from a passion for providing convenient and affordable transportation solutions.</p>
                    <p>With years of experience in the transportation and logistics industry,
                         we understand the importance of timely deliveries, safety, and customer satisfaction</p> <br>
                         <p>We take pride in offering not only high-quality vans
                             but also exceptional customer service, ensuring that every trip is smooth, stress-free, and reliable.</p>
    
                         </div>
            </div>    
        </div>
        <div class="slider slides3">
        <div class="review-section">
        <h2>Customer Reviews</h2>
        <p>Here's what our customers have to say about our services:</p>
        <div class="reviews">
            <div class="review-card">
            <h3>John Deling</h3>
            <p class="rating">⭐⭐⭐⭐⭐</p>
            <p class="review-text">"VanGo made my trip stress-free! Highly recommend their services for anyone traveling around Luzon."</p>
            </div>
            <div class="review-card">
            <h3>Jane Cavarubias</h3>
            <p class="rating">⭐⭐⭐⭐</p>
            <p class="review-text">"Very reliable and punctual. The van was clean and the driver was friendly. Will definitely use their service again!"</p>
            </div>
            <div class="review-card" >
            <h3>Mark Rivera</h3>
            <p class="rating">⭐⭐⭐⭐</p>
            <p class="review-text">"Affordable prices, they truly care about their customers!"</p>
            </div>
            <div class="review-card" >
            <h3>Sarah Cy</h3>
            <p class="rating">⭐⭐⭐</p>
            <p class="review-text">"Great experience! The service was quick, and the driver was very professional. Highly recommend!"</p>
            </div>

        </div>
        </div>
        </div>

        <div class="slider slides4">
    <div class="review-form">
        <h2>Leave a Review</h2>
        <form action="submit_review.php" method="POST" enctype="multipart/form-data">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" placeholder="Your Name" required>

            <label for="message">Message</label>
            <textarea id="message" name="message" placeholder="Write your review here..." rows="5" required></textarea>

            <label for="rating">Rating (1-10)</label>
            <input type="number" id="rating" name="rating" min="1" max="10" required>
            <div class="rating-display">Rating: <span id="rating-text"></span></div>

            <label for="image-upload">Upload Picture/Album</label>
            <input type="file" id="image-upload" name="image-upload[]" accept="image/*" multiple>
            <div id="image-preview" style="display: flex; flex-wrap: wrap; margin-top: 10px;"></div>

            <button type="submit">Submit Review</button>
        </form>
        <script>
            // Rating Display Logic
            document.getElementById('rating').addEventListener('input', function() {
                let rating = this.value;
                let ratingText = '';
                if (rating >= 1 && rating <= 2) ratingText = '1 Star';
                else if (rating >= 3 && rating <= 4) ratingText = '2 Stars';
                else if (rating >= 5 && rating <= 6) ratingText = '3 Stars';
                else if (rating >= 7 && rating <= 8) ratingText = '4 Stars';
                else if (rating >= 9 && rating <= 10) ratingText = '5 Stars';
                document.getElementById('rating-text').innerText = ratingText;
            });

            // Image Preview Logic
            document.getElementById('image-upload').addEventListener('change', function(event) {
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
        </script>
    </div>
</div>

    
    </Section>
    <div class="footer">
        <div class="footer-container">
            <p>This website was created solely for educational purposes.</p>
        </div>
    </div>
    
    
</body>
</html>