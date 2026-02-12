<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <form action="/subcategory/store" method="POST">
    @csrf

    <select name="category_id">
    @foreach($categories as $category)
        <option value="{{ $category->id }}">
            {{ $category->name }}
        </option>
    @endforeach
</select>


    <input type="text" name="name" placeholder="Enter SubCategory Name">
    <button type="submit">Save</button>
</form>


</body>
</html>