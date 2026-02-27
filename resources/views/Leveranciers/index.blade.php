<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Leveranciers</title>
    <!-- Bootstrap CSS via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5" style="max-width: 900px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Overzicht leveranciers</h2>
    </div>

    <table class="table table-striped table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Naam</th>
                <th>Contactpersoon</th>
                <th>Leveranciernummer</th>
                <th>Mobiel</th>
                <th>Leverancierdetails</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($leveranciers as $index => $leverancier)
                <tr>
                    <td>{{ $index + 1 + (($page - 1) * 4) }}</td>
                    <td>{{ $leverancier['Naam'] }}</td>
                    <td>{{ $leverancier['ContactPersoon'] ?? '-' }}</td>
                    <td>{{ $leverancier['LeverancierNummer'] ?? '-' }}</td>
                    <td>{{ $leverancier['Mobiel'] ?? '-' }}</td>
                    <td>
                        <a href="{{ url('/leveranciers/' . $leverancier['Id']) }}" class="btn btn-outline-primary btn-sm" title="Details">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
                                <path d="M12.146.854a.5.5 0 0 1 .708 0l2.292 2.292a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-4 1.5a.5.5 0 0 1-.65-.65l1.5-4a.5.5 0 0 1 .11-.168l10-10zm.708-.708A1.5 1.5 0 0 0 12.146.146l-10 10a1.5 1.5 0 0 0-.328.495l-1.5 4A1.5 1.5 0 0 0 2.5 16a1.5 1.5 0 0 0 .495-.328l4-1.5a1.5 1.5 0 0 0 .495-.328l10-10a1.5 1.5 0 0 0 0-2.121l-2.292-2.292a1.5 1.5 0 0 0-2.121 0z"/>
                            </svg>
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Paginering -->
    <nav>
        <ul class="pagination justify-content-center">
            @if ($page > 1)
                <li class="page-item">
                    <a class="page-link" href="?page={{ $page - 1 }}">← Vorige</a>
                </li>
            @endif

            <li class="page-item disabled">
                <span class="page-link">Pagina {{ $page }} van {{ $totalPages }}</span>
            </li>

            @if ($page < $totalPages)
                <li class="page-item">
                    <a class="page-link" href="?page={{ $page + 1 }}">Volgende →</a>
                </li>
            @endif
        </ul>
    </nav>

    <div class="d-flex justify-content-end mt-4">
        <a href="/dashboard" class="btn btn-outline-secondary">Home</a>
    </div>
</div>

<!-- Bootstrap JS via CDN (optioneel voor interactieve componenten) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
