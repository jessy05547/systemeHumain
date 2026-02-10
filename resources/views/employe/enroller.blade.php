@extends('dashboard')

@section('title', 'Employé Page Content')
@section('content')
    <form action="{{ route('employe.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    <div class="form-group">
        <label for="nom_employe">Nom *</label>
        <input type="text" name="nom_employe" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="prenom_employe">Prénom *</label>
        <input type="text" name="prenom_employe" class="form-control" required>
    </div>

    <!-- Autres champs... -->

    <div class="form-group">
        <label for="photo">Photo de référence * (pour reconnaissance faciale)</label>
        <input type="file" name="photo" id="photo" class="form-control" accept="image/jpeg,image/png,image/jpg" required>
        <small class="form-text text-muted">
            Format accepté: JPG, PNG (max 2MB) - Cette photo sera utilisée pour la reconnaissance faciale
        </small>
        @error('photo')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <!-- Prévisualisation de la photo -->
    <div class="form-group">
        <img id="photo-preview" src="#" alt="Prévisualisation" style="display:none; max-width: 200px; border-radius: 10px;">
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer l'employé</button>
</form>

<script>
    // Prévisualisation de l'image
    document.getElementById('photo').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('photo-preview');
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection