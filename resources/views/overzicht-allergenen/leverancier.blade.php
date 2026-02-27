<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">{{ $title }}</h1>

        @if($leverancier)
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <table class="min-w-full table-auto">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Naam Leverancier</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contactpersoon</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mobiel</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stad</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Straat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Huisnummer</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $leverancier->Naam }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $leverancier->ContactPersoon }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $leverancier->Mobiel }}</td>
                            @if($leverancier->Stad)
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $leverancier->Stad }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $leverancier->Straat }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $leverancier->Huisnummer }}</td>
                            @else
                                <td colspan="3" class="px-6 py-4 text-center text-red-600 font-semibold">Er is zijn geen adresgegevens bekent</td>
                            @endif
                        </tr>
                    </tbody>
                </table>
            </div>
        @else
            <div class="bg-white shadow-md rounded-lg p-6">
                <p class="text-gray-500">Geen leverancier informatie gevonden voor dit product.</p>
            </div>
        @endif

        <div class="mt-8">
            <a href="{{ route('overzicht-allergenen.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Terug naar overzicht
            </a>
        </div>
    </div>
</body>
</html>