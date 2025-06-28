<?php
session_start();
require_once 'config.php';

// Generate CSRF token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Initialize variables
$alert = ['type' => '', 'msg' => ''];

// Check if we're editing an existing student record
if (!isset($_GET['Add_no'])) {
    die("<div class='error'>Invalid Request!</div>");
}

$Add_no = htmlspecialchars($_GET['Add_no']);

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("<div class='error'>CSRF token validation failed</div>");
    }
    
    // Get and sanitize form data
    $Add_no = trim($_POST['Add_no']);
    $St_name = trim($_POST['St_name']);
    $Dob = trim($_POST['Dob']);
    $Address = trim($_POST['Address']);
    $Nic = trim($_POST['Nic']);
    $Religion = trim($_POST['Religion']);
    $Dep = trim($_POST['Dep']);
    $Gender = trim($_POST['Gender']);
    $Phone_no = trim($_POST['Phone_no']);
    $Email = trim($_POST['Email']);
    $Submit_doc = trim($_POST['Submit_doc']);

    // Validate phone number
    if (!preg_match('/^[0-9]{10,15}$/', $Phone_no)) {
        $alert = ['type' => 'error', 'msg' => 'Invalid phone number format'];
    } elseif (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        $alert = ['type' => 'error', 'msg' => 'Invalid email format'];
    } else {
        // Handle file upload if present
        $picSql = '';
        $picParam = null;
        
        if (isset($_FILES['pic']) && $_FILES['pic']['error'] === UPLOAD_ERR_OK) {
            $goodMimes = ['image/jpeg','image/png','image/gif','image/webp'];
            $tmpPath = $_FILES['pic']['tmp_name'];
            $mime = mime_content_type($tmpPath);

            if (!in_array($mime, $goodMimes)) {
                $alert = ['type' => 'error', 'msg' => 'Image must be JPG/PNG/GIF/WEBP'];
            } elseif ($_FILES['pic']['size'] > 2*1024*1024) {
                $alert = ['type' => 'error', 'msg' => 'Image must be ≤2 MB'];
            } else {
                // Create uploads directory if it doesn't exist
                if (!is_dir(__DIR__.'/uploads')) {
                    mkdir(__DIR__.'/uploads', 0755, true);
                }

                $ext = pathinfo($_FILES['pic']['name'], PATHINFO_EXTENSION);
                $picParam = uniqid('stu_', true).'.'.$ext;
                
                if (!move_uploaded_file($tmpPath, __DIR__."/uploads/$picParam")) {
                    $alert = ['type' => 'error', 'msg' => 'Unable to save uploaded image'];
                } else {
                    $picSql = ", pic = ?";
                    
                    // Delete old image if exists
                    $old = $conn->prepare("SELECT pic FROM stu_dent WHERE Add_no = ?");
                    $old->bind_param('s', $Add_no);
                    $old->execute();
                    $oldPic = $old->get_result()->fetch_column();
                    if ($oldPic && is_file(__DIR__."/uploads/$oldPic")) {
                        @unlink(__DIR__."/uploads/$oldPic");
                    }
                }
            }
        }

        if (empty($alert['msg'])) {
            // Build and execute the update query
            $sql = "UPDATE stu_dent SET 
                    St_name=?, Dob=?, Address=?, Nic=?, Religion=?, 
                    Dep=?, Gender=?, Phone_no=?, Email=?, Submit_doc=?
                    $picSql 
                    WHERE Add_no=?";
            
            if ($picSql) {
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssssssssssss", 
                    $St_name, $Dob, $Address, $Nic, $Religion, 
                    $Dep, $Gender, $Phone_no, $Email, $Submit_doc,
                    $picParam, $Add_no);
            } else {
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssssssssss", 
                    $St_name, $Dob, $Address, $Nic, $Religion, 
                    $Dep, $Gender, $Phone_no, $Email, $Submit_doc,
                    $Add_no);
            }

            if ($stmt->execute()) {
                 echo '<div id="successMessage" class="alert">
                                <h3>Staff updated successfully!</h3>
                              </div>';
                        echo '<script>
                                setTimeout(function(){
                                    window.location.href = "staff.php";
                                }, 1000);
                              </script>';
                exit();
            } else {
                $alert = ['type' => 'error', 'msg' => 'Failed to Update Student: ' . $conn->error];
            }
            $stmt->close();
        }
    }
}

// Fetch student data
$stmt = $conn->prepare("SELECT * FROM stu_dent WHERE Add_no = ?");
$stmt->bind_param("s", $Add_no);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("<div class='error'>Student Not Found!</div>");
}

$row = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Student</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <style>
        .error { color: red; }
        .success { color: green; }
        .pass-word {
            background-color: #080808;
            color: white;
            border-radius: 20px;
            padding: 10px;
            margin: 5px 0;
            width: 100%;
            box-sizing: border-box;
        }
        select.pass-word {
            width: 100%;
            padding: 10px;
        }
        textarea.pass-word {
            width: 100%;
        }
        .input-row {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
        }
        .input-box {
            flex: 1;
        }
        .bt, .btn {
            padding: 10px 20px;
            border-radius: 20px;
            cursor: pointer;
        }
        label {
            margin-bottom: 5px;
            font-size: 2rem;
        }
    </style>
