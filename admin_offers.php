<?php
require_once 'api/config.php';

// Handle form submission
if ($_POST) {
    $stmt = $pdo->prepare("
        INSERT INTO offers (title, description, discount_percentage, image, start_date, end_date) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $_POST['title'],
        $_POST['description'],
        $_POST['discount'],
        $_POST['image'],
        $_POST['start_date'],
        $_POST['end_date']
    ]);
    $message = "Offer added successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Manage Offers</title>
    <style>
        body { font-family: Arial; max-width: 800px; margin: 50px auto; padding: 20px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        button { background: #d4af37; color: #0f2a44; padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        .delete { color: red; cursor: pointer; }
    </style>
</head>
<body>
    <h1>🥘 Manage Offers</h1>
    
    <?php if (isset($message)) echo "<p style='color:green;'>$message</p>"; ?>
    
    <form method="POST">
        <div class="form-group">
            <label>Title:</label>
            <input type="text" name="title" required>
        </div>
        <div class="form-group">
            <label>Description:</label>
            <textarea name="description" rows="3" required></textarea>
        </div>
        <div class="form-group">
            <label>Discount (%):</label>
            <input type="number" name="discount" min="1" max="100" required>
        </div>
        <div class="form-group">
            <label>Image URL:</label>
            <input type="text" name="image" placeholder="images/offer1.jpg">
        </div>
        <div class="form-group">
            <label>Start Date:</label>
            <input type="datetime-local" name="start_date" required>
        </div>
        <div class="form-group">
            <label>End Date:</label>
            <input type="datetime-local" name="end_date" required>
        </div>
        <button type="submit">Add Offer</button>
    </form>

    <h2>Active Offers</h2>
    <table>
        <tr>
            <th>Title</th>
            <th>Discount</th>
            <th>Valid Until</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php
        $stmt = $pdo->query("SELECT * FROM offers ORDER BY created_at DESC");
        while ($offer = $stmt->fetch()) {
            $status = (strtotime($offer['end_date']) > time() && $offer['is_active']) ? 'Active' : 'Expired';
            echo "<tr>
                <td>{$offer['title']}</td>
                <td>{$offer['discount_percentage']}%</td>
                <td>" . date('M d, Y', strtotime($offer['end_date'])) . "</td>
                <td>{$status}</td>
                <td><span class='delete' onclick='deleteOffer({$offer['id'])}'>Delete</span></td>
            </tr>";
        }
        ?>
    </table>

    <script>
        function deleteOffer(id) {
            if (confirm('Delete this offer?')) {
                fetch(`api/delete_offer.php?id=${id}`).then(() => location.reload());
            }
        }
    </script>
</body>
</html>