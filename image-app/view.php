<?php
// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$database = "imagens_devmedia";

// Create connection
$pdo = new PDO("mysql:host=$servername;dbname=$database", $username, $password);

// Prepare and bind
// Retrieve the image data from the database
$stmt = $pdo->prepare('SELECT image_data FROM imagens WHERE id = :id');
$stmt->bindParam(':id', $id);

// Set the id value
$id = $_GET['id'];

// Execute the query
if (!$stmt->execute()) {
  // If the query execution failed, display the error message
  echo "Error executing query: ";
  print_r($stmt->errorInfo());
  exit;
}

// Fetch the image data
$image_data = $stmt->fetchColumn();

// Check if the image data is not empty
if (!empty($image_data)) {
  // Decode the base64 string into binary data
  $binary_image_data = base64_decode($image_data);

  // Display the image on the web page
  echo "<img src='data:image/jpeg;base64,". base64_encode($binary_image_data). "'>";
} else {
  echo "Error: Image not found.";
}

// Close statement
$stmt = null;

// Close connection
$pdo = null;
?>