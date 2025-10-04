function searchStudent() {
    const input = document.getElementById('search-bar');
    const filter = input.value.toLowerCase();
    const studentList = document.querySelectorAll('.student');

    studentList.forEach(student => {
        const studentData = student.getAttribute('data-student');
        
        if (studentData.includes(filter)) {
            student.style.display = ''; 
        } else {
            student.style.display = 'none'; 
        }
    });
}

function editStudent(id) {
    window.location.href = `EditStudent.Php?id=${id}`;
}

function deleteStudent(id) {
    if (confirm("Are you sure you want to delete this Student?")) {
        window.location.href = `Sdelete.php?delete=${id}`;
    }
}


// password generate*****************************

 function generateUniqueID1() {
    return 'SID-' + Math.floor(Math.random() * 1000000).toString().padStart(6, '0');
}

function generatePassword1() {
    const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789@#$&!';
    let password = '';
    for (let i = 0; i < 8; i++) {
        password += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    return password;
}

document.getElementById('sgenerate-btn').addEventListener('click', function () {
    const registrationIdField = document.getElementById('sregistration-id');
    const passwordField = document.getElementById('spassword');
    
  
    registrationIdField.value = generateUniqueID1();
    passwordField.value = generatePassword1();
});

// password generate*****************************