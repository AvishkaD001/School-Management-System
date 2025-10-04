function searchteachers() {
    const input = document.getElementById('search-bar2');
    const filter = input.value.toLowerCase();
    const teacherList = document.querySelectorAll('.teacher');

    teacherList.forEach(teacher => {
        const teacherData = teacher.getAttribute('data-teacher');
        
        if (teacherData.includes(filter)) {
            teacher.style.display = ''; // Show the teacher if it matches the search term
        } else {
            teacher.style.display = 'none'; // Hide the teacher if it doesn't match
        }
    });
}

function editTeacher(id) {
    window.location.href = `EditTeacher.php?id=${id}`;
}

function deleteTeacher(id) {
    if (confirm("Are you sure you want to delete this teacher?")) {
        window.location.href = `delete.php?delete=${id}`;
    }
}


// password generate*****************************

 // Function to generate a random ID
 function generateUniqueID() {
    return 'TID-' + Math.floor(Math.random() * 1000000).toString().padStart(6, '0');
}

// Function to generate a random password
function generatePassword() {
    const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789@#$&!';
    let password = '';
    for (let i = 0; i < 8; i++) {
        password += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    return password;
}

// Event listener for the "Generate ID & Password" button
document.getElementById('generate-btn').addEventListener('click', function () {
    const registrationIdField = document.getElementById('registration-id');
    const passwordField = document.getElementById('password');
    
    // Generate and set the values
    registrationIdField.value = generateUniqueID();
    passwordField.value = generatePassword();
});

// password generate*****************************


