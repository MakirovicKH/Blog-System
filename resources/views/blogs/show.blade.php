<!DOCTYPE html>
<html>
<head>
    <title>Blog Details</title>
</head>
<body>
    <h1>{{ $blog->title }}</h1>

    <a href="{{ route('blogs.index') }}">← Back to Blog List</a><br><br>

    <small>Published at: {{ $blog->created_at->format('d.m.Y') }}</small><br><br>

    @if ($blog->main_image)
        <img src="{{ asset('storage/' . $blog->main_image) }}" width="400"><br><br>
    @endif

    <div>
        {!! $blog->content !!}
    </div>
</body>
</html>
