<?php
// Start the session
session_start();

// Check if the success message is set
if (isset($_SESSION['success_message'])) {
    // Get success message
    $successMessage = $_SESSION['success_message'];
    // Clear the success message after it's shown
    unset($_SESSION['success_message']);
} else {
    $successMessage = "Form submission failed.";
}

// Connect to the database (adjust credentials as needed)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "van_go";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch the last submitted record (or adjust query as needed)
$sql = "SELECT * FROM customer_info ORDER BY id DESC LIMIT 1"; // Adjust based on your use case
$result = $conn->query($sql);

// Fetch the record if available
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    die("No customer record found.");
}

// Calculate the total amount due (assuming initial_amount is the 12% amount)
$totalAmount = $row['initial_amount'] / 0.12; // Calculate the total before the 12% was deducted
$totalAmountDue = $totalAmount - $row['initial_amount']; // Total Amount Due

// Set the due date (return date)
$dueDate = $row['return_date'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Success - Customer Information</title>
    <link rel="stylesheet" href="StyleSheet.Css">

    <!-- Add JavaScript for automatic redirection after 120 seconds -->
    <script type="text/javascript">
        setTimeout(function() {
            window.location.href = 'index.php';  // Redirect to index.php after 120 seconds
        }, 120000); // 120 seconds 
    </script>
</head>
<body>

<div class="Successbody">
<div class="Succ_at_messageline">
    <br>

<h1><?php echo $successMessage; ?></h1>

<h2>Customer Information</h2>
<br>
<h2>Kindly save the information below for your reference.</h2>
<h2>Thank you for choosing Van Go.</h2>

</div>
<div class="Ulinfo-container">
 <div class="Ulinfo-wrapper">
    <ul>
        <li><strong>Name:</strong> <?php echo $row['name']; ?></li>
        <li><strong>Company Name:</strong> <?php echo $row['company_name']; ?></li>
        <li><strong>Pickup Location:</strong> <?php echo $row['pickup_location']; ?></li>
        <li><strong>Drop-off Location:</strong> <?php echo $row['dropoff_location']; ?></li>
        <li><strong>Service Type:</strong> <?php echo $row['service_type']; ?></li>
        <li><strong>Service Option:</strong> <?php echo $row['service_option']; ?></li>
        <li><strong>Van Model:</strong> <?php echo $row['van_model']; ?></li>
        <li><strong>Cargo Model:</strong> <?php echo $row['cargo_model']; ?></li>
        <li><strong>Rent Date:</strong> <?php echo $row['rent_date']; ?></li>
        <li><strong>Return Date:</strong> <?php echo $row['return_date']; ?></li>
        <li><strong>Initial Amount:</strong> <?php echo number_format($row['initial_amount'], 2); ?></li>
        <li><strong>Total Amount:</strong> <?php echo number_format($totalAmount, 2); ?></li>
        <li><strong>Total Amount Due:</strong> <?php echo number_format($totalAmountDue, 2); ?></li>
        <li><strong>Due Date:</strong> <?php echo $dueDate; ?></li>
    </ul>

    <button onclick="window.location.href='index.php'">Continue</button>
</div>
</div>


</div>

</body>
</html>

<?php
$conn->close();
?>
