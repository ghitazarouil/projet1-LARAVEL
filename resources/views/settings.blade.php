@extends('layouts.mas')

@section('title', 'Paramètres')

@section('content')
    <h1>Paramètres du site</h1>
    <table border="1" style="width: 50%; border-collapse: collapse;">
        <tr>
            <th>Option</th>
            <th>État</th>
        </tr>
        <tr>
            <td>Notifications</td>
            <td>Activées</td>
        </tr>
        <tr>
            <td>Thème sombre</td>
            <td>Désactivé</td>
        </tr>
    </table>
@endsection