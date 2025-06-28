<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/ClientSide/html.html to edit this template
--><html>
    <head>
        <title>SignUp</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="style.css"> 
    </head>
    <body>
    
      <header class="header">
        <a href="ui.php" class="logo">
            Data <span>Management</span>
        </a>
          <i class="bx bx-menu" id="menu-icon"></i>
        <nav class="navbar">
            <a href="ui.php" class="">Home</a>
            <a href="ui.php">Contact</a>
            <a href="ui.php">About</a>
        </nav>
        <a href="login.php" class="btn">Login</a>   
    </header>
        <section class="Login" id="Login">
             <form action="<?php echo $_SERVER['PHP_SELF']?>" method="post">
          <div class="wraper1">
            <div class="testimonials-items">
                 <h2 class="heading">SignUp</h2>
                
                <div class="input-box">
                        <input type="text" placeholder="First Name" class="First-name" name="Fname" required>
                        <input type="text" placeholder="Last Name" class="Last-name" name="Lname" required>
                </div>
                <div class="input-box">
                    <input type="email" placeholder="Email" class="Email" name="Email" required>
                    <input type="date" placeholder="Date Of Birth" class="Date Of Birth" name="Dob" required>
            </div>
            <div class="input-box">
                <input type="password" placeholder="Create Password" class="pass-word" name="Cpass" required>
                <input type="password" placeholder="Retype Password" class="repass-word" name="Repass" required>
        </div>
        <div style="gap:5px;">
                <button type="submit" class="bt">Create Account</button>
                <a href="ui.php" class="btn">Cancel</a>
        </div>
            </div>
          </div>
          </form>
        </section>

    </body>
</html>

<?php
$servername = "localhost";
$username = "root1"; // Changed from root1 to root
$password = "Vithu0001"; // Empty password is common for local development
$dbname = "ati_Data";

// Create a connection to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Collect form data from POST request
    $Fname = $_POST['Fname'] ?? '';
    $Lname = $_POST['Lname'] ?? '';
    $Email = $_POST['Email'] ?? '';
    $Dob = $_POST['Dob'] ?? '';
    $Cpass = $_POST['Cpass'] ?? '';
    $Repass = $_POST['Repass'] ?? '';

  
    // Check if the required fields are empty
    if (empty($Fname) || empty($Lname) || empty($Email) || empty($Dob) || empty($Cpass) || empty($Repass)) {
        echo "<script>alert('All fields are required. Please fill out all fields.');</script>";
        exit();
    }

    // Check if the passwords match
    if ($Cpass !== $Repass) {
        echo "<script>alert('Passwords do not match. Please try again.');</script>";
        exit();
    }

    // Validate email format
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format.');</script>";
        exit();
    }

    // Check if email already exists
    $check_Email = $conn->prepare("SELECT Email FROM log_in WHERE Email = ?");
    $check_Email->bind_param("s", $Email);
    $check_Email->execute();
    $check_Email->store_result();
    
    if ($check_Email->num_rows > 0) {
        echo "<script>alert('Email already exists. Please use a different email.');</script>";
        exit();
    }
    $check_Email->close();

    // Hash the password before storing it
    //$hashedPassword = password_hash($Cpass, PASSWORD_DEFAULT);

    // Prepare the SQL query to insert data into the log_in table
    $stmt = $conn->prepare("INSERT INTO log_in (Fname, Lname, Email, Dob, Cpass) VALUES (?, ?, ?, ?, ?)");

    // Check if the statement was prepared successfully
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }

    // Bind parameters
    $stmt->bind_param("sssss", $Fname, $Lname, $Email, $Dob, $Cpass);

    // Execute the statement and check for success
    if ($stmt->execute()) {
        echo "<script>alert('Registration successful!'); window.location.href='login.php';</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }

    // Close the prepared statement
    $stmt->close();
    
    // Close the database connection
    $conn->close();
}
?>