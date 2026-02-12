<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
 <form action="{{ url('/category/store') }}" method="POST">
    @csrf


    
    <input type="text" name="name" placeholder="Enter Category Name">
    <button type="submit">Save</button>
    @if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif


@foreach($categories as $category)
    <h4>{{ $category->name }}</h4>

    @foreach($category->subcategories as $sub)
        <p>-- {{ $sub->name }}</p>
    @endforeach

@endforeach

</form>
</body>
</html>