<form action="{{ route('articles.update', $article) }}" method="post">
    @method('put')
    @csrf
    <div>
        <input type="text" name="title" value="{{ old('title') ?? $article->title }}">
        @error('title')
            {{ $message }}
        @enderror
    </div>
    <br>
    <div>
        <textarea name="text">{{ $article->text }}</textarea>
        @error('text')
            {{ $message }}
        @enderror
    </div>
    <br>
        <input type="submit" value="upgrader">
</form>

