
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script>
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            document.querySelectorAll('.alert').forEach(function(el) {
                el.classList.add('fade');
                el.classList.remove('show');
                setTimeout(function() { el.style.display = 'none'; }, 350);
            });
        }, 3000);
    });
</script>
<div class="container mt-5" style="max-width: 600px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Leverancier details</h2>
        <a href="/dashboard" class="btn btn-outline-secondary">Home</a>
    </div>


    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title mb-4">Leverancier details</h5>
            <div class="mb-2"><strong>Naam:</strong> {{ $leverancier['Naam'] }}</div>
            <div class="mb-2"><strong>Contactpersoon:</strong> {{ $leverancier['ContactPersoon'] }}</div>
            <div class="mb-2"><strong>Leveranciernummer:</strong> {{ $leverancier['LeverancierNummer'] }}</div>
            <div class="mb-2"><strong>Mobiel:</strong> {{ $leverancier['Mobiel'] }}</div>
            <div class="mb-2"><strong>Straatnaam:</strong> {{ $leverancier['Straat'] }}</div>
            <div class="mb-2"><strong>Huisnummer:</strong> {{ $leverancier['Huisnummer'] }}</div>
            <div class="mb-2"><strong>Postcode:</strong> {{ $leverancier['Postcode'] }}</div>
            <div class="mb-2"><strong>Stad:</strong> {{ $leverancier['Stad'] }}</div>
        </div>
    </div>

    <div class="d-flex justify-content-between">
        <a href="{{ url('/leveranciers/' . $leverancier['Id'] . '/edit') }}" class="btn btn-primary">Wijzigen</a>
        <a href="{{ url('/leveranciers') }}" class="btn btn-outline-secondary">← Terug naar overzicht</a>
    </div>
</div>
