<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $service = $_POST['service'] ?? '';  
    $van_type = $_POST['van_type'] ?? ''; 
    $dropoff_location = $_POST['dropoff_location'] ?? ''; // Full address
    $duration = $_POST['duration'] ?? ''; 
    $discount = $_POST['discount'] ?? ''; 

    if (empty($service) || empty($dropoff_location) || empty($duration)) {
        echo "Please complete all required fields.";
        exit;
    }

    // Location-based pricing
    $location_fare = [
        'Manila' => 4000,  
        'Laguna' => 4000,
        'Cavite' => 3000,
        'Batangas' => 4000,
        'Tagaytay' => 4500,
        'Bulacan' => 3000,
        'Pampanga' => 3000,
        'Subic' => 4000,
        'Quezon Province' => 5500,
        'Legaspi' => 6000,
        'Bicol' => 6000,
        'La Union' => 5000,
        'Baguio' => 5000,
        'Sagada' => 6000,
        'Banaue' => 6000,
        'Ilocos Sur' => 6000,
        'Ilocos Norte' => 6000, 
    ];

    // Extract city from full address
    $matched_city = "";
    foreach ($location_fare as $city => $fare) {
        if (stripos($dropoff_location, $city) !== false) {
            $matched_city = $city;
            break;
        }
    }

    if (!$matched_city) {
        echo "We currently do not support deliveries to this location.";
        exit;
    }

    $location_rate = $location_fare[$matched_city];

    // Set van pricing
    $pricing = [
        'van_rental' => [
            'Nissan NV350' => 2000,  
            'Toyota Hi Ace' => 2000,  
        ],
        'cargo_delivery' => [
            'l300' => 2500,  
        ]
    ];

    // Calculate quote
    if ($service == 'cargo_delivery') {
        $van_rate = $pricing['cargo_delivery']['l300']; 
    } elseif (isset($pricing['van_rental'][$van_type])) {
        $van_rate = $pricing['van_rental'][$van_type];
    } else {
        echo "Invalid data submitted. Please try again.";
        exit;
    }

    $base_quote = ($van_rate * $duration) + $location_rate;

    // Apply discount
    if ($discount == 'senior') {
        $final_quote = $base_quote * 0.70;
    } elseif ($discount == 'student') {
        $final_quote = $base_quote * 0.80;
    } elseif ($discount == 'repeat') {
        $final_quote = $base_quote * 0.85;
    } else {
        $final_quote = $base_quote;
    }

    echo "Your quote for a {$duration}-day service to {$matched_city} is: Php " . number_format($final_quote, 2);
}
?>
