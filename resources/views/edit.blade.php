<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
</head>
<body>

<h2>Edit Post</h2>

<form method="POST" action="/posts/{{ $post->id }}">
    @csrf
    @method('PUT')

    <input type="text" name="title" value="{{ $post->title }}"><br><br>

    <textarea name="content">{{ $post->content }}</textarea><br><br>

    <button type="submit">Update Post</button>
</form>

</body>
</html>