@extends('dashboard.index')
@section('title', 'Ajouter Employé - Système Humain')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/employe.css') }}">
    
    @if($errors->any())
        <div class="error-message">
            @foreach($errors->all() as $error)
                <p>❌ {{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if(session('success'))
        <div class="success-message">
            <p>✓ {{ session('success') }}</p>
        </div>
    @endif

    <div class="employe-parent">
        <div class="employe-card-parent">
            <h2 class="employe-title">Ajouter un Employé</h2>
            <form action="" method="post" id="employe-form" enctype="multipart/form-data">
                @csrf
                <div class="employe-iden">
                    <label for="nom_employe">Nom <span style="color: #254036;">*</span></label>
                    <input type="text" name="nom_employe" id="employe-input" required placeholder="Nom de l'employé" value="{{ old('nom_employe') }}">
                </div>
                <div class="employe-iden">
                    <label for="prenom_employe">Prénoms <span style="color: #254036;">*</span></label>
                    <input type="text" name="prenom_employe" id="employe-input" required placeholder="Prénoms de l'employé" value="{{ old('prenom_employe') }}">
                </div>
                <div class="employe-iden">
                    <label for="date_naissance">Date de naissance <span style="color: #254036;">*</span></label>
                    <input type="date" name="date_naissance" id="employe-input" required value="{{ old('date_naissance') }}">
                </div>
                <div class="employe-iden">
                    <label for="email">Email <span style="color: #254036;">*</span></label>
                    <input type="email" name="email" id="employe-input" required placeholder="Email de l'employé" value="{{ old('email') }}">  
                </div>
                <div class="employe-iden">
                    <label for="adresse">Adresse <span style="color: #254036;">*</span></label>
                    <input type="text" name="adresse" id="employe-input" required placeholder="Adresse de l'employé" value="{{ old('adresse') }}">
                </div>
                <div class="employe-iden">
                    <label for="telephone">Téléphone <span style="color: #254036;">*</span></label>
                    <input type="tel" name="telephone" id="employe-input" required placeholder="Téléphone de l'employé" value="{{ old('telephone') }}">
                </div>
                <div class="employe-iden">
                    <label for="date_embauche">Date d'embauche <span style="color: #254036;">*</span></label>
                    <input type="date" name="date_embauche" id="employe-input" required value="{{ old('date_embauche') }}">
                </div>
                <div class="employe-iden">
                    <label>Genre <span style="color: #254036;">*</span></label>
                    <label for="sexe-h">
                        <input type="radio" id="sexe-h" name="sexe" value="Homme" required {{ old('sexe') == 'Homme' ? 'checked' : '' }}> Homme
                    </label>
                    <label for="sexe-f">
                        <input type="radio" id="sexe-f" name="sexe" value="Femme" required {{ old('sexe') == 'Femme' ? 'checked' : '' }}> Femme
                    </label>
                </div>
                <div class="employe-iden">
                    <label for="matricule">Matricule <span style="color: #254036;">*</span></label>
                    <input type="number" name="matricule" id="employe-input" required placeholder="Matricule de l'employé" value="{{ old('matricule') }}">
                </div>
                <div class="employe-iden">
                    <label for="photo">Insertion d'image</label>
                    <input type="file" name="photo" id="employe-input" accept="image/*">
                </div>
                <div class="employe-iden">
                    <label for="id_departement">Département <span style="color: #254036;">*</span></label>
                    <select name="id_departement" id="id_departement" required>
                        <option value="">-- Sélectionner un département --</option>
                        @foreach($departements as $departement)
                            <option value="{{ $departement->id }}" {{ old('id_departement') == $departement->id ? 'selected' : '' }}>{{ $departement->nom_departement }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="employe-iden">
                    <label for="id_poste">Poste <span style="color: #254036;">*</span></label>
                    <select name="id_poste" id="id_poste" required>
                        <option value="">-- Sélectionner un poste --</option>
                        @foreach($postes as $poste)
                            <option value="{{ $poste->id }}" {{ old('id_poste') == $poste->id ? 'selected' : '' }}>{{ $poste->libelle_post }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="employe-iden">
                    <label for="id_role">Rôle <span style="color: #254036;">*</span></label>
                    <select name="id_role" id="id_role" required>
                        <option value="">-- Sélectionner un rôle --</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ old('id_role') == $role->id ? 'selected' : '' }}>{{ $role->nom_role }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="employe-iden">
                    <button type="submit" id="employe-submit-btn">Ajouter Employé</button>
                </div>
            </form>
        </div>
    </div>
@endsection
