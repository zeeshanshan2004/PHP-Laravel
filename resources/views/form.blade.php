<!DOCTYPE html>
<html>
<head>
    <title>Simple Form</title>
</head>
<body>

    <h2>Simple Laravel Form</h2>

<form action="/submit-data" method="POST">
    @csrf

    <input type="text" name="name" placeholder="Name"><br><br>

    <select name="category">
        <option value="">Select Category</option>
        <option value="Mobile">Mobile</option>
        <option value="Laptop">Laptop</option>
        <option value="Clothes">Clothes</option>
    </select><br><br>

    <button type="submit">Submit</button>
</form>








</body>
</html>
