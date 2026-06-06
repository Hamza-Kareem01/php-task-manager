<?php
session_start();
require './db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle adding a new task
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_task'])) {
    $task = mysqli_real_escape_string($conn, $_POST['task']);
    $priority = $_POST['priority'];
    $due_date = $_POST['due_date'];

    $query = "INSERT INTO Tasks (user_id, task, priority, due_date) VALUES ('$user_id', '$task', '$priority', '$due_date')";
    mysqli_query($conn, $query);
    header("Location: tasks.php");
    exit;
}

// Handle marking a task as completed
if (isset($_POST['mark_complete'])) {
    $task_id = $_POST['task_id'];
    $query = "UPDATE Tasks SET completed = 1 WHERE id = $task_id AND user_id = $user_id";
    mysqli_query($conn, $query);
    header("Location: tasks.php");
    exit;
}

// Handle deleting a task
if (isset($_POST['delete_task'])) {
    $task_id = $_POST['task_id'];
    $query = "DELETE FROM Tasks WHERE id = $task_id AND user_id = $user_id";
    mysqli_query($conn, $query);
    header("Location: tasks.php");
    exit;
}

// Fetch tasks
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'created_at';

$query = "SELECT * FROM Tasks WHERE user_id = $user_id";

if ($filter == 'completed') {
    $query .= " AND completed = 1";
} elseif ($filter == 'pending') {
    $query .= " AND completed = 0";
}

$query .= " ORDER BY $sort ASC";
$result = mysqli_query($conn, $query);

//edit tasks
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_task'])) {
    $task_id = $_POST['task_id'];
    $task = mysqli_real_escape_string($conn, $_POST['task']);
    $priority = $_POST['priority'];
    $due_date = $_POST['due_date'];

    $query = "UPDATE Tasks 
              SET task = '$task', priority = '$priority', due_date = '$due_date' 
              WHERE id = $task_id AND user_id = $user_id";
    mysqli_query($conn, $query);

    header("Location: tasks.php");
    exit;
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Tasks</title>
    <link rel="stylesheet" href="./assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        .widget-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            margin-top: -1px; /* Fix overlapping with navbar border */
        }
        .widget {
            text-align: center;
            padding: 15px;
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            width: 48%;
        }
        .analog-clock {
    position: relative;
    width: 120px;
    height: 120px;
    margin: 0 auto;
}

.analog-clock .hour, .analog-clock .minute, .analog-clock .second {
    position: absolute;
    width: 50%;
    height: 4px;
    top: 50%;
    left: 30%;
    transform: translateX(-50%) translateY(-50%); /* Center the clock hands within the circle */
}

.analog-clock .minute {
    height: 3px;
    background: #495057;
}

.analog-clock .second {
    height: 2px;
    background: #dc3545;
}

.analog-clock .hour {
    height: 6px;
    background: #343a40;
}


        .digital-clock {
            font-size: 1.5rem;
            font-weight: bold;
            height: 175px;
            padding: 70px;
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .widget-container {
                flex-direction: column;
                align-items: center;
            }
            .widget {
                width: 100%;
                margin-bottom: 15px;
            }
        }
    </style>
</head>
<body>
<!-- Top Bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Task Manager</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="profile.php">Profile</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<div class="card shadow-sm mt-4">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Task Filters & Sort</h4>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h5 class="text-secondary">Filters</h5>
                <div class="btn-group" role="group">
                    <a href="tasks.php?filter=all#taskList" class="btn btn-outline-primary btn-sm">All</a>
                    <a href="tasks.php?filter=completed#taskList" class="btn btn-outline-success btn-sm">Completed</a>
                    <a href="tasks.php?filter=pending#taskList" class="btn btn-outline-warning btn-sm">Pending</a>
                </div>
            </div>
            <div class="col-md-6 text-end">
                <h5 class="text-secondary">Sort</h5>
                <div class="btn-group" role="group">
                    <a href="tasks.php?sort=created_at#taskList" class="btn btn-outline-dark btn-sm">Creation Date</a>
                    <a href="tasks.php?sort=due_date#taskList" class="btn btn-outline-info btn-sm">Deadline</a>
                    <a href="tasks.php?sort=priority#taskList" class="btn btn-outline-danger btn-sm">Priority</a>
                </div>
            </div>
        </div>
    </div>
</div>
    <div   class="card shadow-sm mt-4">
    <div class="card-header bg-secondary text-white">
        <h4 class="mb-0">Task List</h4>
    </div>
    <div class="card-body">
        <ul id="taskList" class="list-group">
            <?php while ($task = mysqli_fetch_assoc($result)) { ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-bold"><?php echo htmlspecialchars($task['task']); ?></span>
                        <span class="badge bg-<?php echo $task['priority'] === 'high' ? 'danger' : ($task['priority'] === 'medium' ? 'warning' : 'success'); ?>">
                            <?php echo ucfirst($task['priority']); ?>
                        </span>
                        <small class="text-muted">(Due: <?php echo $task['due_date']; ?>)</small>
                    </div>
                    <div>
                        <?php if ($task['completed']): ?>
                            <span class="text-success fw-bold">Completed</span>
                        <?php else: ?>
                            <form action="tasks.php" method="post" class="d-inline">
                                <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
                                <button class="btn btn-success btn-sm" type="submit" name="mark_complete">Mark Complete</button>
                            </form>
                        <?php endif; ?>
                        <form action="tasks.php" method="post" class="d-inline">
                            <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
                            <button class="btn btn-danger btn-sm" type="submit" name="delete_task">Delete</button>
                        </form>
                        <button type="button" 
                                class="btn btn-warning btn-sm" 
                                data-bs-toggle="modal" 
                                data-bs-target="#editTaskModal"
                                data-task-id="<?php echo $task['id']; ?>"
                                data-task-name="<?php echo htmlspecialchars($task['task']); ?>"
                                data-task-priority="<?php echo $task['priority']; ?>"
                                data-task-due-date="<?php echo $task['due_date']; ?>">
                            Edit
                        </button>
                    </div>
                </li>
            <?php } ?>
        </ul>
    </div>
