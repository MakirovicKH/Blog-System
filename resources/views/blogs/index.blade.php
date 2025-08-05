<!DOCTYPE html>
<html>
<head>
    <title>Blog List</title>
</head>
<body>
    <h1>Blog List</h1>

    <a href="{{ route('blogs.create') }}">+ Yeni Blog</a>

    <form method="GET" action="{{ route('blogs.index') }}">
        <input type="text" name="search" placeholder="Search by title" value="{{ request('search') }}">
        <input type="date" name="date" value="{{ request('date') }}">
        <button type="submit">Axtar</button>
    </form>

    <ul>
        @foreach ($blogs as $blog)
            <li>
                <h3><a href="{{ route('blogs.show', $blog->id) }}">{{ $blog->title }}</a></h3>
                <small>{{ $blog->created_at->format('d.m.Y') }}</small><br>
                @if ($blog->main_image)
                    <img src="{{ asset('storage/' . $blog->main_image) }}" width="150">
                @endif
                <p>{{ \Illuminate\Support\Str::limit(strip_tags($blog->content), 100) }}</p>

                <a href="{{ route('blogs.edit', $blog->id) }}">Redaktə et</a> |
                <form method="POST" action="{{ route('blogs.destroy', $blog->id) }}" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Sil</button>
                </form>
            </li>
        @endforeach
    </ul>

    {{ $blogs->withQueryString()->links() }}
</body>
</html>
