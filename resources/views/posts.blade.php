<!DOCTYPE html>
<html>
<head>
    <title>All Posts</title>
</head>
<body>

<h2>All Posts</h2>

<a href="/posts/create">Create New Post</a>

<hr>

@foreach($posts as $post)
    <h3>{{ $post->title }}</h3>
    <p>{{ $post->content }}</p>
    <small>User ID: {{ $post->user_id }}</small>

    <!-- EDIT BUTTON -->
    <a href="/posts/{{ $post->id }}/edit">Edit</a>

    <!-- DELETE BUTTON -->
    <form action="/posts/{{ $post->id }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">Delete</button>
    </form>

    <hr>
@endforeach

</body>
</html>