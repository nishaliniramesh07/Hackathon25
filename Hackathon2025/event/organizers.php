<?php
// Step 1: Connect to the database
$conn = new mysqli("localhost", "root", "", "eventregister_data");

// Step 2: Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Step 3: Fetch registered users
$sql = "SELECT name, rollno, email, phone, college FROM registration";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registered Participants</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eaeaea;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin: 20px auto;
            background-color: #fff;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #007BFF;
            color: white;
        }

        tr:nth-child(even){
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #d1e7fd;
        }
    </style>
</head>
<body>

    <h2>Registered Participants</h2>

    <table>
        <tr>
            <th>Name</th>
            <th>Roll No</th>
            <th>Email</th>
            <th>Phone</th>
            <th>College</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            // Output each row
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . htmlspecialchars($row["name"]) . "</td>
                        <td>" . htmlspecialchars($row["rollno"]) . "</td>
                        <td>" . htmlspecialchars($row["email"]) . "</td>
                        <td>" . htmlspecialchars($row["phone"]) . "</td>
                        <td>" . htmlspecialchars($row["college"]) . "</td>
                    </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No registrations found</td></tr>";
        }

        $conn->close();
        ?>
    </table>

</body>
</html>
