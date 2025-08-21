function loadUsers() {
    fetch('fetch_users.php')
        .then(res => res.json())
        .then(data => {
            const tbody = document.getElementById('userTableBody');
            tbody.innerHTML = '';
            data.forEach(user => {
                let statusClass = (user.status === 'online') ? 'status-online' : 'status-offline';
                let statusText = (user.status === 'online') ? 'Online' : 'Offline';
                tbody.innerHTML += `
                    <tr>
                        <td><img src="assets/uploads/avatars/${user.avatar}" class="avatar"></td>
                        <td>${user.username}</td>
                        <td><span class="${statusClass}">${statusText}</span></td>
                        <td>${user.email}</td>
                        <td>${user.register_date}</td>
                    </tr>
                `;
            });
        });
}

// Refresh data setiap 5 detik
setInterval(loadUsers, 5000);