</head>
<body>
    <header class="header">
        <a href="ui1.php" class="logo">Data<span>Management</span></a>
        <nav class="navbar">
            <a href="ui1.php" class="">Home</a>
            <a href="ui1.php">Contact</a>
            <a href="ui1.php">About</a>
            <a href="dash_bord.php">Dashboard</a>
        </nav>
        <a href="logout.php" class="btn">LOGOUT</a>   
    </header>

    <section class="add" id="add">
        <div class="wraper1">
            <div class="testimonials-items">
                <h2 class="heading">Update Student</h2>
                
                <?php if (!empty($alert['msg'])): ?>
                    <div class="<?= $alert['type'] ?>"><?= $alert['msg'] ?></div>
                <?php endif; ?>

                <form id="studentForm" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>?Add_no=<?= $Add_no ?>" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="Add_no" value="<?= htmlspecialchars($row['Add_no']) ?>">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    
                    <div class="hi">
                        <div class="input-row">
                            <div class="input-box">
                                <label for="St_name">Student Name</label>
                                <input type="text" id="St_name" name="St_name" placeholder="Student Name" class="pass-word" 
                                       value="<?= htmlspecialchars($row['St_name']) ?>" required>
                            </div>
                            
                            <div class="input-box">
                                <label for="Add_no">Admission No</label>
                                <input type="text" id="Add_no" name="Add_no" placeholder="Admission No" class="pass-word" 
                                       value="<?= htmlspecialchars($row['Add_no']) ?>" required readonly>
                            </div>
                        </div>
                        
                        <div class="input-row">
                            <div class="input-box">
                                <label for="Dob">Date of Birth</label>
                                <input type="date" id="Dob" name="Dob" class="pass-word" 
                                       value="<?= htmlspecialchars($row['Dob']) ?>" required>
                            </div>
                            
                            <div class="input-box">
                                <label for="Address">Address</label>
                                <input type="text" id="Address" name="Address" placeholder="Address" class="pass-word" 
                                       value="<?= htmlspecialchars($row['Address']) ?>" required>
                            </div>
                        </div>
                        
                        <div class="input-row">
                            <div class="input-box">
                                <label for="Nic">NIC</label>
                                <input type="text" id="Nic" name="Nic" placeholder="NIC" class="pass-word" 
                                       value="<?= htmlspecialchars($row['Nic']) ?>" required>
                            </div>
                            
                            <div class="input-box">
                                <label for="Gender">Gender</label>
                                <select id="Gender" name="Gender" required class="pass-word">
                                    <option value="">Select Gender</option>
                                    <option value="Male" <?= $row['Gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                                    <option value="Female" <?= $row['Gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                                    <option value="Other" <?= $row['Gender'] == 'Other' ? 'selected' : '' ?>>Other</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="input-row">
                            <div class="input-box">
                                <label for="Dep">Year and Department</label>
                                <select name="Dep" required class="pass-word">
                                    <option value="1st Year IT" <?= $row['Dep'] == '1st Year IT' ? 'selected' : '' ?>>1st Year IT</option>
                                    <option value="1st Year English" <?= $row['Dep'] == '1st Year English' ? 'selected' : '' ?>>1st Year English</option>
                                    <option value="2nd Year IT" <?= $row['Dep'] == '2nd Year IT' ? 'selected' : '' ?>>2nd Year IT</option>
                                    <option value="2nd Year English" <?= $row['Dep'] == '2nd Year English' ? 'selected' : '' ?>>2nd Year English</option>
                                </select>
                            </div>
                            
                            <div class="input-box">
                                <label for="Religion">Religion</label>
                                <select name="Religion" required class="pass-word">
                                    <option value="Hindu" <?= $row['Religion'] == 'Hindu' ? 'selected' : '' ?>>Hindu</option>
                                    <option value="Christian" <?= $row['Religion'] == 'Christian' ? 'selected' : '' ?>>Christian</option>
                                    <option value="Islam" <?= $row['Religion'] == 'Islam' ? 'selected' : '' ?>>Islam</option>
                                    <option value="Buddhis" <?= $row['Religion'] == 'Buddhis' ? 'selected' : '' ?>>Buddhis</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="input-row">
                            <div class="input-box">
                                <label for="Phone_no">Phone Number</label>
                                <input type="text" id="Phone_no" name="Phone_no" placeholder="Phone Number" class="pass-word" pattern="[0-9]{10,15}"
                                       value="<?= htmlspecialchars($row['Phone_no']) ?>" required>
                            </div>
                            
                            <div class="input-box">
                                <label for="Email">Email</label>
                                <input type="email" id="Email" name="Email" placeholder="Email" class="pass-word" 
                                       value="<?= htmlspecialchars($row['Email']) ?>" required>
                            </div>
                        </div>
                        
                        <div class="input-box">
                            <label for="Submit_doc">Submitted Documents</label>
                            <textarea id="Submit_doc" name="Submit_doc" rows="4" placeholder="Submitted Documents" class="pass-word" required><?= 
                                htmlspecialchars($row['Submit_doc']) 
                            ?></textarea>
                        </div>
                        
                        <div class="input-box">
                            <label for="pic">Change Photo (optional)</label>
                            <input type="file" name="pic" accept="image/*">
                            <?php if (!empty($row['pic'])): ?>
                                <div>Current photo: <?= htmlspecialchars($row['pic']) ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <br>
                        <button type="submit" name="submit" class="bt">Update Student</button>
                        <a href="dash_bord.php" class="btn">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <script>
        document.getElementById('studentForm').addEventListener('submit', function(e) {
            const phone = document.getElementById('Phone_no').value;
            if (!/^[0-9]{10,15}$/.test(phone)) {
                alert('Phone number must be 10-15 digits');
                e.preventDefault();
            } else if (!confirm('Are you sure you want to update this student?')) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>

<?php
$conn->close();
?>