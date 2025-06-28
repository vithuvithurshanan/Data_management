<!DOCTYPE html>
<html>
    <head>
        <title>Add Employee</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="style.css"> 
    </head>
    <body>
        <header class="header">
            <a href="ui1.php" class="logo">
                Data <span>Management</span>
            </a>
              <i class="bx bx-menu" id="menu-icon"></i>
            <nav class="navbar">
                <a href="ui1.php" class="active">Home</a>
             
                <a href="ui1.php" >Contact</a>
                <a href="ui1.php">About</a>
                <a href="dash_bord.php">Dashboard</a>
 
            </nav>
            <a href="logout.php" class="btn" >LOGOUT</a>   
        </header>
        <section class="add" id="add">
            <form id="staffForm" action="<?php echo $_SERVER['PHP_SELF']?>" method="post" enctype="multipart/form-data">
 
          <div class="wraper1">
            <div class="testimonials-items">
                <h2 class="heading">Add Employee</h2>
             <div class="hi">
                <div class="input-box">
                        <input type="text" placeholder="Staff Name" class="user-name" name="Sf_name" required  pattern="[A-Za-z ]{3,}" title="Only letters, min 3 characters">
                        <input type="number" placeholder="Employee No" class="pass-word" name="Sf_no" required  min="1">
                        <input type="date" placeholder="Date of Birth" class="pass-word" name="Dob" required>
                </div>
                <div class="input-box">
                        <input type="text" placeholder="Address" class="user-name" name="Address" required>
                        <input type="number" placeholder="Nic" class="pass-word" name="Nic" required pattern="[0-9]{9}[vVxX]|[0-9]{12}" title="Enter valid NIC">
                               <select name="Sf_type" required style="background-color: #080808; color: white; border-radius: 20px; "class="pass-word">
                                <option value="">Select Staff Type</option>
                                <option value="Permenent Lectures">Permenent Lectures</option>
                                <option value="Visiting Lectures">Visiting Lectures</option>
                                <option value="Non Accadamy Staff">Non Accadamy Staff</option>
                                <option value="Management Staff">Management Staff</option>
                                <option value="Other">Other</option>
                            </select>
                            <select name="Religion" required style="background-color: #080808; color: white; border-radius: 20px; "class="pass-word">
                                <option value="">Select Religion</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Christian">Christian</option>
                                <option value="Islam">Islam</option>
                                <option value="Buddhis">Buddhis</option>
                            </select> </div>
                <div class="input-box">

                          <input type="number" placeholder="Basic Salary" class="pass-word" name="Salary" required>
                </div>
                 <div class="input-box">
                           <select name="Gender" required style="background-color: #080808; color: white; border-radius: 20px; "class="pass-word">
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                <div class="input-box">
                        <input type="number" placeholder="Phone Number" class="pass-word" name="Phone" required>
                        <input type="email" placeholder="Email" class="pass-word" name="Email" required>
               
                </div>
                
                 <div class="input-box">
            <input type="file" name="pic" accept="image/*" required>
        </div>
        <br>
        <button type="submit" class="bt">Add Staff</button>
        <a href="student.php" class="btn">Cancel</a>
        <a href="csvs.php" class="btn">Bulk Add Staff (CSV)</a>
    </div>
               
                            
            </div>
</form>
        </section>
       
   
<?php
 require_once 'config.php';


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $Sf_name = $_POST['Sf_name'] ?? '';
    $Sf_no = $_POST['Sf_no'] ?? '';
    $Dob = $_POST['Dob'] ?? '';
    $Address = $_POST['Address'] ?? '';
    $Nic = $_POST['Nic'] ?? '';
    $Gender = $_POST['Gender'] ?? '';
    $Sf_type = $_POST['Sf_type'] ?? '';
    $Salary = $_POST['Salary'] ?? ''; 
    $Phone = $_POST['Phone'] ?? '';
    $Email = $_POST['Email'] ?? '';
    $Religion = $_POST['Religion'] ?? '';
   $target_dir = "staff/";
$pic_name = basename($_FILES["pic"]["name"]);
$target_file = $target_dir. $pic_name;
$imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

// Move the uploaded file to your server
if (move_uploaded_file($_FILES["pic"]["tmp_name"], $target_file)) {
    // Optionally: Validate file type/size here
} else {
    echo "Sorry, there was an error uploading the file.";
}

    $stmt = $conn->prepare("INSERT INTO st_aff 
        (Sf_name, Sf_no, Dob, Address, Nic, Gender, Sf_type, Salary, Phone, Email, Religion, pic )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }

    $stmt->bind_param("ssssssssssss", $Sf_name, $Sf_no, $Dob, $Address, $Nic, $Gender, $Sf_type, $Salary, $Phone, $Email, $Religion, $pic_name);

    if ($stmt->execute()) {
        echo "Staff added successfully.";
    
    }
  if (!empty($stmt)); ?>{
    <div id="successMessage" class="alert">
       <h3>  Staff added successfully!</h3>
    </div>
    } else<?php
        echo "Error: " . $stmt->error;
    
    $stmt->close();
}
    


$conn->close();
?>

 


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
// Form validation
document.querySelector("form").addEventListener("submit", function (e) {
    const name = document.querySelector('input[name="Sf_name"]').value.trim();
    const email = document.querySelector('input[name="Email"]').value.trim();
    const phone = document.querySelector('input[name="Phone"]').value.trim();

    if (!/^[A-Za-z ]{3,}$/.test(name)) {
        alert("Enter a valid name (at least 3 letters)");
        e.preventDefault();
        return;
    }

    if (!/^\d{10}$/.test(phone)) {
        alert("Enter a valid 10-digit phone number");
        e.preventDefault();
        return;
    }

    if (!email.includes("@") || !email.includes(".")) {
        alert("Enter a valid email address");
        e.preventDefault();
        return;
    }
});


</script>
 
        
  </body>
</html>