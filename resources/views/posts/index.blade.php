<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
</head>
<body>
    <h1>ALL MESSAGES</h1>
       <h2><a href="{{ route('posts.create') }}">CREATE NEW MESSAGE</a></h2>
        @if(session('success'))
        <p>{{ session('success') }}</p>
        @endif
        @foreach($posts as $post)
            <h2>{{ $post->title }}</h2>
            <p>{{ $post->body }}</p>
            <a href="{{ route('posts.show', $post) }}">View |</a>
            <a href="{{ route('posts.edit', $post) }}">Edit</a>
            <form action="{{ route('posts.destroy', $post) }}" method="POST"
            onsubmit="return confirm('Are you sure to delete this message?');" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
</form>
<hr>
        @endforeach
</body>
</html>
