@extends('panel_control.components.main')

@section('styles')
<style>
.movie-poster{
    width:70px;
    height:100px;
    object-fit:cover;
    border-radius:8px;
    box-shadow:0 2px 6px rgba(0,0,0,.15);
}

.card{
    border:none;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,.08);
    transition:.3s;
}

.card:hover{
    box-shadow:0 8px 20px rgba(0,0,0,.12);
}

.table th,
.table td{
    padding:15px;
    vertical-align:middle;
}

.table-responsive{
    overflow-x:auto;
}

#favorites-table{
    border-collapse:separate;
    border-spacing:0 10px;
}

#favorites-table tbody tr{
    background:#fff;
    box-shadow:0 2px 6px rgba(0,0,0,.08);
    transition:.2s;
}

#favorites-table tbody tr:hover{
    transform:translateY(-2px);
    box-shadow:0 4px 12px rgba(0,0,0,.12);
}

.btn-detail{
    margin-right:6px;
}

.empty-state{
    padding:60px 20px;
}

.empty-state i{
    color:#adb5bd;
}

.modal-body table th{
    width:160px;
    background:#f8f9fa;
}

.modal-body table td,
.modal-body table th{
    padding:12px;
}
</style>
@endsection

@section('content')
<section class="section">
  <div class="section-header">
    <h1>{{ __('messages.my_favorites') }}</h1>
  </div>

  <div class="section-body">
    <div class="row mt-4">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h4>{{ __('messages.favorite_movies') }}</h4>
          </div>

          <div class="card-body">
            <div id="favorites-content">

@if($favorites->count() > 0)

<div class="table-responsive">

    <table class="table" id="favorites-table">

        <thead>
           <tr>
    <th>Poster</th>
    <th>Title</th>
    <th>Year</th>
    <th>Type</th>
    <th>Action</th>
</tr>
        </thead>

        <tbody>

            @foreach($favorites as $movie)

            <tr>

                <td width="100">
<img
    src="{{ $movie->poster }}"
    class="movie-poster"
    onerror="this.src='https://via.placeholder.com/70x100?text=No+Image'">
                </td>

                <td>{{ $movie->title }}</td>

                <td>{{ $movie->year }}</td>

                <td>{{ $movie->type }}</td>

<td>

<button
    class="btn btn-info btn-sm btn-detail"
    data-id="{{ $movie->imdb_id }}">
    <i class="fas fa-eye"></i> Detail
</button>

<button
    class="btn btn-danger btn-sm btn-delete"
    data-id="{{ $movie->id }}">
    <i class="fas fa-trash"></i> Hapus
</button>

</td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

@else

<div class="empty-state text-center">

    <i class="fas fa-heart-broken fa-3x text-muted mb-3 d-block"></i>

    <h5 class="text-muted">
        {{ __('messages.no_favorites') }}
    </h5>

    <p class="text-muted">
        {{ __('messages.start_favorites') }}
    </p>

    <a href="{{ route('movies.index') }}" class="btn btn-primary">
        <i class="fas fa-search"></i>
        Cari Movie
    </a>

</div>

@endif

</div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>

<div class="modal fade" id="movieModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Detail Movie</h5>

                <button
                    type="button"
                    class="close"
                    data-dismiss="modal">

                    <span>&times;</span>

                </button>
            </div>

            <div
                class="modal-body"
                id="movieDetailContent">

                Loading...

            </div>

        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>

// DETAIL MOVIE
$(document).on('click', '.btn-detail', function () {

    let imdbID = $(this).data('id');

    $('#movieModal').modal('show');

$('#movieDetailContent').html(`
<div class="text-center py-5">
    <div class="spinner-border text-primary"></div>
    <p class="mt-3 mb-0">Loading movie detail...</p>
</div>
`);

    $.ajax({
        url: `https://www.omdbapi.com/?apikey=5601de&i=${imdbID}`,
        type: 'GET',

        success: function(movie) {

            let html = `
                <div class="row">

                    <div class="col-md-4">
                        <img
                            src="${movie.Poster}"
                            class="img-fluid rounded">
                    </div>

                    <div class="col-md-8">

<h3 class="mb-3 text-primary">
    ${movie.Title}
</h3>

<table class="table table-striped table-bordered">

                            <tr>
                                <th>Year</th>
                                <td>${movie.Year}</td>
                            </tr>

                            <tr>
                                <th>Genre</th>
                                <td>${movie.Genre}</td>
                            </tr>

                            <tr>
                                <th>Director</th>
                                <td>${movie.Director}</td>
                            </tr>

                            <tr>
                                <th>Actors</th>
                                <td>${movie.Actors}</td>
                            </tr>

                            <tr>
                                <th>IMDb Rating</th>
                                <td>${movie.imdbRating}</td>
                            </tr>

                            <tr>
                                <th>Plot</th>
                                <td>${movie.Plot}</td>
                            </tr>

                        </table>

                    </div>

                </div>
            `;

            $('#movieDetailContent').html(html);
        }
    });

});

// HAPUS FAVORITE
$(document).on('click', '.btn-delete', function () {

    if (!confirm('Yakin ingin menghapus favorite ini?')) {
        return;
    }

    let id = $(this).data('id');

    $.ajax({

        url: '/favorites/' + id,

        type: 'DELETE',

        data: {
            _token: '{{ csrf_token() }}'
        },

        success: function(response) {

            alert(response.message);

            location.reload();

        }

    });

});

</script>
@endsection
