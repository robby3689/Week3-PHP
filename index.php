<?php
// Task 1: Magic Number Game

// Generate a random number between 1 and 1000
$number = rand(1, 1000);

// Decide the result based on divisibility rules
if ($number % 3 == 0 && $number % 5 == 0) {
    $result = "FizzBuzz";
} elseif ($number % 3 == 0) {
    $result = "Fizz";
} elseif ($number % 5 == 0) {
    $result = "Buzz";
} else {
    $result = $number; // Just the number itself
}

// Task 2: Fetch Users from API

// Function to get users from JSONPlaceholder API
function getUsers() {
    $url = "https://jsonplaceholder.typicode.com/users";
    $data = file_get_contents($url);   // Fetch JSON data
    return json_decode($data, true);   // Convert JSON to PHP array
}

// Call the function
$users = getUsers();
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Assignment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        .section {
            margin-bottom: 50px;
        }
        .user-card {
            background: white;
            padding: 15px;
            margin: 10px auto;
            border-radius: 8px;
            width: 400px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .user-card h2 {
            margin: 0;
            color: #2c3e50;
        }
        .user-card p {
            margin: 5px 0;
        }
    </style>
</head>
<body>

<!-- Task 1 Output -->
<div class="section">
    <h1>Task 1: Magic Number Game</h1>
    <p><strong>Number:</strong> <?php echo $number; ?></p>
    <p><strong>Result:</strong> <?php echo $result; ?></p>
</div>

<!-- Task 2 Output -->
<div class="section">
    <h1>Task 2: User List from API</h1>
    <?php 
    // Loop through each user and display their info
    for ($i = 0; $i < count($users); $i++): ?>
        <div class="user-card">
            <h2><?php echo $users[$i]['name']; ?></h2>
            <p><strong>Email:</strong> <?php echo $users[$i]['email']; ?></p>
            <p><strong>Address:</strong> 
                <?php echo $users[$i]['address']['street']; ?>, 
                <?php echo $users[$i]['address']['city']; ?>
            </p>
        </div>
    <?php endfor; ?>
</div>

</body>
</html>
