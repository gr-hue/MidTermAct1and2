<?php
// gadget_grove_catalog.php

echo "=== Gadget Grove Catalog ===\n\n";

/* 
-------------------------------------
Task 1: Basic Product List (Indexed Array)
-------------------------------------
*/

// Indexed arrays
$productNames = ["Smartphone X1", "Wireless Earbuds Pro", "4K Action Camera", "Smartwatch S5", "Portable Bluetooth Speaker"];
$productPrices = [24999, 3999, 10999, 7999, 2999];

// Display all product names
echo "Available Products: " . implode(", ", $productNames) . "\n";

// Show first and last product price using index
echo "First Product Price: ₱" . $productPrices[0] . "\n";
echo "Last Product Price: ₱" . $productPrices[count($productPrices)-1] . "\n\n";


/* 
-------------------------------------
Task 2: Detailed Product View (Associative Array)
-------------------------------------
*/

// Pick one product
$featuredProduct = [
    "name" => "Smartphone X1",
    "price" => 24999,
    "brand" => "TechNova",
    "inStock" => true,
    "description" => "A high-performance smartphone with AMOLED display and 5G support."
];

// Add a new key
$featuredProduct["warranty"] = "1 Year Manufacturer Warranty";

// Display details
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

// Array of associative arrays (catalog)
$catalog = [
    [
        "id" => 1,
        "name" => "Smartphone X1",
        "price" => 24999,
        "inStock" => true
    ],
    [
        "id" => 2,
        "name" => "Wireless Earbuds Pro",
        "price" => 3999,
        "inStock" => false
    ],
    [
        "id" => 3,
        "name" => "4K Action Camera",
        "price" => 10999,
        "inStock" => true
    ],
    [
        "id" => 4,
        "name" => "Smartwatch S5",
        "price" => 7999,
        "inStock" => true
    ],
    [
        "id" => 5,
        "name" => "Portable Bluetooth Speaker",
        "price" => 2999,
        "inStock" => true
    ]
];

// Loop through catalog and print name + formatted price
echo "=== Full Catalog ===\n";
foreach ($catalog as $product) {
    echo $product["name"] . " - ₱" . number_format($product["price"]) . 
         " (" . ($product["inStock"] ? "In Stock" : "Out of Stock") . ")\n";
}

?>
