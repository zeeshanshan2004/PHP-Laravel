<!DOCTYPE html>
<html>
<head>
    <title>User CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <h3>Add User</h3>

<form method="POST" action="{{ route('user.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
        <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
        <input type="file" name="image" class="form-control mb-2" required>
        <button type="submit" class="btn btn-success">Save</button>
    </form>

    <hr>

    <h3>User List</h3>

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Image</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        @foreach($users as $index => $user)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
<td>
    @if($user->image)
        <img src="{{ asset('uploads/'.$user->image) }}" width="80">
    @else
        No Image
    @endif
</td>



                <td>
    <a href="{{ route('user.show', $user->id) }}" class="btn btn-info btn-sm">View</a>

    <a href="{{ route('user.edit', $user->id) }}" class="btn btn-warning btn-sm">Edit</a>

    <form action="{{ route('user.delete', $user->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
    </form>
</td>

            </tr>
        @endforeach
        </tbody>
    </table>

</div>

</body>
</html>
