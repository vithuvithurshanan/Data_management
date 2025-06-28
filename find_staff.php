<?php
session_start();

/* ---------- DB connection ---------- */
$conn = new mysqli("localhost", "root1", "Vithu0001", "ati_Data");
if ($conn->connect_error) die("DB Connection failed → " . $conn->connect_error);

/* ---------- decide whether to filter ---------- */
$searchInput = "";
$rows        = [];

if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST["search"])) {
    $searchInput = trim($_POST["search"]);
    $searchParam = '%' . $searchInput . '%';

    $stmt = $conn->prepare(
        "SELECT * FROM st_aff
         WHERE Sf_no   LIKE ? 
            OR Sf_name LIKE ?
         ORDER BY Sf_no"
    );
    $stmt->bind_param("ss", $searchParam, $searchParam);
} else {
    /* first load ⇢ bring every staff record */
    $stmt = $conn->prepare("SELECT * FROM st_aff ORDER BY Sf_no");
}

$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Staff Directory</title>

<link rel="stylesheet" href="style.css" />
<style>
/* ---------- minimal, clean table styles ---------- */
body            {font-family: Arial, Helvetica, sans-serif; max-width: 95%; margin: 0 auto; padding: 20px;}
.search-bar     {width: 100%; padding: 10px; border: 1px solid #70aaec; border-radius: 4px; margin-bottom: 10px; font-size: 16px;}
.table-wrapper  {margin-top: 20px; overflow-x: auto;}
table           {border-collapse: collapse; width: 100%; min-width: 1200px; box-shadow: 0 0 5px rgba(0,0,0,.1);}
th,td           {border: 1px solid #ddd; padding: 10px 12px; text-align: left; white-space: nowrap; font-size: 15px;}
th              {background: #f0f0f0; color: #305caa;}
tr:nth-child(even){background: #f7f7f7; color: black;}
tr:nth-child(odd) {background: #e8f2ff; color: black;}
tr:hover          {background: #e6e6e6;}

</style>
</head>
<body>
<header class="header">
    <a href="ui1.php" class="logo">DATA <span>MANAGEMENT</span></a>
    <nav class="navbar">
        <a href="ui1.php">Home</a>
        <a href="ui1.php">Contact</a>
        <a href="ui1.php">About</a>
        <a href="dash_bord.php">Dashboard</a>
    </nav>
    <a href="logout.php" class="btn">LOGOUT</a>
</header>

<br /><br />
<section>
    <h1>Staff Directory</h1>

    <form method="POST">
        <input
            type="text"
            name="search"
            class="search-bar"
            placeholder="Search by Staff Number or Name …"
            value="<?= htmlspecialchars($searchInput) ?>"
        >
        <button type="submit" class="bt">Search</button>
    </form>

<?php if ($rows): ?>
    <div class="table-wrapper">
        <table id="myTable">
            <thead>
                <tr>
                    <th>Staff Name</th>
                    <th>Staff No</th>
                    <th>Date of Birth</th>
                    <th>Address</th>
                    <th>NIC</th>
                    <th>Gender</th>
                    <th>Staff Type</th>
                    <th>Salary</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Religion</th>
                    <th>Image</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r["Sf_name"]) ?></td>
                    <td><?= htmlspecialchars($r["Sf_no"]) ?></td>
                    <td><?= htmlspecialchars($r["Dob"]) ?></td>
                    <td><?= htmlspecialchars($r["Address"]) ?></td>
                    <td><?= htmlspecialchars($r["Nic"]) ?></td>
                    <td><?= htmlspecialchars($r["Gender"]) ?></td>
                    <td><?= htmlspecialchars($r["Sf_type"]) ?></td>
                    <td><?= htmlspecialchars($r["Salary"]) ?></td>
                    <td><?= htmlspecialchars($r["Phone"]) ?></td>
                    <td><?= htmlspecialchars($r["Email"]) ?></td>
                    <td><?= htmlspecialchars($r["Religion"]) ?></td>
                    <td>
                        <?php if (!empty($r["pic"])): ?>
                            <img src="staff/<?= htmlspecialchars($r["pic"]) ?>" alt="Staff Image" width="160">
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <p>No results found.</p>
<?php endif; ?>

    <br>
    <a href="students_details.php" class="btn">← Back</a>
    <button id="download" class="bt">Download PDF</button>
</section>

<!-- libraries (single copy each) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const { jsPDF } = window.jspdf;

    document.getElementById("download").addEventListener("click", () => {
        const table = document.getElementById("myTable");

        html2canvas(table, { allowTaint: true, useCORS: true, scale: 2 })
            .then(canvas => {
                const imgData   = canvas.toDataURL("image/png");
                const pdf       = new jsPDF({ orientation: "landscape" });
                const pdfWidth  = pdf.internal.pageSize.getWidth();
                const pdfHeight = (canvas.height * pdfWidth) / canvas.width;

                pdf.addImage(imgData, "PNG", 0, 10, pdfWidth, pdfHeight);
                pdf.save("Staff.pdf");
            });
    });
});
</script>
</body>
</html>

