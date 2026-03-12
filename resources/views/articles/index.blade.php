<ul>       
    @foreach($articles as $key => $article)
        <li><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></li>
    @endforeach
</ul>
<a href="{{ route("articles.create") }}">Création</a>