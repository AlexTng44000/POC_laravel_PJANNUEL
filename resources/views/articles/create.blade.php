<form action="{{ route('articles.store') }}" method="post">
    @csrf
    <div>
        <input type="text" name="title" value="{{ old('title') }}">
        @error('title')
            {{ $message }}
        @enderror
    </div>
    <br>
    <div>
        <textarea name="text">{{ old('text') }}</textarea>
        @error('text')
            {{ $message }}
        @enderror
    </div>
    <br>
        <input type="submit" value="create">
</form>
