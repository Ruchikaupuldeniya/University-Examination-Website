<?php
/**
 * UNIVERSITY EXAM MANAGEMENT SYSTEM
 * Admin Dashboard – Professional Version
 * Tech: PHP 8+, MySQL, HTML5, CSS3
 * Level: University / Final Year Project
 */

session_start();
require_once 'config.php';

// ---------------- AUTH GUARD ----------------
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$msg = "";

// ---------------- HELPERS ----------------
function clean($data) {
    return htmlspecialchars(trim($data));
}

// ---------------- ACTIONS ----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ADD SEMESTER
    if ($_POST['action'] === 'add_semester') {
        $stmt = $conn->prepare("INSERT INTO semesters (semester_name, year, status) VALUES (?, ?, 'open')");
        $stmt->bind_param("si", $_POST['semester_name'], $_POST['year']);
        $stmt->execute();
        $msg = "Semester added successfully";
    }

    // ADD STUDENT
    if ($_POST['action'] === 'add_student') {
        $password = md5($_POST['password']); // kept for academic use

        $stmt = $conn->prepare("INSERT INTO users (username, password, role, name) VALUES (?, ?, 'student', ?)");
        $stmt->bind_param("sss", $_POST['username'], $password, $_POST['name']);
        $stmt->execute();
        $uid = $stmt->insert_id;

        $stmt2 = $conn->prepare("INSERT INTO students (user_id, roll_number) VALUES (?, ?)");
        $stmt2->bind_param("is", $uid, $_POST['roll']);
        $stmt2->execute();

        $msg = "Student registered successfully";
    }

    // ADD SUBJECT
    if ($_POST['action'] === 'add_subject') {
        $stmt = $conn->prepare("INSERT INTO subjects (code, name) VALUES (?, ?)");
        $stmt->bind_param("ss", $_POST['subject_code'], $_POST['subject_name']);
        $stmt->execute();
        $msg = "Subject added successfully";
    }

    // ADD MARKS
    if ($_POST['action'] === 'add_marks') {
        $stmt = $conn->prepare("INSERT INTO results (student_id, subject_id, marks) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $_POST['student_id'], $_POST['subject_id'], $_POST['marks']);
        $stmt->execute();
        $msg = "Marks recorded successfully";
    }
}

// ---------------- DATA FETCH ----------------
$students = $conn->query("SELECT st.id, u.name FROM students st JOIN users u ON st.user_id = u.id");
$subjects = $conn->query("SELECT * FROM subjects");
$results = $conn->query("SELECT u.name, s.code, r.marks FROM results r JOIN students st ON r.student_id=st.id JOIN users u ON st.user_id=u.id JOIN subjects s ON r.subject_id=s.id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Admin Panel</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header>
    <div class="header-brand">
     
        <h1>📊 University Examination Management System</h1>
    </div>
    <div class="nav">
        <a href="logout.php">🚪 Logout</a>
    </div>
</header>

<div class="container">

<?php if($msg): ?><div class="alert"><?= $msg ?></div><?php endif; ?>

<div class="grid">

<div class="card">
    <h2>➕ Add Semester</h2>
    <form method="post">
        <input type="hidden" name="action" value="add_semester">
        <input name="semester_name" placeholder="Enter semester name (e.g., Spring 2024)" required>
        <input type="number" name="year" placeholder="Academic Year (e.g., 2024)" required>
        <button>Add Semester</button>
    </form>
</div>

<div class="card">
    <h2>👤 Register Student</h2>
    <form method="post">
        <input type="hidden" name="action" value="add_student">
        <input name="username" placeholder="Create username" required>
        <input type="password" name="password" placeholder="Set password" required>
        <input name="name" placeholder="Student full name" required>
        <input name="roll" placeholder="Roll number" required>
        <button>Register Student</button>
    </form>
</div>

<div class="card">
    <h2>📚 Add Subject</h2>
    <form method="post">
        <input type="hidden" name="action" value="add_subject">
        <input name="subject_code" placeholder="Subject code (e.g., CS101)" required>
        <input name="subject_name" placeholder="Subject name" required>
        <button>Add Subject</button>
    </form>
</div>

<div class="card">
    <h2>📝 Enter Marks</h2>
    <form method="post">
        <input type="hidden" name="action" value="add_marks">
        <select name="student_id" required>
            <option value="">Select Student</option>
            <?php while($s=$students->fetch_assoc()): ?>
                <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
            <?php endwhile; ?>
        </select>
        <select name="subject_id" required>
            <option value="">Select Subject</option>
            <?php while($sub=$subjects->fetch_assoc()): ?>
                <option value="<?= $sub['id'] ?>"><?= htmlspecialchars($sub['name']) ?> (<?= htmlspecialchars($sub['code']) ?>)</option>
            <?php endwhile; ?>
        </select>
        <input type="number" name="marks" min="0" max="100" placeholder="Marks (0–100)" required>
        <button>Save Marks</button>
    </form>
</div>

</div>

<div class="card mt-lg">
    <h2>📊 Student Results</h2>
    <?php 
    $results = $conn->query("SELECT u.name, s.code, s.name as subject_name, r.marks FROM results r JOIN students st ON r.student_id=st.id JOIN users u ON st.user_id=u.id JOIN subjects s ON r.subject_id=s.id");
    if($results->num_rows > 0): 
    ?>
    <table>
        <thead>
            <tr>
                <th>Student</th>
                <th>Subject</th>
                <th>Code</th>
                <th>Marks</th>
            </tr>
        </thead>
        <tbody>
        <?php while($r=$results->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($r['name']) ?></td>
                <td><?= htmlspecialchars($r['subject_name']) ?></td>
                <td><?= htmlspecialchars($r['code']) ?></td>
                <td><strong><?= $r['marks'] ?>/100</strong></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p class="text-center text-muted">No results recorded yet</p>
    <?php endif; ?>
</div>

</div>
</body>
</html>