<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function () {
    fetchUsers();

    $('#userForm').on('submit', function (e) {
        e.preventDefault();

        let id = $('#userId').val();
        let url = id ? `/update-user/${id}` : `/store-user`;

        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                name: $('#name').val(),
                email: $('#email').val(),
                password: $('#password').val()
            },
            success: function () {
                resetForm();
                fetchUsers();
            }
        });
    });
});

function fetchUsers() {
    $.get('/fetch-users', function (data) {
        let rows = '';
        data.forEach(user => {
            rows += `
                <tr>
                    <td>${user.id}</td>
                    <td>${user.name}</td>
                    <td>${user.email}</td>
                    <td>******</td>
                    <td>
                        <button class="btn btn-sm btn-warning" onclick="editUser(${user.id})">Edit</button>
                        <button class="btn btn-sm btn-danger" onclick="deleteUser(${user.id})">Delete</button>
                    </td>
                </tr>`;
        });
        $('#userTable').html(rows);
    });
}

function editUser(id) {
    $.get(`/edit-user/${id}`, function (user) {
        $('#userId').val(user.id);
        $('#name').val(user.name);
        $('#email').val(user.email);
        $('#password').val('');
    });
}

function deleteUser(id) {
    if (!confirm('Delete this user?')) return;

    $.ajax({
        url: `/delete-user/${id}`,
        type: 'DELETE',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function () {
            fetchUsers();
        }
    });
}

function resetForm() {
    $('#userId').val('');
    $('#userForm')[0].reset();
}
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('js/user.js') }}"></script>

</body>
</html>

</html>
