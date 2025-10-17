


<?php  include 'index.html';
$servername = "localhost";
$username = "root";
$password = "";
$database = "trip";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $phone = $_POST['phone'];
    $description = $_POST['description'];

    $sql = "INSERT INTO trip (name, email, age, phone, description) 
            VALUES ('$name', '$email', '$age', '$phone', '$description')";

    if (mysqli_query($conn, $sql)) {
        echo "Record inserted successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
