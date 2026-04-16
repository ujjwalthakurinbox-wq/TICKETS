<?php
// Database Connection
$conn = mysqli_connect("localhost", "root", "Ujjwal@1", "tickets_db"); // Change password if you have one

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch all tickets
$sql = "SELECT id, name, email, issue_title, issue, 
               DATE_FORMAT(created_at, '%d %b %Y %H:%i') as date_created, 
               status 
        FROM tickets 
        ORDER BY created_at DESC";

$result = mysqli_query($conn, $sql);
?>
<?php
if (isset($_POST['close_id'])) {
    $id = $_POST['close_id'];

    $stmt = $conn->prepare("UPDATE tickets SET status = 'Closed' WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    // refresh to avoid resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>
<?php mysqli_close($conn); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Tickets</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f9; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        h1 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #007bff; color: white; }
        tr:hover { background-color: #f5f5f5; }
        .status-open { color: green; font-weight: bold; }
        .status-closed { color: red; font-weight: bold; }
        #close{color:red; float:right;}
        .btn { padding: 8px 15px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; }
   .container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        label {
            display: block;
            margin: 15px 0 5px;
            font-weight: bold;
        }
        input[type="text"], input[type="email"], textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        textarea {
            resize: vertical;
        }
        input[type="submit"] {
            background: #007bff;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 20px;
        }
        input[type="submit"]:hover {
            background: #0056b3;
        }
   </style>
</head>
<body>
    <div class="container">
        <div class="container">
        <h1>Raise a Support Ticket</h1>
        
        <form action="submit_ticket.php" method="POST">
            <label for="name">Your Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email Address:</label>
            <input type="email" id="email" name="email" required>

            <label for="issue-title">Issue Title:</label>
            <input type="text" id="issue-title" name="issue-title" required>

            <label for="issue">Issue Description:</label>
            <textarea id="issue" name="issue" rows="5" required></textarea>

            <center>
                <input type="submit" value="Submit Ticket">
            </center>
        </form>
    </div> <h1>All Support Tickets</h1>
      
        <?php if (mysqli_num_rows($result) > 0): ?>
            <table>
                <tr>
                    <th>Date Created</th>
                    <th>Name</th>
                    <th>Issue Title</th>
                    <th>Status</th>
                </tr>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['date_created'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['issue_title']) ?></td>
                    <td>
                        <span class="<?= $row['status'] == 'Open' ? 'status-open' : 'status-closed' ?>">
                            <?= $row['status'] ?>
                             <?php if ($row['status'] != 'Closed') { ?>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="close_id" value="<?php echo $row['id']; ?>">
                <button type="submit" id="close">x</button>
            </form>
        <?php } else { ?>
            <span></span>
        <?php } ?>
                        </span>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p style="text-align:center; padding:50px;">No tickets submitted yet.</p>
        <?php endif; ?>
    </div>
</body>
</html>
