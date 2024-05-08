<?php
$target_dir = "uploads/";
$target_file = $target_dir. basename($_FILES["image"]["name"]);
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

// Check if image file is a actual image or fake image
if (isset($_POST["submit"])) {
    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if ($check!== false) {
        echo "File is an image - ". $check["mime"]. ".";
        $uploadOk = 1;
    } else {
        echo "File is not an image.";
        $uploadOk = 0;
    }
}

// Check if file already exists
if (file_exists($target_file)) {
    echo "Sorry, file already exists.";
    $uploadOk = 0;
}

// Check file size
if ($_FILES["image"]["size"] > 500000) {
    echo "Sorry, your file is too large.";
    $uploadOk = 0;
}

// Allow certain file formats
if ($imageFileType!= "jpg" && $imageFileType!= "png" && $imageFileType!= "jpeg" && $imageFileType!= "gif") {
    echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
    $uploadOk = 0;
}

// Check if $uploadOk is set to 0 by an error
if ($uploadOk == 0) {
    echo "Sorry, your file was not uploaded.";
// if everything is ok, try to upload file
} else {
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        echo "The file ". basename($_FILES["image"]["name"]). " has been uploaded.";
        $servername = "localhost";
        $username = "root";
        $password = "";
        $database = "imagens_devmedia";

        // Create connection
        $pdo = new PDO("mysql:host=$servername;dbname=$database", $username, $password);

        // Check connection
        // if ($pdo->connect_error) {
        //     die("Connection failed: ". $pdo->connect_error);
        // }

       // Read the image file into a string
$image_data = file_get_contents($target_file);

// Encode the image data into a base64 string
$base64_image_data = base64_encode($image_data);

// Prepare the SQL statement
$stmt = $pdo->prepare('INSERT INTO imagens (image_data) VALUES (:image_data)');

// Bind the image data to the statement
$stmt->bindParam(':image_data', $base64_image_data, PDO::PARAM_STR);

// Execute the statement
$stmt->execute();

        // Close statement
        $stmt = null;

        // Close connection
        $pdo = null;

    } else {
        echo "Sorry, there was an error uploading your file.";
    }
}

// Log the error
error_log("Error uploading image: $target_file");
?>