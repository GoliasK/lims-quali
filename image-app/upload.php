<?php
$target_dir = "uploads/";
$target_file = $target_dir. basename($_FILES["image"]["name"]);
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

//... (rest of the code remains the same)

// Check if everything is ok, try to upload file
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

        // Save the image path
        $image_path = $target_file;

        // Prepare the SQL statement
        $stmt = $pdo->prepare('INSERT INTO imagens (image_data, image_path) VALUES (:image_data, :image_path)');

        // Bind the image data and path to the statement
        $stmt->bindParam(':image_data', $base64_image_data, PDO::PARAM_STR);
        $stmt->bindParam(':image_path', $image_path, PDO::PARAM_STR);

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