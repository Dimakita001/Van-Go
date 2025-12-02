<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "van_go";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = isset($_POST['name']) ? $_POST['name'] : '';
$company_name = isset($_POST['company_name']) ? $_POST['company_name'] : '';
$address = isset($_POST['address']) ? $_POST['address'] : '';
$phone_number = isset($_POST['phone_number']) ? $_POST['phone_number'] : '';
$telephone_number = isset($_POST['telephone_number']) ? $_POST['telephone_number'] : '';
$pickup_location = isset($_POST['pickup_location']) ? $_POST['pickup_location'] : '';
$pickup_landmark = isset($_POST['pickup_landmark']) ? $_POST['pickup_landmark'] : '';
$dropoff_location = isset($_POST['dropoff_location']) ? $_POST['dropoff_location'] : '';
$service_type = isset($_POST['service_type']) ? $_POST['service_type'] : '';
$service_option = isset($_POST['service_option']) ? $_POST['service_option'] : '';
$van_model = isset($_POST['van_model']) ? $_POST['van_model'] : null;
$cargo_model = isset($_POST['cargo_model']) ? $_POST['cargo_model'] : null;
$rent_date = isset($_POST['rent_date']) ? $_POST['rent_date'] : '';
$return_date = isset($_POST['return_date']) ? $_POST['return_date'] : '';
$discount_option = isset($_POST['discount_option']) ? $_POST['discount_option'] : '';
$payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : '';
$payment_detail_input = isset($_POST['payment_detail_input']) ? $_POST['payment_detail_input'] : '';
$initial_amount = isset($_POST['initial_amount']) ? $_POST['initial_amount'] : '';


if (!empty($rent_date) && !empty($return_date)) {
    // Convert rent date and return date to timestamps for comparison
    $rent_timestamp = strtotime($rent_date);
    $return_timestamp = strtotime($return_date);
    $current_timestamp = time();
    $tomorrow_timestamp = strtotime('tomorrow midnight');
    $min_rush_timestamp = strtotime('+4 hours');
    $min_regular_timestamp = strtotime('+1 day');

    // Validate Rent Date for Rush Service
    if ($service_type === 'rush') {
        if ($rent_timestamp < $min_rush_timestamp) {
            die("For Rush Service, the rent date must be at least 4 hours from now.");
        }
        if ($rent_timestamp >= $tomorrow_timestamp) {
            die("For Rush Service, rent date cannot be tomorrow.");
        }
    }

    // Validate Rent Date for Regular Service
    if ($service_type === 'regular') {
        if ($rent_timestamp < $min_regular_timestamp) {
            die("For Regular Service, rent date must be at least 1 day in advance.");
        }
    }

    // Validate Return Date
    if ($return_timestamp < $rent_timestamp) {
        die("Return date must be the same or later than the rent date.");
    }
}
if (!empty($rent_date) && !empty($return_date)) {
    if (strtotime($rent_date) > strtotime($return_date)) {
        die("Please ensure both rent and return dates are valid.");
    }
}

if ($service_option === 'cargo_shipment') {
    // Automatically set cargo_model to "mitsubishi_l300" if it's empty
    if (empty($cargo_model)) {
        $cargo_model = "mitsubishi_l300";
    }
    $van_model = null; // Ensure van_model is blank
} elseif ($service_option === 'van_rental') {
    if (empty($van_model)) {
        die("Error: Van model must be filled for van rental.");
    }
    if (!in_array($van_model, ['toyota_hiace', 'nissan_nv350'])) {
        die("Error: Van model must be either 'toyota_hiace' or 'nissan_nv350'.");
    }
    $cargo_model = null; // Ensure cargo_model is blank
} else {
    die("Error: Invalid service option selected.");
}

// Validate Address
if (!preg_match("/^[A-Za-z0-9\s\.\-\'\,]+(,\s[A-Za-z0-9\s\.\-\'\,]+)*,\s[A-Za-z\s\.\-\'\,]+$/", $address)) {
    die("Invalid address format. Please follow this format: House No. / Building Name Street Village, City");
}

$address_regex = "/^[A-Za-z0-9\s\.\-\'\,]+(,\s[A-Za-z0-9\s\.\-\'\,]+)*,\s[A-Za-z\s\.\-\'\,]+$/";

// Validate Pickup Location
if (!preg_match($address_regex, $pickup_location)) {
    die("Invalid pickup location format. Please follow this format: Street, Village, City, Province.");
}

// Validate Dropoff Location
if (!preg_match($address_regex, $dropoff_location)) {
    die("Invalid dropoff location format. Please follow this format: Street, Village, City, Province.");
}




// Handle file upload
if (isset($_FILES['id']) && $_FILES['id']['error'] === UPLOAD_ERR_OK) {
    $id = $_FILES['id'];
    $target_dir = "uploads/";
    $target_file = $target_dir . uniqid() . '-' . basename($id["name"]);
    if (move_uploaded_file($id["tmp_name"], $target_file)) {
        // Upload successful
    } else {
        die("Error uploading file.");
    }
} else {
    die("ID file is missing or there was an upload error.");
}


// Prepare SQL insert query
$stmt = $conn->prepare("INSERT INTO customer_info 
(name, company_name, address, phone_number, telephone_number, pickup_location, pickup_landmark, dropoff_location, service_type, service_option, van_model, cargo_model, rent_date, return_date, discount_option, payment_method, payment_detail_input, initial_amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?)");

// Check if prepare was successful
if ($stmt === false) {
    die('MySQL prepare error: ' . $conn->error);
}

// Bind parameters
$stmt->bind_param("ssssssssssssssssss", $name, $company_name, $address, $phone_number, $telephone_number, $pickup_location, $pickup_landmark, $dropoff_location, $service_type, $service_option, $van_model, $cargo_model, $rent_date, $return_date, $discount_option, $payment_method, $payment_detail_input,$initial_amount);

// Execute the query
if ($stmt->execute()) {
    session_start();
    $_SESSION['success_message'] = "Booking submitted successfully!";
    header('Location: success_page.php');
    exit();
} else {
    echo "Error: " . $stmt->error;
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>