</div>


<div class="card shadow-sm mt-4">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Add Tasks</h4>
    </div>
    <div class="card-body">
        <form action="tasks.php" method="post" class="row g-3">
            <div class="col-md-6">
                <label for="taskInput" class="form-label">New Task</label>
                <input type="text" id="taskInput" name="task" class="form-control" placeholder="Enter your task" required>
            </div>
            <div class="col-md-3">
                <label for="prioritySelect" class="form-label">Priority</label>
                <select id="prioritySelect" name="priority" class="form-select">
                    <option value="low">Low</option>
                    <option value="medium" selected>Medium</option>
                    <option value="high">High</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="dueDate" class="form-label">Due Date</label>
                <input type="date" id="dueDate" name="due_date" class="form-control" required>
            </div>
            <div class="col-md-12 text-end">
                <button type="submit" name="add_task" class="btn btn-success btn-sm">
                    <i class="bi bi-plus-circle"></i> Add Task
                </button>
            </div>
        </form>
    </div>
</div>

    <!-- Widgets Section -->
    <div class="widget-container">
        <!-- Analog Clock Widget -->
        <div class="widget">
            <div class="analog-clock" id="analogClock">
                <div class="hour" id="hourHand"></div>
                <div class="minute" id="minuteHand"></div>
                <div class="second" id="secondHand"></div>
            </div>
            <p class="mt-3">Today: <span id="date"></span></p>
        </div>

        <!-- Digital Clock Widget -->
        <div class="widget">
            <div class="digital-clock" id="digitalClock"></div>
        </div>
    </div>
<!-- Footer Section -->
<footer class="footer bg-dark text-white py-3 mt-4">
    <div class="container text-center">
        <p class="mb-0">© 2024. All Rights Reserved.</p>
    </div>
</footer>



    <!-- Edit Task Modal -->
<div class="modal fade" id="editTaskModal" tabindex="-1" aria-labelledby="editTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="tasks.php" method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="editTaskModalLabel">Edit Task</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="task_id" id="edit_task_id">
                    <div class="mb-3">
                        <label for="edit_task_name" class="form-label">Task</label>
                        <input type="text" class="form-control" name="task" id="edit_task_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_task_priority" class="form-label">Priority</label>
                        <select class="form-select" name="priority" id="edit_task_priority">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_due_date" class="form-label">Due Date</label>
                        <input type="date" class="form-control" name="due_date" id="edit_due_date" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_task" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
    <script>
    const editTaskModal = document.getElementById('editTaskModal');
    editTaskModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const taskId = button.getAttribute('data-task-id');
        const taskName = button.getAttribute('data-task-name');
        const taskPriority = button.getAttribute('data-task-priority');
        const taskDueDate = button.getAttribute('data-task-due-date');

        // Populate modal fields
        document.getElementById('edit_task_id').value = taskId;
        document.getElementById('edit_task_name').value = taskName;
        document.getElementById('edit_task_priority').value = taskPriority;
        document.getElementById('edit_due_date').value = taskDueDate;
    });
</script>

<script>
// Function to update the analog clock
function updateAnalogClock() {
    const now = new Date();
    const hour = now.getHours();
    const minute = now.getMinutes();
    const second = now.getSeconds();

    const hourHand = document.getElementById('hourHand');
    const minuteHand = document.getElementById('minuteHand');
    const secondHand = document.getElementById('secondHand');

    // Correcting the angle calculation to keep hands inside the clock
    const hourDeg = (hour % 12) * 30 + (minute / 2);  // 30 degrees per hour, adjust with minutes
    const minuteDeg = minute * 6; // 6 degrees per minute
    const secondDeg = second * 6; // 6 degrees per second

    hourHand.style.transform = `rotate(${hourDeg}deg)`;
    minuteHand.style.transform = `rotate(${minuteDeg}deg)`;
    secondHand.style.transform = `rotate(${secondDeg}deg)`;
}


        // Function to update the digital clock and date
        function updateDigitalClock() {
            const now = new Date();
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('date').textContent = now.toLocaleDateString(undefined, options);

            const hours = now.getHours().toString().padStart(2, '0');
            const minutes = now.getMinutes().toString().padStart(2, '0');
            const seconds = now.getSeconds().toString().padStart(2, '0');

            document.getElementById('digitalClock').textContent = `${hours}:${minutes}:${seconds}`;
        }

        // Update both clocks every second
        setInterval(() => {
            updateAnalogClock();
            updateDigitalClock();
        }, 1000);

        // Initialize the clocks
        updateAnalogClock();
        updateDigitalClock();
    </script>
    <script>// Automatically scroll to the Task List if the URL contains '#taskList'
window.addEventListener('load', () => {
    const taskListSection = document.getElementById('taskList');
    if (window.location.hash === '#taskList' && taskListSection) {
        taskListSection.scrollIntoView({ behavior: 'smooth' });
    }
});
</script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</body>
</html>
