

function showSection(section) {
    document.querySelectorAll('.profile-container').forEach((el) => el.classList.add('hidden'));
    document.getElementById(section).classList.remove('hidden');
}

function uploadImage() {
    const uploadInput = document.getElementById('uploadPicture');
    uploadInput.click();
    uploadInput.onchange = () => {
        const file = uploadInput.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = () => {
                document.getElementById('profileImage').src = reader.result;
            };
            reader.readAsDataURL(file);
        }
    };
}

function deleteImage() {
    document.getElementById('profileImage').src = 'default-profile.png';
}

function enableEdit() {
    document.querySelectorAll('.info-section input').forEach(input => input.disabled = false);
    document.querySelector('.save').disabled = false;
}

function saveChanges() {
    document.querySelectorAll('.info-section input').forEach(input => input.disabled = true);
    document.querySelector('.save').disabled = true;
    alert('Changes saved successfully!');
}



// ***************************** Profile *************************************************


