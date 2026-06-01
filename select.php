<?php
include 'CONNECT.PHP';


$result = mysqli_query($conn,"SELECT * FROM bibi");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MOTION SENSOR</title>
</head>
<body>
    <table border="10">
        <tr>
            <th>ID</th>
            <th>MOTION</th>
            <th>TIMESTAMP</th>
        </tr>
        <?php
        while($row = mysqli_fetch_assoc($result)){?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['Motion']; ?></td>
            <td><?php echo $row['Time']; ?></td>
            
        </tr>

        <?php } ?>
    </table>
</body>
</html>