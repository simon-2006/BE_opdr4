@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Manager Homepage</h1>
    <ul class="list-group mt-4">
        <li class="list-group-item">
            <a href="{{ route('leveranciers.index') }}">Wijzigen Leveranciers</a>
        </li>
        <!-- Voeg hier andere manager links toe indien nodig -->
    </ul>
</div>
@endsection
