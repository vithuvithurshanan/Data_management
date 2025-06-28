<?php
// Show errors (for debugging)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ✅ Start session
//session_start();

// ✅ Database connection
require_once 'config.php';

$error_message = '';

if (isset($_POST["submit"])) {
    $Email = trim($_POST["Email"]);
    $pasword = trim($_POST["pasword"]); // use exact column name

    // ✅ Prepare SQL to check Email
    $stmt = $conn->prepare("SELECT id, pasword FROM stu_dent WHERE Email = ?");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $Email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // ✅ Match plain 6-digit numeric password
        if ($pasword == $row["pasword"]) {
            $_SESSION["login"] = true;
            $_SESSION["id"] = $row["id"];
            header("Location: ui2.php");
            exit();
        } else {
            $error_message = "Incorrect Admission Number";
        }
    } else {}
       
   
       
    

    $stmt->close();
}
$conn->close();
?>

<!-- ✅ HTML Part -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login  Student </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <a href="ui.php" class="logo">Data <span>Management</span></a>
        <i class="bx bx-menu" id="menu-icon"></i>
        <nav class="navbar">
            <a href="ui.php" class="">Home</a>
            <a href="ui.php">Contact</a>
            <a href="ui.php">About</a>
        </nav>
    </header>

    <section class="Login" id="Login">
        <div class="wraper1">
            <div class="testimonials-items">
                <h2 class="heading">Student Login</h2>

                <?php if (!empty($error_message)): ?>
                    <p style="color: green; font-weight: bold;"><?php echo $error_message; ?></p>
                <?php endif; ?>
<p id="successMessage" style="display: none; color: green; font-weight: bold;">Login Successful! Redirecting...</p>

                <form method="POST" action="">
                    <div class="input-box">
                        <input type="email" name="Email" placeholder="Email" class="pass-word" required autofocus>
                      <input type="password" name="pasword" placeholder="Admission Number" required>

                    </div>
                    <div class="aio">
                    <input type="submit" name="submit" value="Login" onclick="return redirectAfterSuccess()" class="bt">


<script>
function redirectAfterSuccess() {
    const msg = document.getElementById('successMessage');
    
    msg.style.display = 'block'; // Show the message
    
    setTimeout(function () {
        window.location.href = 'students_details.php';
    }, 1000); // 1 second delay

    return false; // Stop form submission (since we handle redirect manually)
}
</script>


                        <a href="ui.php" class="btn">Cancel</a>
                    </div>
                </form>

                <a href="signup.php" class="btn">Create Account</a>
            </div>
        </div>
    </section>
</body>
</html>