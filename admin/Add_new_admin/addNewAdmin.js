document.getElementById('addAdminForm').addEventListener('submit', function(event) {
    event.preventDefault();

    const username = document.getElementById('username').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;

    if (password !== confirmPassword) {
        alert('Passwords do not match!');
        return;
    }

    addAdmin(username, email);
    clearForm();
});

function addAdmin(username, email) {
    const adminList = document.getElementById('adminList');

    const li = document.createElement('li');
    li.classList.add('admin-item');

    li.innerHTML = `
        <span>${username} (${email})</span>
        <div>
            <button onclick="editAdmin(this)">⚙️</button>
            <button onclick="deleteAdmin(this)">🗑️</button>
        </div>
    `;

    adminList.appendChild(li);
}

function clearForm() {
    document.getElementById('username').value = '';
    document.getElementById('email').value = '';
    document.getElementById('password').value = '';
    document.getElementById('confirmPassword').value = '';
}

function editAdmin(button) {
    alert('Edit admin functionality not implemented yet.');
}

function deleteAdmin(button) {
    const adminItem = button.parentNode.parentNode;
    adminItem.remove();
}
