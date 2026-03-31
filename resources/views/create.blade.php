<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
</head>
<body>

<h2>Create Post</h2>

<form method="POST" action="/posts">
    @csrf

    <input type="text" name="title" placeholder="Enter Title"><br><br>

    <textarea name="content" placeholder="Enter Content"></textarea><br><br>

    <button type="submit">Save Post</button>
</form>

</body>
</html>