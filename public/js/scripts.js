let users = JSON.parse(localStorage.getItem('users')) || [];

function renderUsers() {
  const table = document.getElementById('userTable');
  table.innerHTML = '';

  users.forEach((user, index) => {
    table.innerHTML += `
      <tr>
        <td>${index + 1}</td>
        <td>${user.name}</td>
        <td>${user.email}</td>
        <td>${user.password}</td>
        <td>
          <button class="btn btn-sm btn-warning" onclick="editUser(${index})">Edit</button>
          <button class="btn btn-sm btn-danger" onclick="deleteUser(${index})">Delete</button>
        </td>
      </tr>`;
  });

  localStorage.setItem('users', JSON.stringify(users));
}

document.getElementById('userForm').addEventListener('submit', function (e) {
  e.preventDefault();

  const id = document.getElementById('userId').value;
  const name = document.getElementById('name').value;
  const email = document.getElementById('email').value;
  const password = document.getElementById('password').value;

  if (id === '') {
    users.push({ name, email, password });
  } else {
    users[id] = { name, email, password };
  }

  resetForm();
  renderUsers();
});

function editUser(index) {
  document.getElementById('userId').value = index;
  document.getElementById('name').value = users[index].name;
  document.getElementById('email').value = users[index].email;
  document.getElementById('password').value = users[index].password;
}

function deleteUser(index) {
  if (confirm('Are you sure?')) {
    users.splice(index, 1);
    renderUsers();
  }
}

function resetForm() {
  document.getElementById('userId').value = '';
  document.getElementById('userForm').reset();
}

renderUsers();
