<?php
include 'includes/header.php';
include 'dbconnect.php';
?>

<main>
    <h1>Registered Users</h1>

    <?php
    $sql = "SELECT * FROM registrations ORDER BY created_at DESC";
    $result = $conn->query($sql);

    if($result->num_rows > 0) {
        echo "<table>";
        echo "<tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Profile Image</th>
                <th>Document</th>
                <th>Registered On</th>
                <th>Actions</th>
              </tr>";

        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row['id']."</td>";
            echo "<td>".ucfirst($row['first_name'])." ".ucfirst($row['last_name'])."</td>";
            echo "<td>".$row['email']."</td>";
            echo "<td>".$row['phone']."</td>";

            // Display profile image
            if($row['profile_image'] != "") {
                echo "<td><img src='uploads/images/".$row['profile_image']."' width='50'></td>";
            } else {
                echo "<td>--</td>";
            }

            // Display document link
            if($row['document_file'] != "") {
                echo "<td><a href='uploads/documents/".$row['document_file']."' target='_blank'>View</a></td>";
            } else {
                echo "<td>--</td>";
            }

            echo "<td>".$row['created_at']."</td>";

            // Actions: Edit / Delete
            echo "<td>
                    <a class='btn' href='edit.php?id=".$row['id']."'>Edit</a> 
                    <a class='btn' href='delete.php?id=".$row['id']."' onclick=\"return confirm('Are you sure?')\">Delete</a>
                  </td>";

            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p>No registrations found.</p>";
    }
    ?>
</main>

<?php include 'includes/footer.php'; ?>
