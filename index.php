<?php
$conn = new mysqli("localhost", "root", "","tododdle");
if ($conn->connect_error){
    die("Connection Failed!" . $conn->connect_error);
}

if(isset($_POST["add_task"])){
    $task = $_POST["task"];
    $conn -> query("INSERT INTO task (task_name) VALUES ('$task')");
    header("Location: index.php");
}

if(isset($_GET["delete"])){
    $id = $_GET["delete"];
    $conn -> query("DELETE FROM task WHERE task_id = '$id'");
    header("Location: index.php");
}


if(isset($_GET["complete"])){
    $id = $_GET["complete"];
    $conn -> query("UPDATE task SET task_status = 'completed' WHERE task_id = '$id'");
    header("Location: index.php");
}

$result = $conn->query("SELECT * FROM task ORDER BY task_id DESC");
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tododdle</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <div class="container">
        <h1>Tododdle</h1>
        <form class="add_form" action="index.php" method="post">
            <input type="text" name="task" placeholder="Enter new Task: " id="">
            <button type="submit" name="add_task">Add Task</button>
        </form>
        <ul>
            <?php while($row = $result->fetch_assoc()): ?>
                <li>
                    <?php echo $row["task_name"]; ?>
                    <div class="actions">
                        <a href="index.php?complete=<?php echo $row['task_id']; ?>">Complete</a>
                        <a href="index.php?delete=<?php echo $row['task_id']; ?>">Delete</a>
                    </div>
                </li>
            <?php endwhile ?>
        </ul>
    </div>
</body>
</html>