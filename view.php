<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Inventory Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body style="display:block; background-color:#f4f7fe; padding:20px;">

  <div class="dashboard-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
      <h1 style="text-align: left; margin: 0;">Product Inventory Dashboard</h1>
      <a href="index.html" class="btn-submit" style="text-decoration: none; padding: 10px 20px;">+ Add Product</a>
    </div>

    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Date Added</th>
            <th>Model / SKU</th>
            <th>Price</th>
            <th>Category</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $conn = new mysqli("localhost", "root", "", "structure");
          if (!$conn->connect_error) {
            $result = $conn->query("SELECT * FROM products ORDER BY id DESC");

            if ($result && $result->num_rows > 0) {
              while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td><strong>#".$row['id']."</strong></td>
                        <td style='font-weight:600; color:#1e293b;'>".htmlspecialchars($row['product'])."</td>
                        <td>".htmlspecialchars($row['date'])."</td>
                        <td><code>".htmlspecialchars($row['model'])."</code></td>
                        <td style='font-weight:600; color:#4f46e5;'>$".number_format($row['price'], 2)."</td>
                        <td><span class='badge'>".htmlspecialchars($row['category'])."</span></td>
                      </tr>";
              }
            } else {
              echo "<tr><td colspan='6' style='text-align:center; padding: 40px 0; color:#64748b;'>No products found in stock.</td></tr>";
            }
            $conn->close();
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>