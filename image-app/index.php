<!DOCTYPE html>
<html>
<head>
  <title>Image App</title>
</head>
<body>
  <h1>Upload Image</h1>
  <form action="upload.php" method="post" enctype="multipart/form-data">
    <input type="file" name="image" required>
    <button type="submit">Upload</button>
  </form>
  <h2>View Images</h2>
  <ul>
    <?php
    // Connect to the database
  
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "imagens_devmedia";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $database);

    // Check connection
    if ($conn->connect_error) {
      die("Connection failed: ". $conn->connect_error);
    }

    // Prepare and bind
    $stmt = $conn->prepare("SELECT id FROM imagens");
    $stmt->execute();

    // Bind result variables
    $stmt->bind_result($id);

    // Fetch values
    while ($stmt->fetch()) {
      echo "<li><a href='view.php?id=$id'>Image $id</a></li>";
    }

    // Close statement
    $stmt->close();

    // Close connection
    $conn->close();
   ?>
  </ul>
</body>
</html>