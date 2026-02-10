@extends('dashboard.index')
@section('title', 'Liste des Employés - Système Humain')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/employe.css') }}">
    
    <div class="employe-liste-parent">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1rem;">
            <h1 class="employe-liste-title" style="margin-bottom: 0;">Liste des Employés</h1>
            <a href="{{ route('employe.ajout') }}" class="btn-add-employe" title="Ajouter un nouvel employé">
                Ajouter un employé
            </a>
        </div>

        @if($employes->isEmpty())
            <div class="empty-state">
                <h3>Aucun employé trouvé</h3>
                <p>Il n'y a actuellement aucun employé dans le système.</p>
                <a href="{{ route('employe.ajout') }}" class="btn-add-employe">Ajouter un employé</a>
            </div>
        @else
            <div style="overflow-x: auto;">
                <table class="employe-liste-table" role="table" aria-label="Liste des employés">
                    <thead>
                        <tr>
                            <th scope="col">Nom</th>
                            <th scope="col">Prénoms</th>
                            <th scope="col">Date de Naissance</th>
                            <th scope="col">Email</th>
                            <th scope="col">Matricule</th>
                            <th scope="col">Département</th>
                            <th scope="col">Poste</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employes as $employe)
                            <tr>
                                <td data-label="Nom" tabindex="0">{{ $employe->nom }}</td>
                                <td data-label="Prénoms">{{ $employe->prenom }}</td>
                                <td data-label="Date de Naissance">{{ \Carbon\Carbon::parse($employe->date_naissance)->format('d/m/Y') }}</td>
                                <td data-label="Email">
                                    <a href="mailto:{{ $employe->email }}" title="Envoyer un email">{{ $employe->email }}</a>
                                </td>
                                <td data-label="Matricule"><strong>{{ $employe->matricule }}</strong></td>
                                <td data-label="Département">{{ $employe->departement->nom_departement ?? 'Non attribué' }}</td>
                                <td data-label="Poste">{{ $employe->poste->nom_poste ?? 'Non attribué' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <p style="text-align: center; color: #07c7f2; margin-top: 1.5rem; font-size: 0.9rem;">
                Total: <strong>{{ $employes->count() }}</strong> employé(s)
            </p>
        @endif
    </div>

    <style>
        a[href^="mailto:"] {
            color: #056cf2;
            text-decoration: none;
        }

        a[href^="mailto:"]:hover {
            text-decoration: underline;
        }
    </style>
@endsection