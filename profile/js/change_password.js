function checkpass(){
    // Check if the new password and confirm password match
    if (newPassword === confirmPassword) {
        document.getElementById('message').textContent = 'Passwords match!';
    } else {
        document.getElementById('message').textContent = 'Passwords do not match!';
    }
}
