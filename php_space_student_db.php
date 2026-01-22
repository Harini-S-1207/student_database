<?php
session_start();

// Initialize students array in session if not exists
if (!isset($_SESSION['students'])) {
    $_SESSION['students'] = [
        [
            'id' => 1,
            'name' => 'Alex Chen',
            'studentId' => 'STU001',
            'email' => 'alex.chen@university.edu',
            'phone' => '+1 234-567-8901',
            'dob' => '2003-05-15',
            'major' => 'Computer Science',
            'year' => 'Sophomore',
            'gpa' => '3.8',
            'enrollmentDate' => '2022-09-01'
        ],
        [
            'id' => 2,
            'name' => 'Maria Garcia',
            'studentId' => 'STU002',
            'email' => 'maria.garcia@university.edu',
            'phone' => '+1 234-567-8902',
            'dob' => '2002-11-20',
            'major' => 'Physics',
            'year' => 'Junior',
            'gpa' => '3.9',
            'enrollmentDate' => '2021-09-01'
        ]
    ];
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $newId = max(array_column($_SESSION['students'], 'id')) + 1;
                $_SESSION['students'][] = [
                    'id' => $newId,
                    'name' => $_POST['name'],
                    'studentId' => $_POST['studentId'],
                    'email' => $_POST['email'],
                    'phone' => $_POST['phone'],
                    'dob' => $_POST['dob'],
                    'major' => $_POST['major'],
                    'year' => $_POST['year'],
                    'gpa' => $_POST['gpa'],
                    'enrollmentDate' => $_POST['enrollmentDate']
                ];
                break;
            
            case 'edit':
                foreach ($_SESSION['students'] as $key => $student) {
                    if ($student['id'] == $_POST['id']) {
                        $_SESSION['students'][$key] = [
                            'id' => $_POST['id'],
                            'name' => $_POST['name'],
                            'studentId' => $_POST['studentId'],
                            'email' => $_POST['email'],
                            'phone' => $_POST['phone'],
                            'dob' => $_POST['dob'],
                            'major' => $_POST['major'],
                            'year' => $_POST['year'],
                            'gpa' => $_POST['gpa'],
                            'enrollmentDate' => $_POST['enrollmentDate']
                        ];
                        break;
                    }
                }
                break;
            
            case 'delete':
                $_SESSION['students'] = array_values(array_filter($_SESSION['students'], function($s) {
                    return $s['id'] != $_POST['id'];
                }));
                break;
        }
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

// Get search term
$searchTerm = isset($_GET['search']) ? strtolower($_GET['search']) : '';

// Filter students
$filteredStudents = array_filter($_SESSION['students'], function($student) use ($searchTerm) {
    if (empty($searchTerm)) return true;
    return strpos(strtolower($student['name']), $searchTerm) !== false ||
           strpos(strtolower($student['studentId']), $searchTerm) !== false ||
           strpos(strtolower($student['email']), $searchTerm) !== false ||
           strpos(strtolower($student['major']), $searchTerm) !== false;
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Space Student Database</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #1a0f3e 0%, #4a1a5c 50%, #1e293b 100%);
            min-height: 100vh;
            padding: 2rem;
            position: relative;
            overflow-x: hidden;
        }

        .stars {
            position: fixed;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .star {
            position: absolute;
            width: 2px;
            height: 2px;
            background: #fef08a;
            border-radius: 50%;
            opacity: 0.3;
            animation: twinkle 3s infinite;
        }

        @keyframes twinkle {
            0%, 100% { opacity: 0.2; }
            50% { opacity: 0.8; }
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .header h1 {
            color: white;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }

        .header p {
            color: #67e8f9;
            font-size: 1.2rem;
        }

        .rocket {
            font-size: 2rem;
        }

        .controls {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(103, 232, 249, 0.3);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 32px rgba(103, 232, 249, 0.2);
        }

        .controls-inner {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .search-box {
            flex: 1;
            min-width: 300px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(103, 232, 249, 0.5);
            border-radius: 8px;
            color: white;
            font-size: 1rem;
        }

        .search-box input::placeholder {
            color: rgba(103, 232, 249, 0.5);
        }

        .search-icon {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #67e8f9;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
        }

        .btn-primary {
            background: linear-gradient(135deg, #06b6d4 0%, #3b82f6 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(6, 182, 212, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(6, 182, 212, 0.4);
        }

        .btn-small {
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
        }

        .btn-edit {
            background: rgba(59, 130, 246, 0.2);
            color: #93c5fd;
        }

        .btn-edit:hover {
            background: rgba(59, 130, 246, 0.3);
        }

        .btn-delete {
            background: rgba(239, 68, 68, 0.2);
            color: #fca5a5;
        }

        .btn-delete:hover {
            background: rgba(239, 68, 68, 0.3);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .students-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
        }

        .student-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(168, 85, 247, 0.3);
            border-radius: 12px;
            padding: 1.5rem;
            transition: all 0.3s;
        }

        .student-card:hover {
            border-color: rgba(103, 232, 249, 0.5);
            box-shadow: 0 8px 32px rgba(103, 232, 249, 0.2);
            transform: scale(1.05);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .card-title h3 {
            color: white;
            font-size: 1.25rem;
            margin-bottom: 0.25rem;
        }

        .card-title p {
            color: #67e8f9;
            font-size: 0.875rem;
        }

        .card-actions {
            display: flex;
            gap: 0.5rem;
        }

        .card-info {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            font-size: 0.875rem;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
        }

        .info-label {
            color: #c084fc;
        }

        .info-value {
            color: white;
            font-weight: 500;
        }

        .info-value.major {
            color: #67e8f9;
        }

        .info-value.gpa {
            color: #86efac;
            font-weight: 700;
        }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: linear-gradient(135deg, #312e81 0%, #581c87 100%);
            border: 1px solid rgba(103, 232, 249, 0.5);
            border-radius: 12px;
            padding: 2rem;
            max-width: 600px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(103, 232, 249, 0.3);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .modal-header h2 {
            color: white;
            font-size: 1.5rem;
        }

        .close-btn {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0.25rem 0.5rem;
        }

        .close-btn:hover {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            color: #67e8f9;
            font-size: 0.875rem;
        }

        .form-group input,
        .form-group select {
            padding: 0.75rem;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(103, 232, 249, 0.5);
            border-radius: 8px;
            color: white;
            font-size: 1rem;
        }

        .form-group select option {
            background: #312e81;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .form-actions .btn {
            flex: 1;
        }

        .no-results {
            text-align: center;
            padding: 3rem;
            color: #67e8f9;
            font-size: 1.125rem;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .students-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Animated stars -->
    <div class="stars">
        <?php for ($i = 0; $i < 50; $i++): ?>
            <div class="star" style="left: <?= rand(0, 100) ?>%; top: <?= rand(0, 100) ?>%; animation-delay: <?= rand(0, 3000) ?>ms;"></div>
        <?php endfor; ?>
    </div>

    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>
                <span class="rocket">🚀</span>
                Student Database
                <span class="rocket" style="transform: scaleX(-1);">🚀</span>
            </h1>
            <p>Exploring the Universe of Knowledge</p>
        </div>

        <!-- Search and Add Controls -->
        <div class="controls">
            <div class="controls-inner">
                <div class="search-box">
                    <span class="search-icon">🔍</span>
                    <input type="text" 
                           id="searchInput" 
                           placeholder="Search students by name, ID, email, or major..."
                           value="<?= htmlspecialchars($searchTerm) ?>"
                           onkeyup="searchStudents()">
                </div>
                <button class="btn btn-primary" onclick="openAddModal()">
                    ➕ Add Student
                </button>
            </div>
        </div>

        <!-- Students Grid -->
        <div class="students-grid">
            <?php if (empty($filteredStudents)): ?>
                <div class="no-results" style="grid-column: 1 / -1;">
                    No students found in the cosmos...
                </div>
            <?php else: ?>
                <?php foreach ($filteredStudents as $student): ?>
                    <div class="student-card">
                        <div class="card-header">
                            <div class="card-title">
                                <h3><?= htmlspecialchars($student['name']) ?></h3>
                                <p><?= htmlspecialchars($student['studentId']) ?></p>
                            </div>
                            <div class="card-actions">
                                <button class="btn btn-small btn-edit" onclick='openEditModal(<?= json_encode($student) ?>)'>
                                    ✏️
                                </button>
                                <button class="btn btn-small btn-delete" onclick="deleteStudent(<?= $student['id'] ?>)">
                                    🗑️
                                </button>
                            </div>
                        </div>
                        <div class="card-info">
                            <div class="info-row">
                                <span class="info-label">Email:</span>
                                <span class="info-value"><?= htmlspecialchars($student['email']) ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Phone:</span>
                                <span class="info-value"><?= htmlspecialchars($student['phone']) ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">DOB:</span>
                                <span class="info-value"><?= htmlspecialchars($student['dob']) ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Major:</span>
                                <span class="info-value major"><?= htmlspecialchars($student['major']) ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Year:</span>
                                <span class="info-value"><?= htmlspecialchars($student['year']) ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">GPA:</span>
                                <span class="info-value gpa"><?= htmlspecialchars($student['gpa']) ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Enrolled:</span>
                                <span class="info-value"><?= htmlspecialchars($student['enrollmentDate']) ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal -->
    <div id="modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Add New Student</h2>
                <button class="close-btn" onclick="closeModal()">✕</button>
            </div>
            <form method="POST" id="studentForm">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="studentId" value="">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="name" id="name" required>
                    </div>
                    <div class="form-group">
                        <label>Student ID *</label>
                        <input type="text" name="studentId" id="studentIdInput" required>
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" id="email" required>
                    </div>
                    <div class="form-group">
                        <label>Phone *</label>
                        <input type="tel" name="phone" id="phone" required>
                    </div>
                    <div class="form-group">
                        <label>Date of Birth *</label>
                        <input type="date" name="dob" id="dob" required>
                    </div>
                    <div class="form-group">
                        <label>Major *</label>
                        <input type="text" name="major" id="major" required>
                    </div>
                    <div class="form-group">
                        <label>Year *</label>
                        <select name="year" id="year" required>
                            <option value="">Select Year</option>
                            <option value="Freshman">Freshman</option>
                            <option value="Sophomore">Sophomore</option>
                            <option value="Junior">Junior</option>
                            <option value="Senior">Senior</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>GPA *</label>
                        <input type="text" name="gpa" id="gpa" required>
                    </div>
                    <div class="form-group">
                        <label>Enrollment Date *</label>
                        <input type="date" name="enrollmentDate" id="enrollmentDate" required>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        💾 <span id="submitText">Add Student</span>
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('modal').classList.add('active');
            document.getElementById('modalTitle').textContent = 'Add New Student';
            document.getElementById('formAction').value = 'add';
            document.getElementById('submitText').textContent = 'Add Student';
            document.getElementById('studentForm').reset();
            document.getElementById('studentId').value = '';
        }

        function openEditModal(student) {
            document.getElementById('modal').classList.add('active');
            document.getElementById('modalTitle').textContent = 'Edit Student';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('submitText').textContent = 'Update Student';
            
            document.getElementById('studentId').value = student.id;
            document.getElementById('name').value = student.name;
            document.getElementById('studentIdInput').value = student.studentId;
            document.getElementById('email').value = student.email;
            document.getElementById('phone').value = student.phone;
            document.getElementById('dob').value = student.dob;
            document.getElementById('major').value = student.major;
            document.getElementById('year').value = student.year;
            document.getElementById('gpa').value = student.gpa;
            document.getElementById('enrollmentDate').value = student.enrollmentDate;
        }

        function closeModal() {
            document.getElementById('modal').classList.remove('active');
        }

        function deleteStudent(id) {
            if (confirm('Are you sure you want to delete this student?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="${id}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        function searchStudents() {
            const searchTerm = document.getElementById('searchInput').value;
            window.location.href = '<?= $_SERVER['PHP_SELF'] ?>?search=' + encodeURIComponent(searchTerm);
        }

        // Close modal on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });

        // Close modal on background click
        document.getElementById('modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>