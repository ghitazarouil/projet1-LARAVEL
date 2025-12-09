<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccueilController extends Controller
{
    /* Exercice 1
    public function index()
    {
        $titre = "Page d'accueil Laravel"; 
        return view('home', ['titre' => $titre]);
    }
    */
    public function index()
    {
        $users = ['Ghita', 'Imane', 'Sanaa'];

        $titre = "Page d'accueil Laravel";
        $messages = [
            ['type' => 'success', 'text' => 'Bienvenue !'],
            ['type' => 'danger', 'text' => 'Problème détecté !'],
        ];

        return view('home', [
            'titre' => $titre,
            'users' => $users,
            'messages' => $messages
        ]);
    }
}