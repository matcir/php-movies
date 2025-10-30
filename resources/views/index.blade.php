<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movies</title>
    @vite(['resources/js/app.js', 'resources/css/app.css'])

</head>

<body>
    <header class="bg-primary">
        <div class="container">
            <h2 class="p-4 text-light">Lista dei film Laravel</h2>
        </div>
    </header>
    <main>
        <div class="container">
            <div class="row row-cols-3 g-1">
                @foreach ($movies as $movie)
                <div class="col">
                    <div class="card p-3">
                        <div class="card-body">
                            <h4>{{$movie["title"]}}</h4>
                            <p>({{$movie["original_title"]}})</p>
                            <p class="smaller">{{$movie["nationality"]}}</p>
                            <p class="py-3">{{$movie["date"]}}</p>
                        </div>
                        <div class="card-footer bg-info">

                            @for ($i = 0; $i < 10; $i++)
                                @if ($i < floor($movie->vote))
                                <i class="bi bi-star-fill"></i>
                                @elseif ($i < ceil($movie->vote))
                                    <i class="bi bistar-half"></i>
                                    @else
                                    <i class="bi bi-star"></i>
                                    @endif
                                    @endfor
                                    ({{$movie->vote}})

                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </main>
</body>

</html>