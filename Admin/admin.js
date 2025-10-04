
function searchadmin() {
  
    var query = document.getElementById('search-bar3').value.toLowerCase();

    var admins = document.querySelectorAll('.admin');
    

    admins.forEach(function(admin) {
        var adminData = admin.getAttribute('data-admin');
        
        if (adminData.includes(query)) {
            admin.style.display = 'block'; 
        } else {
            admin.style.display = 'none';  
        }
    });
}




function editadmin(id) {
    window.location.href = `adminedit.php?id=${id}`;
}

function deleteadmin(id) {
    if (confirm("Are you sure you want to delete this admin?")) {
        window.location.href = `Adelete.php?delete=${id}`;
    }
}

