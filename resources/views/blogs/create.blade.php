<!DOCTYPE html>
<html>
<head>
    <title>New Blog</title>
</head>
<body>
    <h1>New Blog Create</h1>

    <a href="{{ route('blogs.index') }}">← Siyahıya qayıt</a>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('blogs.store') }}" enctype="multipart/form-data">
        @csrf

        <label>Title:</label><br>
        <input type="text" name="title" value="{{ old('title') }}"><br><br>

        <label>Content:</label><br>
        <textarea name="content" id="editor">{{ old('content') }}</textarea><br><br>

        <label>Main Photo:</label><br>
        <input type="file" name="main_image"><br><br>

        <button type="submit">Yarat</button>
    </form>

    <!-- CKEditor  -->
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('editor');
    </script>
</body>
</html>
