


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-5" style="max-width: 600px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Wijzig leveranciergegevens</h2>
        <a href="/dashboard" class="btn btn-outline-secondary">Home</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ url('/leveranciers/' . $leverancier['Id']) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Naam</label>
            <input type="text" class="form-control" name="naam" value="{{ old('naam', $leverancier['Naam']) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Contactpersoon</label>
            <input type="text" class="form-control" name="contactpersoon" value="{{ old('contactpersoon', $leverancier['ContactPersoon']) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Leveranciernummer</label>
            <input type="text" class="form-control" name="leveranciernummer" value="{{ old('leveranciernummer', $leverancier['LeverancierNummer']) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Mobiel</label>
            <input type="text" class="form-control" name="mobiel" value="{{ old('mobiel', $leverancier['Mobiel']) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Straatnaam</label>
            <input type="text" class="form-control" name="straat" value="{{ old('straat', $leverancier['Straat']) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Huisnummer</label>
            <input type="text" class="form-control" name="huisnummer" value="{{ old('huisnummer', $leverancier['Huisnummer']) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Postcode</label>
            <input type="text" class="form-control" name="postcode" value="{{ old('postcode', $leverancier['Postcode']) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Stad</label>
            <input type="text" class="form-control" name="stad" value="{{ old('stad', $leverancier['Stad']) }}">
        </div>

        <div class="d-flex justify-content-between mt-4">
            <button type="submit" class="btn btn-success">Opslaan</button>
            <a href="{{ url('/leveranciers/' . $leverancier['Id']) }}" class="btn btn-outline-secondary">Terug</a>
        </div>
    </form>
</div>
