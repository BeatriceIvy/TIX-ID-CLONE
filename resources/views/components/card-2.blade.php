<a href="{{ route('movies.show', $id) }}" class="card-link" style="text-decoration: none; color: inherit;">
    <div class="card">
        <img src="{{ asset('assets/image/' . $poster) }}" alt="{{ $title }}" class="card-img">
        <h1 class="content-title">{{ $title }}</h1>
    </div>
</a>