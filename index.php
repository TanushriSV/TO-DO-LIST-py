<?php
// File where tasks are stored
$file = 'todo.json';

// Load tasks from file
$tasks = [];
if (file_exists($file)) {
    $tasks = json_decode(file_get_contents($file), true);
}

// Add new task
if (isset($_POST['new_task']) && !empty(trim($_POST['new_task']))) {
    $tasks[] = ['task' => $_POST['new_task']];
    file_put_contents($file, json_encode($tasks, JSON_PRETTY_PRINT));
    header("Location: index.php");
    exit;
}

// Delete task
if (isset($_GET['delete'])) {
    $index = $_GET['delete'];
    if (isset($tasks[$index])) {
        unset($tasks[$index]);
        $tasks = array_values($tasks); // reindex array
        file_put_contents($file, json_encode($tasks, JSON_PRETTY_PRINT));
    }
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP ToDo List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">My ToDo List</h2>

    <!-- Add Task Form -->
    <form method="post" class="mb-3">
        <div class="input-group">
            <input type="text" name="new_task" class="form-control" placeholder="Enter new task" required>
            <button class="btn btn-primary" type="submit">Add</button>
        </div>
    </form>

    <!-- Tasks -->
    <ul class="list-group">
        <?php if (!empty($tasks)): ?>
            <?php foreach ($tasks as $index => $task): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <?php echo htmlspecialchars($task['task']); ?>
                    <a href="?delete=<?php echo $index; ?>" class="btn btn-sm btn-danger">Delete</a>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li class="list-group-item">No tasks yet!</li>
        <?php endif; ?>
    </ul>
</div>
</body>
</html>