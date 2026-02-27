@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jamin</title>
</head>
<body>
    <div class="container d-flex justify-content-center">
        <div class="col-md-8">

        
            <h2>{{ $title }}</h2>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="post" action="{{ route('allergeen.update', $allergeen->Id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="Naam" class="form-label">Naam</label>
                    <input type="text" class="form-control" id="Naam" name="naam" 
                    value="{{ old('naam', $allergeen->Naam) }}" required>
                </div>

                <div class="mb-3">
                    <label for="Omschrijving" class="form-label">Omschrijving</label>
                    <input type="text" id="Omschrijving" class="form-control" name="omschrijving"
                    value="{{ old('omschrijving', $allergeen->Omschrijving) }}" required>
                </div>

                <button type="submit" class="btn btn-primary">Opslaan</button>
                <a href="{{ route('allergeen.index') }}" class="btn btn-secondary">Annuleren</a>
            </form>
        </div>
    </div>