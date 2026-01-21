@extends('dashboard.index')
@section('title', 'Liste des Employés - Système Humain')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/employe.css') }}">
    
    <div class="employe-liste-parent">
        <h2 class="employe-liste-title">Liste des Employés</h2>
        
        @if($employes->isEmpty())
            <div class="empty-state">
                <h3>Aucun employé trouvé</h3>
                <p>Il n'y a actuellement aucun employé dans le système.</p>
                <a href="{{ route('employe.ajout') }}" class="btn-add-employe">Ajouter un employé</a>
            </div>
        @else
            <table class="employe-liste-table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénoms</th>
                        <th>Date de Naissance</th>
                        <th>Email</th>
                        <th>Adresse</th>
                        <th>Téléphone</th>
                        <th>Date d'Embauche</th>
                        <th>Genre</th>
                        <th>Matricule</th>
                        <th>Département</th>
                        <th>Poste</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employes as $employe)
                        <tr>
                            <td data-label="Nom">{{ $employe->nom }}</td>
                            <td data-label="Prénoms">{{ $employe->prenom }}</td>
                            <td data-label="Date de Naissance">{{ $employe->date_naissance }}</td>
                            <td data-label="Email">{{ $employe->email }}</td>
                            <td data-label="Adresse">{{ $employe->adresse }}</td>
                            <td data-label="Téléphone">{{ $employe->telephone }}</td>
                            <td data-label="Date d'Embauche">{{ $employe->date_embauche }}</td>
                            <td data-label="Genre">{{ $employe->sexe }}</td>
                            <td data-label="Matricule">{{ $employe->matricule }}</td>
                            <td data-label="Département">{{ $employe->departement->nom_departement ?? 'N/A' }}</td>
                            <td data-label="Poste">{{ $employe->poste->nom_poste ?? 'N/A' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection