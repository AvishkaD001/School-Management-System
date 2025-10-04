
<?php
include 'Config.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['addmarks'])) {

    $registration_id = trim($_POST['registration_id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $maths = intval($_POST['maths'] ?? 0); 
    $science = intval($_POST['science'] ?? 0);
    $information_technology = intval($_POST['information_technology'] ?? 0);
    $buddhism = intval($_POST['buddhism'] ?? 0);
    $english = intval($_POST['english'] ?? 0);

   
    if (empty($registration_id) || empty($name) || $maths < 0 || $science < 0 || $information_technology < 0 || $buddhism < 0 || $english < 0) {
        die("Error: All fields are required and marks must be non-negative integers.");
    }


    $stmt = $conn->prepare("INSERT INTO smarks (student_registration_id, student_name, maths, science, information_technology, buddhism, english) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        die("Error preparing statement: " . $conn->error);
    }


    $stmt->bind_param("ssiiiii", $registration_id, $name, $maths, $science, $information_technology, $buddhism, $english);

    if ($stmt->execute()) {
        echo "<script type='text/javascript'>alert('Student Marks add success');</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

 
    $stmt->close();
} 


$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="Teacher.css">
    <script src="teacherprofile.js" defer></script>
    <title>Schoo Management System</title>
    <style>
       
        h1 {
            color: #0056b3;
            text-align: center;
            margin-bottom: 20px;
        }
        h3 {
            color: #007BFF;
            margin-bottom: 10px;
        }
        .container {
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            max-width: 600px;
        }
        button {
            margin: 5px;
            padding: 10px 20px;
            cursor: pointer;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #0056b3;
        }
        button.selected {
            background-color: #28a745;
            color: white;
        }
        .hidden {
            display: none;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="number"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }
        input[type="number"]:disabled {
            background-color: #e9ecef;
            cursor: not-allowed;
        }
        form button[type="submit"] {
            display: block;
            width: 100%;
            background-color: #28a745;
            color: white;
            font-size: 16px;
        }
        form button[type="submit"]:hover {
            background-color: #218838;
        }
        .cancel-button {
            display: block;
            width: 100%;
            margin-top: 10px;
            background-color: #dc3545;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 4px;
            padding: 10px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .cancel-button:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

<header>
       
        <nav class="navbar">
            <div class="logo">
                <a href="#">Logo</a>
            </div>
            <ul class="nav-links">
            <li><a href="#">Dashboard</a></li>
                <li><a href="Teachertimetableshow.php">TimeTables</a></li>
                <li><a href="teachereventsview.php">Events</a></li>
                <li><a href="AddMarks.php"class="active">Add Marks</a></li>
                <li><a href="ViewMarks.php">View Marks</a></li>
                <li><a href="Teachesmassages.php">Messages</a></li>
                <li><a href="teacherAnnoucement.php">Announcements</a></li>
                <li><a href="TeacherSuuport.php">Support</a></li>
                <li><a href="Teachersendmassages.php">Send Messages</a></li>
                <li><a href="Teacherprofile.php">Profile</a></li>
            </ul>
        </nav>
    </header>



<h1>Grade Marks Management</h1>
    <div class="container">
        <!-- Grade Selection -->
        <div class="grade">
            <h3>Select a Grade:</h3>
            <button onclick="showSections('10')">10</button>
            <button onclick="showSections('11')">11</button>
            <button onclick="showSections('12')">12</button>
        </div>

        <!-- Sections for Each Grade -->
        <div class="section hidden" id="sectionDiv1">
            <h3>Grade 10 Sections:</h3>
            <div id="sectionButtons1">
                <button onclick="showStudents('10A')">10A</button>
                <button onclick="showStudents('10B')">10B</button>
                <button onclick="showStudents('10C')">10C</button>
                <button onclick="showStudents('10D')">10D</button>
            </div>
        </div>

        <div class="section hidden" id="sectionDiv2">
            <h3>Grade 11 Sections:</h3>
            <div id="sectionButtons2">
                <button onclick="showStudents('11A')">11A</button>
                <button onclick="showStudents('11B')">11B</button>
                <button onclick="showStudents('11C')">11C</button>
                <button onclick="showStudents('11D')">11D</button>
            </div>
        </div>

        <div class="section hidden" id="sectionDiv3">
            <h3>Grade 12 Sections:</h3>
            <div id="sectionButtons3">
                <button onclick="showStudents('Maths 12A')">Maths 12A</button>
                <button onclick="showStudents('Maths 12B')">Maths 12B</button>

                <button onclick="showStudents('Science 12A')">Science 12A</button>
                <button onclick="showStudents('Science 12B')">Science 12B</button>

                <button onclick="showStudents('Tec 12A')">Tec 12A</button>
                <button onclick="showStudents('Tec 12B')">Tec 12B</button>
                
            </div>
        </div>

    
        <div class="student hidden" id="studentDiv">
            <div id="studentButtons"></div>
        </div>


        <div class="subjects hidden" id="marksDiv">
            <h3>Subjects:</h3>
            <p>Only the teacher assigned to a subject can add marks.</p>
            <form id="marksForm" action="#"  method="POST" onsubmit="submitMarks()">
                <div id="subjectsList">
                    <label for="maths">Student_registration_id:</label> 
                    <input type="text" id="registration_id" name="registration_id"required><br>

                    <label for="maths">Student name:</label> 
                    <input type="text" id="name" name="name" required><br>

                    <label for="maths">Maths:</label>
                    <input type="number" id="maths" name="maths" required ><br>
                    <label for="science">Science:</label>
                    <input type="number" id="science" name="science" required><br>
                    <label for="InfomationTechnology">Information Technology:</label>
                    <input type="number" id="InfomationTechnology" name="InfomationTechnology"required ><br>
                    <label for="Buddhism">Buddhism:</label>
                    <input type="number" id="Buddhism" name="Buddhism" required><br>
                    <label for="English">English:</label>
                    <input type="number" id="English" name="English"  required><br>
                </div>
                <button type="submit" name="addmarks"  >Submit Marks</button>
            </form>
            <button class="cancel-button" onclick="cancelMarks()">Cancel</button>
        </div>

        
    </div>

    <script>
        function showSections(grade) {
            document.getElementById('sectionDiv1').classList.add('hidden');
            document.getElementById('sectionDiv2').classList.add('hidden');
            document.getElementById('sectionDiv3').classList.add('hidden');
            document.getElementById('studentDiv').classList.add('hidden');
            document.getElementById('marksDiv').classList.add('hidden');

            const sectionDiv = document.getElementById(`sectionDiv${grade === '10' ? 1 : grade === '11' ? 2 : 3}`);
            sectionDiv.classList.remove('hidden');
        }



        function showStudents(section) {
            const studentDiv = document.getElementById('studentDiv');
            const studentButtons = document.getElementById('studentButtons');
            
            studentButtons.innerHTML = '<p>Loading students...</p>';
            studentDiv.classList.remove('hidden');
            document.getElementById('marksDiv').classList.add('hidden');

            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'fetch_students.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function () {
                if (xhr.status === 200) {
                    studentButtons.innerHTML = xhr.responseText;
                
          
                } else {
                    studentButtons.innerHTML = '<p>Error loading students. Please try again later.</p>';
                }
            };
            xhr.onerror = function () {
                studentButtons.innerHTML = '<p>Failed to connect to the server.</p>';
            };
            xhr.send('grade=' + encodeURIComponent(section));
        }







        

        function fetchTeacherSubject(teacherId) {
            return fetch(`get_teacher_subject.php?teacher_id=${teacherId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.subject) {
                        return data.subject; 
                    } else {
                        throw new Error('Error fetching subject');
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    return null; 
                });
        }
        function showMarksForm(studentId, teacherId) {
            fetchTeacherSubject(teacherId).then(teacherSubject => {
                if (teacherSubject) {
                    document.getElementById('marksDiv').classList.remove('hidden');
                    const subjects = ['maths', 'science', 'InfomationTechnology', 'Buddhism', 'English'];

                    subjects.forEach(subject => {
                        const inputElement = document.getElementById(subject);
                        inputElement.disabled = subject.toLowerCase() !== teacherSubject.toLowerCase();
                    });
                }
            });
        }

        


        function submitMarks(event) {
            event.preventDefault();
            const form = event.target;
            const formData = new FormData(form);

   
            console.log('Form submitted:', formData);
        }



        



        function cancelMarks() {
            document.getElementById('marksDiv').classList.add('hidden');
        }
    </script>
</body>
</html>
