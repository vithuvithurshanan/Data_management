<!DOCTYPE html>
<html>
    <head>
        <title>Search Employee</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="style.css"> 
        <style>
            .error { color: red; }
            .success { color: green; }
        </style>
    </head>
    <body>
        <header class="header">
            <a href="ui1.php" class="logo">
                Data <span>Management</span>
            </a>
            <i class="bx bx-menu" id="menu-icon"></i>
            <nav class="navbar">
                <a href="ui1.php" class="">Home</a>
                <a href="ui1.php">Contact</a>
                <a href="ui1.php">About</a>
                 <a href="dash_bord.php">Dashboard</a>
            </nav>
            <a href="logout.php" class="btn">LOGOUT</a>   
        </header>
        <section class="Login">
          <div class="wraper1">
            <div class="testimonials-items">
                <form method="post" action="">
                    <h2>Search Employee to Update</h2>
                    <div class="input-box">
                        <input type="text" name="Sf_no" placeholder="Enter Employee ID (Sf_no)" required>
                    </div>
                    <button type="submit" name="search" class="bt">Search</button>
                    <a href="dash_bord.php" class="btn">Cancel</a>
                </form>
                
                <?php
                if (isset($_POST['search'])) {
                    require_once 'config.php';
                    if ($conn->connect_error) {
                        die("<div class='error'>Connection failed: ". $conn->connect_error. "</div>");
                    }

                    $Sf_no = htmlspecialchars($_POST['Sf_no']); // Prevent XSS

                    $stmt = $conn->prepare("SELECT * FROM st_aff WHERE Sf_no = ?");
                    $stmt->bind_param("s", $Sf_no);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows > 0) {
                        $row = $result->fetch_assoc();
                        echo "<div class='success'>Employee Found! Redirecting...</div>";
                        echo "<script>setTimeout(function(){ window.location.href = 'update_employee.php?Sf_no=" . urlencode($Sf_no) . "';}, 1500);</script>";
                    } else {
                        echo "<div class='error'>Employee Not Found!</div>";
                    }
                    $stmt->close();
                    $conn->close();
                }
                ?>
            </div>
          </div>
        </section>
    </body>
</html>