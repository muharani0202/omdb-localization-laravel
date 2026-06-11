@extends('panel_control.components.main')


@section('styles')
<style>
.movie-poster{
    width:70px;
    height:100px;
    object-fit:cover;
    border-radius:8px;
    box-shadow:0 2px 6px rgba(0,0,0,.2);
}

.table td{
    vertical-align:middle;
}

.card{
    border:none;
    box-shadow:0 4px 12px rgba(0,0,0,.08);
}

.btn-detail{
    margin-bottom:5px;
}

.empty-state{
    padding:50px 0;
}

.empty-state i{
    color:#6c757d;
}

.card{
    border:none;
    box-shadow:0 4px 12px rgba(0,0,0,.08);
    transition:.3s;
}

.card:hover{
    box-shadow:0 8px 20px rgba(0,0,0,.12);
}

#movie-table {
    border-collapse: separate;
    border-spacing: 0 10px;
}

#movie-table tbody tr {
    background: #fff;
    box-shadow: 0 2px 6px rgba(0,0,0,.08);
}
</style>
@endsection


@section('content')
<section class="section">
  <div class="section-header">
    <h1>{{ __('messages.movies') }}</h1>
  </div>

  <div class="section-body">
    <div class="row mt-4">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h4>{{ __('messages.all_movies') }}</h4>
          </div>

          <div class="card-body">
            <div class="row mb-4">
    <div class="col-md-6 offset-md-6">
        <div class="input-group">
            <input
                type="text"
                id="search-input"
                class="form-control"
                placeholder="Cari film...">

            <div class="input-group-append">
                <span class="input-group-text bg-primary text-white">
                    <i class="fas fa-search"></i>
                </span>
            </div>
        </div>
    </div>
</div>

            <div class="table-responsive">
              <table class="table table-striped" id="movie-table">
                <thead>
                  <tr>
                    <th>{{ __('messages.poster') }}</th>
                    <th>{{ __('messages.title') }}</th>
                    <th>{{ __('messages.year') }}</th>
                    <th>{{ __('messages.type') }}</th>
                    <th>{{ __('messages.action') }}</th>
                  </tr>
                </thead>

                <tbody id="movie-container">
<tr id="empty-row">
    <td colspan="5">
        <div class="empty-state text-center">
            <i class="fas fa-film fa-4x mb-3"></i>

            <h5>Search Movie</h5>

            <p class="text-muted">
                Ketik judul film untuk mulai mencari.
            </p>
        </div>
    </td>
</tr>
                </tbody>
              </table>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@section('scripts')
<script>
$(document).ready(function () {

    console.log('Movie page loaded');

    let timeout = null;

    $('#search-input').on('keyup', function () {

        clearTimeout(timeout);

        let keyword = $(this).val().trim();

        console.log('Keyword:', keyword);

        timeout = setTimeout(function () {

            if (keyword === '') {
                console.log('Keyword kosong');

$('#movie-container').html(`
<tr>
    <td colspan="5">
        <div class="empty-state text-center">
            <i class="fas fa-film fa-4x mb-3"></i>
            <h5>Search Movie</h5>
            <p class="text-muted">
                Ketik judul film untuk mulai mencari.
            </p>
        </div>
    </td>
</tr>
`);

                return;
            }

            $.ajax({
                url: "{{ route('movies.index') }}",
                type: "GET",
                data: {
                    q: keyword
                },

                beforeSend: function () {

                    console.log('AJAX request dikirim');

                    $('#movie-container').html(`
                        <tr>
                            <td colspan="5" class="text-center">
                                Loading...
                            </td>
                        </tr>
                    `);
                },

                success: function (response) {

                    console.log('AJAX SUCCESS');
                    console.log(response);

                    let html = '';

                    if (!response.movies) {

                        console.error('response.movies tidak ada');
                        console.log('Response:', response);

                        html = `
                            <tr>
                                <td colspan="5" class="text-danger text-center">
                                    response.movies tidak ditemukan
                                </td>
                            </tr>
                        `;

                    } else if (response.movies.length === 0) {

                        html = `
                            <tr>
                                <td colspan="5" class="text-center">
                                    Movie tidak ditemukan
                                </td>
                            </tr>
                        `;

                    } else {

                        response.movies.forEach(function(movie) {

                            console.log(movie);

                            html += `
                                <tr>
                                    <td>
                                        <img
    src="${movie.Poster}"
    class="movie-poster"
    onerror="this.src='https://via.placeholder.com/70x100?text=No+Image'">
                                    </td>
                                    <td>${movie.Title}</td>
                                    <td>${movie.Year}</td>
                                    <td>${movie.Type}</td>
                                    <td>

<button
    class="btn btn-info btn-sm btn-detail mr-1"
    data-id="${movie.imdbID}">
    <i class="fas fa-eye"></i> Detail
</button>

<button
    class="btn btn-danger btn-sm btn-favorite"
    data-id="${movie.imdbID}"
    data-title="${movie.Title}"
    data-year="${movie.Year}"
    data-poster="${movie.Poster}"
    data-type="${movie.Type}">
    <i class="fas fa-heart"></i> Favorite
</button>

</td>
                                </tr>
                            `;
                        });

                    }

                    console.log('HTML RESULT:', html);

                    $('#movie-container').html(html);
                },

                error: function(xhr, status, error) {

                    console.error('AJAX ERROR');
                    console.error(xhr);
                    console.error(status);
                    console.error(error);

                    $('#movie-container').html(`
                        <tr>
                            <td colspan="5" class="text-danger text-center">
                                Error AJAX
                            </td>
                        </tr>
                    `);
                }
            });

        }, 500);

    });

});

$(document).on('click', '.btn-detail', function () {

    let imdbID = $(this).data('id');

    $('#movieModal').modal('show');

    $('#movieDetailContent').html(`
        <div class="text-center">
            Loading...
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
                                <th>Runtime</th>
                                <td>${movie.Runtime}</td>
                            </tr>

                            <tr>
                                <th>IMDb Rating</th>
                                <td>${movie.imdbRating}</td>
                            </tr>

                            <tr>
                                <th>Awards</th>
                                <td>${movie.Awards}</td>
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
        },

        error: function() {

            $('#movieDetailContent').html(`
                <div class="alert alert-danger">
                    Gagal mengambil detail movie
                </div>
            `);

        }
    });

});

$(document).on('click', '.btn-favorite', function() {

    $.ajax({

        url: "{{ route('favorites.store') }}",

        type: "POST",

        data: {
            _token: "{{ csrf_token() }}",
            imdb_id: $(this).data('id'),
            title: $(this).data('title'),
            year: $(this).data('year'),
            poster: $(this).data('poster'),
            type: $(this).data('type')
        },

        success: function() {

            alert('Movie berhasil ditambahkan ke Favorite');

        }

    });

});
</script>

<div class="modal fade" id="movieModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Detail Movie</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body" id="movieDetailContent">
                Loading...
            </div>

        </div>
    </div>
</div>


@endsection
