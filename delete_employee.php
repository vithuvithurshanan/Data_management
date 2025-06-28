<!DOCTYPE html>
<html>
<head>
    <title>Remove Staff</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css"> 
    <style>
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <header class="header">
        <a href="ui1.php" class="logo">Data <span>Management</span></a>
        <nav class="navbar">
            <a href="ui1.php" class="active">Home</a>
            <a href="ui1.php">Contact</a>
            <a href="ui1.php">About</a>
            <a href="dash_bord.php">Dashboard</a>
        </nav>
        <a href="logout.php" class="btn">LOGOUT</a>   
    </header>

    <section class="Login" id="Delete">
        <div class="wraper1">
            <div class="testimonials-items">
                <h2 class="heading">Remove Staff</h2>

                <form method="post" action="">
                    <div class="input-box">
                        <input type="text" name="Sf_no" placeholder="Staff No (Sf_no)" required class="user-name">
                    </div>
                    <div>
                        <button type="submit" name="remove" class="bt">Remove</button>
                        <a href="dash_bord.php" class="btn">Cancel</a>
                    </div>
                </form>

                <?php
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['remove'])) {
                    $Sf_no = $_POST['Sf_no'];
                   
                    $conn = new mysqli("localhost", "root1", "Vithu0001", "ati_Data");

                    if ($conn->connect_error) {
                        die("<p class='error'>Connection failed: " . $conn->connect_error . "</p>");
                    }

                    // Verify student exists
                    $check = $conn->prepare("SELECT * FROM st_aff WHERE Sf_no = ?");
                    $check->bind_param("s", $Sf_no);
                    $check->execute();
                    $result = $check->get_result();

                    if ($result->num_rows > 0) {
                        // Delete student
                        $stmt = $conn->prepare("DELETE FROM st_aff WHERE Sf_no = ?");
                        $stmt->bind_param("s", $Sf_no);
                       
                          if ($stmt->execute()) {?>
        <div id="successMessage" class="alert">
       <h3>  Staff Remove successfully!</h3>
    </div>
  



<script>
    // Auto-hide after 4 seconds
    window.onload = function () {
        const msg = document.getElementById('successMessage');
        if (msg) {
            setTimeout(function(){
                                window.location.href = 'staff.php';
                            }, 4000);
        }
    };
</script>
                     <?php   } else {
                            echo "<p class='error'>Error removing Staff: " . $stmt->error . "</p>";
                        }
                        $stmt->close();
                    } else {
                        echo "<p class='error'>No matching Staff found.</p>";
                    }

                    $check->close();
                    $conn->close();
                }
                ?>
            </div>
        </div>
    </section>
</body>
</html>