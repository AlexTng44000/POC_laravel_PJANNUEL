<ul>       
    <h1>{{ $article->title }}</h1><br>
    <p>{{ $article->text }}</p>
    <a href="{{ route('articles.edit', $article) }}">upgrader<a>

    <form action="{{ route('articles.destroy', $article) }}" method ="post">
        @method('delete')
        @csrf
        <button role="submit">supprimer</button>    
    </form>
</ul>