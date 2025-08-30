<?php
// gadget_grove_catalog.php

echo "=== Gadget Grove Catalog ===\n\n";

/* 
-------------------------------------
Task 1: Basic Product List (Indexed Array)
-------------------------------------
*/

$productNames = ["Gaming Laptop G15", "Noise Cancelling Headphones", "Smart Home Hub", "Drone X200", "VR Headset Neo"];
$productPrices = [59999, 12999, 5499, 24999, 18999];

// Display all product names
echo "Available Products: " . implode(", ", $productNames) . "\n";

// Show first and last product price
echo "First Product Price: ₱" . $productPrices[0] . "\n";
echo "Last Product Price: ₱" . $productPrices[count($productPrices)-1] . "\n\n";


/* 
-------------------------------------
Task 2: Detailed Product View (Associative Array)
-------------------------------------
*/

// Pick one product: Gaming Laptop G15
$featuredProduct = [
    "name" => "Gaming Laptop G15",
    "price" => 59999,
    "brand" => "AeroTech",
    "inStock" => true,
    "description" => "A powerful gaming laptop with RTX graphics and high refresh rate display."
];

// Add warranty
$featuredProduct["warranty"] = "2 Years Limited Warranty";

echo "=== Featured Product ===\n";
echo "Name: " . $featuredProduct["name"] . "\n";
echo "Brand: " . $featuredProduct["brand"] . "\n";
echo "Price: ₱" . $featuredProduct["price"] . "\n";
echo "Stock Status: " . ($featuredProduct["inStock"] ? "Available" : "Out of Stock") . "\n";
echo "Description: " . $featuredProduct["description"] . "\n";
echo "Warranty: " . $featuredProduct["warranty"] . "\n\n";


/* 
-------------------------------------
Task 3: Full Catalog (Multidimensional Array)
-------------------------------------
*/

$catalog = [
    [
        "id" => 1,
        "name" => "Gaming Laptop G15",
        "price" => 59999,
        "inStock" => true
    ],
    [
        "id" => 2,
        "name" => "Noise Cancelling Headphones",
        "price" => 12999,
        "inStock" => false
    ],
    [
        "id" => 3,
        "name" => "Smart Home Hub",
        "price" => 5499,
        "inStock" => true
    ],
    [
        "id" => 4,
        "name" => "Drone X200",
        "price" => 24999,
        "inStock" => true
    ],
    [
        "id" => 5,
        "name" => "VR Headset Neo",
        "price" => 18999,
        "inStock" => true
    ]
];

echo "=== Full Catalog ===\n";
foreach ($catalog as $product) {
    echo $product["name"] . " - ₱" . number_format($product["price"]) . 
         " (" . ($product["inStock"] ? "In Stock" : "Out of Stock") . ")\n";
}

?>
