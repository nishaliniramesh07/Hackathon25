<?php
// Step 1: Connect to the database
$conn = new mysqli("localhost", "root", "", "eventregister_data");

// Step 2: Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Step 3: Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name  = $_POST["name"] ?? '';
    $rollno = $_POST["rollno"] ?? '';
    $email = $_POST["email"] ?? '';
    $phone = $_POST["phone"] ?? '';
    $college = $_POST["college"] ?? '';

    // Optional: Debug what you’re receiving
    //var_dump($name, $rollno, $email, $phone, $college);

    // Step 4: Prepare SQL statement
    $stmt = $conn->prepare("INSERT INTO registration (name, rollno, email, phone, college) VALUES (?, ?, ?, ?, ?)");
    
    // Step 5: Check if statement prepared successfully
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    // Step 6: Bind values to placeholders
    $stmt->bind_param("sssss", $name, $rollno, $email, $phone, $college);

    // Step 7: Execute and handle result
    if ($stmt->execute()) {
        echo "<script>alert('🎉 Registered Successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }

    // Step 8: Cleanup
    $stmt->close();
}

$conn->close();
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Registration Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-image: url('imagee(1).jpg'); /* Example image */
            background-size: cover; /* Cover the entire background */
            background-position: center; /* Center the image */
           
        }

        .form-container {
            background-color: rgba(65, 64, 64, 0.5); /* White background with transparency */
            padding: 20px;
            border-radius: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 300px;
            transition: transform 0.3s;
            box-shadow: inset -3px -3px rgba(0, 0, 0, 0.5);
        }

        .form-container:hover {
            transform: scale(1.05);
        }

        .registration-form {
            display: flex;
            flex-direction: column;
        }

        .registration-form h2 {
            color: white;
            font-size: 2rem;
            border-bottom: 4px solid rgba(255, 255, 255, 0.5);
            text-align: center;
            margin-bottom: 20px;
        }

        .registration-form label {
            color: rgb(231, 228, 228);
            margin-bottom: 5px;
        }

        .registration-form input,
        .registration-form select {
            padding: 10px;
            color: white;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 20px;
            background-color: rgba(70, 68, 68, 0.5);
            transition: border-color 0.3s;
        }

        .registration-form input:focus,
        .registration-form select:focus {
            border-color: #007BFF;
            outline: none;
        }

        .registration-form button {
            padding: 10px;
            background-color: #007BFF;
            color: rgb(221, 214, 214);
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .registration-form button:hover {
            background-color: #0056b3;
        }

    </style>
</head>
<body>
    <div class="form-container">
        <form class="registration-form" method="POST" action="">
            <h2>Event Registration</h2>
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" placeholder="Enter name" required>

            <label for="rollno">Roll Number:</label>
            <input type="text" id="rollno" name="rollno" placeholder="Enter roll number" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Enter email" required>

            <label for="phone">Phone Number:</label>
            <input type="tel" id="phone" name="phone" placeholder="Enter phone number" required>

            <label for="college">College Name:</label>
            <input type="text" id="college" name="college" placeholder="Enter college name" required>


            <button type="submit">Register</button>
        </form>
    </div>

    
</body>
</html>