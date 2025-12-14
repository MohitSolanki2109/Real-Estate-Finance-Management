<?php
include 'db.php';

$upload_dir = 'uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pan_no = $_POST['pan_no'];
    $mobile_no = $_POST['mobile_no'];
    $file = $_FILES['pdf_file'];

    if ($file['type'] === 'application/pdf' && $file['error'] === 0) {
        $filename = uniqid() . '_' . basename($file['name']);
        $filepath = $upload_dir . $filename;

        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            $stmt = $conn->prepare("INSERT INTO client_statements (pan_no, mobile_no, file_path) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $pan_no, $mobile_no, $filepath);
            $stmt->execute();
            $success = $stmt->affected_rows > 0;
            $stmt->close();
        } else {
            $error = "Failed to upload file.";
        }
    } else {
        $error = "Please upload a valid PDF file.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Client Statement</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-container {
            width: 60%;
            margin: 30px auto;
            padding: 20px;
            background: #f5f5f5;
            border-radius: 10px;
        }
        .form-container h2 {
            text-align: center;
        }
        input, button {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 5px;
        }
        .success { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>

<header>
    <div class="logo">Aditya Reality - Admin Panel</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="clients.php">Clients</a>
        <a href="add_statement.php">Add Statement</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="form-container">
    <h2>Upload Client Statement (PDF)</h2>

    <?php if (!empty($success)): ?>
        <div class="success">PDF uploaded and saved successfully!</div>
    <?php elseif (!empty($error)): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>PAN Number:</label>
        <input type="text" name="pan_no" required>

        <label>Mobile Number:</label>
        <input type="text" name="mobile_no" required>

        <label>Upload PDF File:</label>
        <input type="file" name="pdf_file" accept="application/pdf" required>

        <button type="submit">Upload</button>
    </form>
</div>

</body>
</html>
