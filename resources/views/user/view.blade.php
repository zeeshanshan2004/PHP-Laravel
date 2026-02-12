<!DOCTYPE html>
<html>
<head>
    <title>View User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header text-center">
                    <h4>User Details</h4>
                </div>

                <div class="card-body text-center">

                    @if($user->image)
                        <img src="{{ asset('uploads/'.$user->image) }}" 
                             alt="User Image"
                             width="150"
                             class="mb-3 rounded">
                    @else
                        <p>No image found</p>
                    @endif

                    <h5>{{ $user->name }}</h5>
                    <p>{{ $user->email }}</p>

                    <a href="{{ route('user.index') }}" class="btn btn-secondary w-100">
                        Back
                    </a>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
