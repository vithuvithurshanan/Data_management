<?php
session_start();

/* ---------- DB connection ---------- */
$conn = new mysqli("localhost","root1","Vithu0001","ati_Data");
if ($conn->connect_error) die("DB Connection failed → ".$conn->connect_error);

/* ---------- status message ---------- */
$message = "";
$message_class = "";

/* ---------- bulk import ---------- */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['csv_add'])) {

    /* 1. basic file checks */
    if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
        $message       = "❌ File upload failed (PHP code ".$_FILES['csv_file']['error'].").";
        $message_class = "error";
    } else {

        $filePath  = $_FILES['csv_file']['tmp_name'];
        $mimeType  = mime_content_type($filePath);
        $goodTypes = [
    'text/plain',
    'text/csv',
    'application/vnd.ms-excel',
    'application/octet-stream',
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' //  .xlsx
];
        /* check if file is empty or has a valid MIME type */
        if ($_FILES['csv_file']['size'] === 0 || !in_array($mimeType, $goodTypes)) {
            $message       = "❌ Please upload a valid CSV file! (MIME $mimeType)";
            $message_class = "error";
        } else {

            /* 2. prepare statements (stop immediately if either fails) */
            $checkStmt = $conn->prepare(
                "SELECT 1 FROM stu_dent WHERE Add_no = ? LIMIT 1"
            ) or die("Prepare-check failed → ".$conn->error);

            $insertStmt = $conn->prepare(
                "INSERT INTO stu_dent
                 (Add_no, St_name, Dob, Address, Nic, Dep,
                  Religion, Phone_no, Email, Submit_doc, Gender)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?)"
            ) or die("Prepare-insert failed → ".$conn->error);

            $rowCount = $skipCount = 0;
            $handle   = fopen($filePath, "r");

            /* skip first header line */
            $header = fgetcsv($handle);

            while (($data = fgetcsv($handle, 1000, ",")) !== false) {

                if (count($data) < 11) { /* bad row */ continue; }

                list($Add_no,$St_name,$Dob,$Address,$Nic,$Dep,
                     $Religion,$Phone_no,$Email,$Submit_doc,$Gender) = array_map('trim',$data);

                if ($Add_no === '' || $St_name === '') continue;  /* skip empty */

                /* duplicate check */
                $checkStmt->bind_param("s",$Add_no) || die($checkStmt->error);
                $checkStmt->execute()                    || die($checkStmt->error);
                $checkStmt->store_result();

                if ($checkStmt->num_rows === 0) {
                    $insertStmt->bind_param(
                        "sssssssssss",
                        $Add_no,$St_name,$Dob,$Address,$Nic,$Dep,
                        $Religion,$Phone_no,$Email,$Submit_doc,$Gender
                    ) || die($insertStmt->error);
                    $insertStmt->execute() || die($insertStmt->error);
                    $rowCount++;
                } else {
                    $skipCount++;
                }
            }
            fclose($handle);
            $checkStmt ->close();
            $insertStmt->close();

            $message       = "✅ Imported $rowCount row(s). Skipped $skipCount duplicate(s).";
            $message_class = "success";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Bulk Add Students (CSV)</title>
<link rel="stylesheet" href="style.css">
<style>
    .success{color:#0a0;font-weight:600;margin:10px 0;}
    .error  {color:#d00;font-weight:600;margin:10px 0;}
    section {max-width:620px;margin:auto;padding:40px;}
    input[type=file]{margin:8px 0;}
    label{ color: white;}
    .Login{
        right: 50%;
    }
</style>
</head>
<body>

<header class="header">
    <a href="ui.php" class="logo">Data<span>Management</span></a>
    <nav class="navbar">
        <a href="ui.php">Home</a>
        <a href="ui.php">Contact</a>
        <a href="ui.php">About</a>
        <a href="dash_bord.php">Dashboard</a>
    </nav>
    <a href="logout.php" class="btn">LOGOUT</a>
</header>

<section class="Login" id="add"><br><br>
    <h2> Add Students (CSV Upload)</h2>

    <?php if ($message): ?>
        <p class="<?= $message_class ?>"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csv_add" value="1">
        <label>Select CSV File *</label><br>
        <div class="input-box">
        <input type="file" name="csv_file" accept=".csv" required>
        </div>
        <br>
        <button type="submit" class="bt">Upload CSV</button>
    </form>

    <br>

    <a href="students_details.php" class="btn">← Back to Student List</a>
</section>
</body>
</html>

