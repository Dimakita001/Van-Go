<?php

$host = "localhost"; 
$username = "root";  
$password = "";      
$database = "van_go"; 

// Create a connection
$conn = new mysqli($host, $username, $password, $database);

// Check the connection para sa database 
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $message = $conn->real_escape_string($_POST['message']);
    $rating = (int) $_POST['rating'];

   // Handle file uploads
$imagePaths = [];
if (isset($_FILES['image-upload']) && count($_FILES['image-upload']['name']) > 0) {
    $uploadDir = "review_pictures/"; // Updated folder name
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true); // Create the new folder if it doesn't exist
    }

    foreach ($_FILES['image-upload']['tmp_name'] as $key => $tmpName) {
        $fileName = basename($_FILES['image-upload']['name'][$key]);
        $filePath = $uploadDir . uniqid() . "_" . $fileName;

        if (move_uploaded_file($tmpName, $filePath)) {
            $imagePaths[] = $filePath;
        }
    }
}


    // Convert image paths array to JSON for storage
    $images = json_encode($imagePaths);

    // Insert form data into the database
    $sql = "INSERT INTO reviews (name, message, rating, images) VALUES ('$name', '$message', $rating, '$images')";

    if ($conn->query($sql) === TRUE) {
        echo "
        <div style='text-align: center; font-size: 18px; margin-top: 20px;'>
            
            <p> Thank you For the Feedback !! </p>
            <p> hope to see you again !!! </P>
            
        </div>
        <script type='text/javascript'>
            setTimeout(function() {
                window.location.href = 'index.php';
            }, 5000); // 5000 milliseconds = 5 seconds
        </script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close the connection
$conn->close();
?>
