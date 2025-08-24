<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Page</title>
</head>
<body>
    <h1>EDIT MESSAGES</h1>
        <form action="{{ route('posts.update', $post) }}" method="POST">
            @csrf
            @method('PUT')
            <label>Title</label><br>
            <input type="text" name="title" value="{{ $post->title, old('title') }}"><br>
            <label>Content</label><br>
            <textarea name="body">{{ $post->body, old('body') }}</textarea><br>
            <a href="{{ route('posts.index') }}">Cancel</a>
            <button type="submit" id="saveBtn">Save</button>
                <script>
                    const btn = document.getElementById('saveBtn');
                    btn.addEventListener('click', function() {
                        btn.disabled = true;
                        btn.innerText = "Updating...";
                        btn.form.submit();
                    });
                </script>
        </form>
        @if($errors->any())
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
</body>
</html>
