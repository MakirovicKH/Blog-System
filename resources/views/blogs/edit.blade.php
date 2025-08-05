<!DOCTYPE html>
<html>
<head>
    <title>Edit Blog</title>
</head>
<body>
    <h1>Edit Blog</h1>

    <a href="{{ route('blogs.index') }}">← Back to Blog List</a>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('blogs.update', $blog->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Title:</label><br>
        <input type="text" name="title" value="{{ old('title', $blog->title) }}"><br><br>

        <label>Content:</label><br>
        <textarea name="content" id="editor">{{ old('content', $blog->content) }}</textarea><br><br>

        <label>Current Image:</label><br>
        @if ($blog->main_image)
            <img src="{{ asset('storage/' . $blog->main_image) }}" width="150"><br>
        @else
            <i>No image available</i><br>
        @endif

        <label>Upload New Image (optional):</label><br>
        <input type="file" name="main_image"><br><br>

        <button type="submit">Save Changes</button>
    </form>

    <!-- CKEditor Integration -->
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('editor');
    </script>
</body>
</html>
