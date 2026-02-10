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
                    <img src="{{ asset('images/viseur-de-lappareil-photo.png') }}" alt="Prise profile" id="camera-icon" onclick="openCamera()">
                    <canvas id="camera-canvas" style="display: none;"></canvas>
                    <input type="hidden" id="photo-path" name="photo" value="">
                    <p id="photo-status"></p>
                </div>
                <div class="employe-iden">
                    <button type="submit" id="employe-submit-btn">Ajouter Employé</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        let hasPhoto = false;

        async function openCamera() {
            const cameraIcon = document.getElementById('camera-icon');
            const video = document.createElement('video');
            const canvas = document.getElementById('camera-canvas');
            const context = canvas.getContext('2d');
            const photoStatus = document.getElementById('photo-status');

            try {
                const stream = await navigator.mediaDevices.getUserMedia({ video: true });
                video.srcObject = stream;
                video.play();
                video.onloadedmetadata = () => {
                    canvas.width = video.videoWidth;
                    canvas.height = video.videoHeight;
                };

                // Afficher le flux vidéo dans une fenêtre modale
                const modal = document.createElement('div');
                modal.style.position = 'fixed';
                modal.style.top = '0';
                modal.style.left = '0';
                modal.style.width = '100%';
                modal.style.height = '100%';
                modal.style.background = 'rgba(0, 0, 0, 0.8)';
                modal.style.display = 'flex';
                modal.style.justifyContent = 'center';
                modal.style.alignItems = 'center';
                modal.style.zIndex = '9999';
                modal.style.flexDirection = 'column';

                const videoContainer = document.createElement('div');
                videoContainer.style.position = 'relative';
                videoContainer.style.borderRadius = '12px';
                videoContainer.style.overflow = 'hidden';
                videoContainer.appendChild(video);
                modal.appendChild(videoContainer);

                const buttonContainer = document.createElement('div');
                buttonContainer.style.marginTop = '20px';
                buttonContainer.style.display = 'flex';
                buttonContainer.style.gap = '10px';

                const captureBtn = document.createElement('button');
                captureBtn.textContent = 'Capturer';
                captureBtn.type = 'button';
                captureBtn.style.padding = '10px 20px';
                captureBtn.style.backgroundColor = '#254036';
                captureBtn.style.color = 'white';
                captureBtn.style.border = 'none';
                captureBtn.style.borderRadius = '5px';
                captureBtn.style.cursor = 'pointer';
                captureBtn.onclick = () => capturePhoto(video, canvas, context, stream, modal);

                const cancelBtn = document.createElement('button');
                cancelBtn.textContent = 'Annuler';
                cancelBtn.type = 'button';
                cancelBtn.style.padding = '10px 20px';
                cancelBtn.style.backgroundColor = '#999';
                cancelBtn.style.color = 'white';
                cancelBtn.style.border = 'none';
                cancelBtn.style.borderRadius = '5px';
                cancelBtn.style.cursor = 'pointer';
                cancelBtn.onclick = () => {
                    stream.getTracks().forEach(track => track.stop());
                    document.body.removeChild(modal);
                };

                buttonContainer.appendChild(captureBtn);
                buttonContainer.appendChild(cancelBtn);
                modal.appendChild(buttonContainer);
                document.body.appendChild(modal);
            } catch (error) {
                console.error('Erreur d\'accès à la caméra :', error);
                photoStatus.textContent = 'Erreur : Impossible d\'accéder à la caméra';
                photoStatus.style.color = 'red';
            }
        }

        async function capturePhoto(video, canvas, context, stream, modal) {
            try {
                context.drawImage(video, 0, 0, canvas.width, canvas.height);
                stream.getTracks().forEach(track => track.stop());
                document.body.removeChild(modal);

                // Convertir le canvas en blob et envoyer au serveur
                canvas.toBlob(async (blob) => {
                    const formData = new FormData();
                    formData.append('photo', blob, 'employee_photo.jpg');

                    const photoStatus = document.getElementById('photo-status');
                    photoStatus.textContent = 'Téléchargement en cours...';
                    photoStatus.style.color = 'blue';

                    try {
                        const response = await fetch('{{ route("employe.savePhoto") }}', {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                            }
                        });

                        if (response.ok) {
                            const data = await response.json();
                            document.getElementById('photo-path').value = data.photo_path;
                            photoStatus.textContent = '✓ Photo capturée et sauvegardée avec succès';
                            photoStatus.style.color = 'green';
                            hasPhoto = true;
                        } else {
                            const error = await response.json();
                            photoStatus.textContent = 'Erreur : ' + (error.message || 'Impossible de sauvegarder la photo');
                            photoStatus.style.color = 'red';
                        }
                    } catch (error) {
                        console.error('Erreur lors du téléchargement :', error);
                        photoStatus.textContent = 'Erreur : ' + error.message;
                        photoStatus.style.color = 'red';
                    }
                }, 'image/jpeg', 0.95);
            } catch (error) {
                console.error('Erreur lors de la capture :', error);
                document.getElementById('photo-status').textContent = 'Erreur : ' + error.message;
                document.getElementById('photo-status').style.color = 'red';
            }
        }
    </script>
@endsection
