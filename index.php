<?php
include 'db.php';

// DELETE RECORD
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM software_engineers WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php");
    exit();
}

// FETCH RECORDS
$stmt = $conn->query("SELECT * FROM software_engineers");
$engineers = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Software Engineer Records</title>
<style>
    /* ------------------------------------------------ */
    /* GENERAL INVERTED DARK MODE BASE */
    /* ------------------------------------------------ */
   body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #1a1a1a; /* Slightly lighter base black */
        /* Subtle diagonal dark texture */
        background-image: linear-gradient(
            -45deg,
            #111111 25%, 
            #1a1a1a 25%, 
            #1a1a1a 50%, 
            #111111 50%, 
            #111111 75%, 
            #1a1a1a 75%, 
            #1a1a1a
        );
        background-size: 10px 10px; /* Controls how often the pattern repeats */
        padding: 40px; 
        color: #ffff00; 
    }
    
    /* New Title Style: Hotel Suite Look */
    h2 {
        font-family: 'Playfair Display', Georgia, serif; /* Elegant Serif Font */
        font-size: 2.5em; /* Larger Font Size */
        font-weight: 700;
        color: #000000;
        background-color: #ffff00;
        text-align: center;
        border: 2px solid #ffff00;
        display: inline-block;
        padding: 10px 25px; /* Adjusted padding */
        margin: 0 auto 40px auto; /* Centers the block and adds space below */
        display: block;
        width: fit-content;
        border-radius: 5px;
    }
    
    /* Standard Link Styling */
    a {
        text-decoration: none;
        color: #00ffff;
        margin-right: 15px;
    }
    a:hover {
        text-decoration: underline;
    }
    
    /* ------------------------------------------------ */
    /* CONTAINER WIDTHS (For "Squeezing" the Boxes) */
    /* ------------------------------------------------ */
    
    /* Centered "Add New Engineer" Button */
    .add-link {
        font-size: 1.1em;
        font-weight: bold;
        color: #000000;
        background-color: #ffff00;
        padding: 10px 15px;
        border: 2px solid #ffff00;
        border-radius: 5px;
        display: block; /* Ensures it takes full width for centering */
        width: fit-content;
        margin: 0 auto 30px auto; /* Centers the button */
        text-transform: uppercase;
    }
    .add-link:hover {
        background-color: #ffee00;
        text-decoration: none;
        border-color: #ffee00;
    }

    /* Table Structure */
    table {
        /* This sets the max width and centers the table */
        max-width: 1000px; /* Limits the table width */
        width: 90%; /* Ensures it scales on smaller screens */
        margin: 0 auto; /* Centers the table on the page */
        
        border-collapse: collapse;
        box-shadow: 0 4px 10px rgba(255, 255, 0, 0.2);
        background-color: #222222;
        border-radius: 8px;
        overflow: hidden; 
        border: 1px solid #ffff00;
    }
    
    /* Table Headers (TH) */
    th {
        padding: 15px;
        text-align: left;
        background-color: #ffff00;
        color: #000000;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.9em;
        border-bottom: 1px solid #000000;
    }

    /* Table Data Cells (TD) */
    td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #444444;
        color: #ffff00;
    }
    
    /* Row Hover Effect */
    tr:hover {
        background-color: #333333;
    }

    /* Styling for the Actions column links */
    .action-links a {
        color: #00ffff;
        margin-right: 8px;
    }
    .action-links a:hover {
        color: #00eeee;
    }

    /* ------------------------------------------------ */
    /* FORM SPECIFIC STYLES (create.php & update.php) */
    /* ------------------------------------------------ */

    form {
        /* This sets the max width and centers the form */
        max-width: 600px; /* Limits the form width */
        margin: 0 auto; /* Centers the form on the page */
        
        background-color: #222222;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(255, 255, 0, 0.2);
        border: 1px solid #ffff00;
    }
    label {
        color: #ffff00;
    }
    input[type="text"],
    input[type="number"],
    input[type="email"] {
        width: calc(100% - 20px);
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ffff00;
        border-radius: 4px;
        box-sizing: border-box;
        background-color: #111111;
        color: #ffff00;
    }
    button[type="submit"] {
        background-color: #ffff00;
        color: #000000;
        padding: 12px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 1.0em;
        font-weight: bold;
        transition: background-color 0.3s;
    }
    button[type="submit"]:hover {
        background-color: #ffee00;
    }
</style>
</head>
<body>

<h2>Software Engineer List</h2>
<a href="create.php" class="add-link">Add New Engineer</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Programming Language</th>
            <th>Years Exp</th>
            <th>Date Added</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($engineers as $eng): ?>
        <tr>
            <td><?= $eng['id'] ?></td>
            <td><?= $eng['firstName'] . " " . $eng['lastName'] ?></td>
            <td><?= $eng['programmingLanguage'] ?></td>
            <td><?= $eng['yearsExperience'] ?></td>
            <td><?= isset($eng['date_added']) ? $eng['date_added'] : 'N/A' ?></td> 
            <td class="action-links">
                <a href="update.php?id=<?= $eng['id'] ?>">Edit</a> |
                <a href="index.php?delete=<?= $eng['id'] ?>" onclick="return confirm('Delete this record?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>