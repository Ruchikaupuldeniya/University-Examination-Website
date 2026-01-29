<?php
session_start();
include 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
    header('Location: index.php');
}

// Get student ID
$user_id = $_SESSION['user_id'];
$student = $conn->query("SELECT id FROM students WHERE user_id = $user_id")->fetch_assoc();
$student_id = $student['id'];
$_SESSION['student_id'] = $student_id;

// Get student results
$results = $conn->query("SELECT s.name, s.code, r.marks FROM results r JOIN subjects s ON r.subject_id = s.id WHERE r.student_id = $student_id");

// Calculate Grade
function getGrade($marks) {
    if ($marks >= 90) return 'A+';
    if ($marks >= 80) return 'A';
    if ($marks >= 70) return 'B+';
    if ($marks >= 60) return 'B';
    if ($marks >= 50) return 'C+';
    if ($marks >= 40) return 'C';
    if ($marks >= 30) return 'D';
    return 'F';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="header-brand">
            <h1>📈 Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></h1>
        </div>
        <div class="nav">
            <a href="student.php">📊 Results</a>
            <a href="register_exam.php">📋 Register Exam</a>
            <a href="logout.php">🚪 Logout</a>
        </div>
    </header>
    
    <div class="container">
        <div class="card">
            <h2>Your Academic Results</h2>
            <?php if($results->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Code</th>
                        <th>Marks</th>
                        <th>Grade</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($row = $results->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['code']); ?></td>
                        <td><strong><?php echo $row['marks']; ?>/100</strong></td>
                        <td>
                            <span class="grade <?php echo strtolower(str_replace('+', '', getGrade($row['marks']))); ?>">
                                <?php echo getGrade($row['marks']); ?>
                            </span>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
            <?php else: ?>
                <p class="text-center text-muted">No results available yet</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
