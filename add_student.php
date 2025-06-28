

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    <header class="header">
        <a href="ui1.php" class="logo">Data<span>Management</span></a>
        <nav class="navbar">
            <a href="ui1.php" class="active">Home</a>
            <a href="ui1.php">Contact</a>
            <a href="ui1.php">About</a>
             <a href="dash_bord.php">Dashboard</a>
        </nav>
        <a href="logout.php" class="btn">LOGOUT</a>   
    </header>
    <section class="add" id="add">
        <div class="wraper1">
            <div class="testimonials-items">
                <h2 class="heading">Add Students</h2>
        
<form id="studentForm" action="<?php echo $_SERVER['PHP_SELF']?>" method="post" enctype="multipart/form-data">
    <div class="hi">
        <div class="input-box">
            <input type="text" name="St_name" placeholder="Student Name" class="pass-word" required>
            <input type="text" name="Add_no" placeholder="Admission No" class="pass-word" required>
            <input type="date" name="Dob" class="pass-word" required>
        </div>
        <div class="input-box">
            <input type="text" name="Address" placeholder="Address" class="pass-word" required>
            <input type="text" name="Nic" placeholder="NIC" class="pass-word" required>
            <select name="Gender" required style="background-color: #080808; color: white; border-radius: 20px;" class="pass-word">
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>
        </div>
        <div class="input-box">
            <select name="Dep" required style="background-color: #080808; color: white; border-radius: 20px;" class="pass-word">
                <option value="">Select Department</option>
                <option value="1st Year IT">1st Year IT</option>
                <option value="1st Year English">1st Year English</option>
                <option value="2nd Year IT">2nd Year IT</option>
                <option value="2nd Year English">2nd Year English</option>
            </select>
            <select name="Religion" required style="background-color: #080808; color: white; border-radius: 20px;" class="pass-word">
                <option value="">Select Religion</option>
                <option value="Hindu">Hindu</option>
                <option value="Christian">Christian</option>
                <option value="Islam">Islam</option>
                <option value="Buddhis">Buddhis</option>
            </select>
        </div>
        <div class="input-box">
            <input type="text" name="Phone_no" placeholder="Phone Number" class="pass-word" required>
            <input type="email" name="Email" placeholder="Email" class="pass-word" required>
        </div>
        <div class="input-box">
            <textarea name="Submit_doc" rows="4" cols="50" placeholder="Submitted Documents" class="pass-word" required></textarea>
        </div>
        <div class="input-box">
            <input type="file" name="pic" accept="image/*" required>
        </div>
        <br>
        <button type="submit" class="bt">Add Student</button>
        <a href="student.php" class="btn">Cancel</a>
        <a href="csv.php" class="btn">Bulk Add Students (CSV)</a>
    </div>
</form>          
            </div>
        </div>
    </section>

    


<?php

 require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $St_name = $_POST['St_name'] ?? '';
    $Add_no = $_POST['Add_no'] ?? '';
    $Dob = $_POST['Dob'] ?? '';
    $Address = $_POST['Address'] ?? '';
    $Nic = $_POST['Nic'] ?? '';
    $Dep = $_POST['Dep'] ?? '';
    $Religion = $_POST['Religion'] ?? '';
    $Phone_no = $_POST['Phone_no'] ?? '';
    $Email = $_POST['Email'] ?? '';
    $Submit_doc = $_POST['Submit_doc'] ?? '';
    $Gender = $_POST['Gender'] ?? '';
$target_dir = "uploads/";
$pic_name = basename($_FILES["pic"]["name"]);
$target_file = $target_dir. $pic_name;
$imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

// Move the uploaded file to your server
if (move_uploaded_file($_FILES["pic"]["tmp_name"], $target_file)) {
    // Optionally: Validate file type/size here
} else {
    echo "Sorry, there was an error uploading the file.";
}

   $stmt = $conn->prepare("INSERT INTO stu_dent
    (St_name, Add_no, Dob, Address, Nic, Dep, Religion, Phone_no, Email, Submit_doc, Gender, pic)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");


    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }

   $stmt->bind_param("ssssssssssss", $St_name, $Add_no, $Dob, $Address, $Nic, $Dep, $Religion, $Phone_no, $Email, $Submit_doc, $Gender, $pic_name);

    if ($stmt->execute()) {?>
        <div id="successMessage" class="alert">
       <h3>  Student added successfully!</h3>
    </div>
   <?php } else {
        echo "Error: " . $stmt->error;
    }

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
                                window.location.href = 'student.php';
                            }, 4000);
        }
    };
</script>
</body>
</html>