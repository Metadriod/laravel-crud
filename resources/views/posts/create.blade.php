<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Page</title>
</head>
<body>
    <h1>CREATE NEW MESSAGES</h1>
        <form action="{{ route('posts.store') }}" method="POST">
            @csrf
            <label>Title</label><br>
            <input type="text" name="title" value="{{ old('title') }}"><br>
            <label>Content</label><br>
            <textarea name="body">{{ old('body') }}</textarea><br>
            <a href="{{ route('posts.index') }}">Cancel</a>
            <button type="submit" id="saveBtn">Save</button>
                <script>
                    const btn = document.getElementById('saveBtn');
                    btn.addEventListener('click', function() {
                        btn.disabled = true;
                        btn.innerText = "Saving...";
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
