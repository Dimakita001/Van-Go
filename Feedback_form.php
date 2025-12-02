<?php

$host = "localhost"; 
$username = "root";  
$password = "";     
$database = "van_go"; 

// connection
$conn = new mysqli($host, $username, $password, $database);

// verification
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $message = $conn->real_escape_string($_POST['message']);

    // Insert form data into the database
    $sql = "INSERT INTO feedback_form (name, email, message) VALUES ('$name', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "
    <div style='text-align: center; font-size: 18px; margin-top: 20px;'>
        
        <p> Thank you For the Feedback !! </p>
        <p> hope to see you again !!! </P>
        
    </div>
    <script type='text/javascript'>
        setTimeout(function() {
            window.location.href = 'Contacts.php';
        }, 1500); // 1500 milliseconds = 1.5 seconds
    </script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}


$conn->close();
?>
