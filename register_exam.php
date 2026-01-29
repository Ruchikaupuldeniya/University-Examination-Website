<?php
session_start();      //Starts/resumes a session.
include 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
    header('Location: index.php');
}

$student_id = $_SESSION['student_id'];         
//The student ID is stored in a session when they log in.
$msg = '';

// Register for exam
if (isset($_POST['action']) && $_POST['action'] == 'register') {   
    //This runs only when the form is submitted.
    $subject_id = $_POST['subject_id'];
    $semester_id = $_POST['semester_id'];
    
    // Check if already registered
    $check = $conn->query("SELECT * FROM exam_registrations WHERE student_id=$student_id AND subject_id=$subject_id AND semester_id=$semester_id");  //Checks if the student has already registered for the same subject in the same semester.Prevents duplicate entries, ensuring data integrity.
    
    if ($check->num_rows > 0) {
        $msg = "Already registered for this subject in this semester!";
    } else {
        $conn->query("INSERT INTO exam_registrations (student_id, subject_id, semester_id) VALUES ($student_id, $subject_id, $semester_id)");
        $msg = "Successfully registered for exam!";
    }
}

// Get open semesters
$semesters = $conn->query("SELECT * FROM semesters WHERE status='open'");

// Get all subjects
$subjects = $conn->query("SELECT * FROM subjects");

// Get registered subjects for this student
$registered = $conn->query("SELECT er.id, s.name, sem.semester_name FROM exam_registrations er JOIN subjects s ON er.subject_id = s.id JOIN semesters sem ON er.semester_id = sem.id WHERE er.student_id=$student_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Registration</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="header-brand">
            <h1>📝 Exam Registration</h1>
        </div>
        <div class="nav">
            <a href="student.php">📊 Results</a>
            <a href="register_exam.php">📋 Register</a>
            <a href="logout.php">🚪 Logout</a>
        </div>
    </header>
    
    <div class="container">
        <?php if($msg) echo "<div class='alert'>" . htmlspecialchars($msg) . "</div>"; ?>
        
        <!-- Register for Exam -->
        <div class="card">
            <h2>Register for Exam</h2>
            <form method="POST">
                <input type="hidden" name="action" value="register">
                <select name="semester_id" required>
                    <option value="">Select Semester</option>
                    <?php while($row = $semesters->fetch_assoc()) { ?>
                        <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['semester_name']) . " (" . $row['year'] . ")"; ?></option>
                    <?php } ?>
                </select>
                <?php $subjects->data_seek(0); ?>
                <select name="subject_id" required>
                    <option value="">Select Subject</option>
                    <?php while($row = $subjects->fetch_assoc()) { ?>
                        <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['name']); ?> (<?php echo htmlspecialchars($row['code']); ?>)</option>
                    <?php } ?>
                </select>
                <button type="submit">✓ Register</button>
            </form>
        </div>
        
        <!-- My Registrations -->
        <div class="card">
            <h2>Your Exam Registrations</h2>
            <?php if($registered->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Semester</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($row = $registered->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['semester_name']); ?></td>
                        <td><span style="background: #dcfce7; color: #065f46; padding: 0.375rem 0.75rem; border-radius: 0.375rem; font-weight: 600; display: inline-block;">✓ Registered</span></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
            <?php else: ?>
                <p class="text-center text-muted">No exam registrations yet</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
