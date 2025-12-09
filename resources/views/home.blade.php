@extends('layouts.mas')

@section('title', $titre)

@section('content')
    {{-- <h1>{{ $titre }}</h1>

    <p>Bienvenue sur ma première page Laravel!</p>

    <h3>Liste des utilisateurs :</h3>
    <ul>
        @foreach($users as $user)
        <li>{{ $user }}</li>
        @endforeach
    </ul>
    <hr>

    <h3>Exercice 4 : Mes Alertes</h3>

    <x-alert type="success">Opération réussie !</x-alert>
    <x-alert type="warning">Attention !</x-alert>
    <x-alert type="danger">Erreur !</x-alert>
    <h3>Exercice 5 : Composants dynamiques</h3>
    @foreach($messages as $message)
    <x-alert :type="$message['type']">
        {{ $message['text'] }}
    </x-alert>
    @endforeach--}}
@endsection