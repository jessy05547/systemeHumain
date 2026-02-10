@extends('dashboard.index')

@section('content')
<main class="scanner-container" role="main" aria-label="Système de pointage facial">
    <div class="scanner-wrapper">
        <header class="scanner-header">
            <h1>📸 Système de Pointage Facial</h1>
            <p class="scanner-subtitle">Scannez votre visage pour enregistrer votre présence</p>
        </header>
        
        <section class="scanner-content">
            <!-- Conteneur vidéo responsif -->
            <div class="video-container">
                <video 
                    id="webcam" 
                    class="scanner-video"
                    autoplay 
                    playsinline 
                    width="640" 
                    height="480"
                    aria-label="Flux vidéo de la caméra"
                    role="img">
                </video>
            </div>
            
            <!-- Canvas caché pour les captures -->
            <canvas id="canvas" width="640" height="480" hidden aria-hidden="true"></canvas>
            
            <!-- Boutons de contrôle -->
            <div class="scanner-controls">
                <button 
                    id="btn-pointer" 
                    class="btn-capture"
                    type="button"
                    aria-label="Cliquez pour scanner votre visage"
                    title="Appuyez pour capturer votre visage">
                    📷 Scanner mon visage
                </button>
            </div>
            
            <!-- Zone des résultats -->
            <div 
                id="resultat" 
                class="result-area"
                role="status"
                aria-live="polite"
                aria-label="Résultat du scan facial">
            </div>
        </section>
        
        <aside class="scanner-tips">
            <h2 class="tips-title">💡 Conseils</h2>
            <ul class="tips-list">
                <li>Assurez-vous que votre visage est bien visible</li>
                <li>Bon éclairage pour de meilleurs résultats</li>
                <li>Placez-vous face à la caméra</li>
                <li>Attendez le résultat avant de quitter</li>
            </ul>
        </aside>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const video = document.getElementById('webcam');
        const canvas = document.getElementById('canvas');
        const btnPointer = document.getElementById('btn-pointer');
        const resultatDiv = document.getElementById('resultat');

        let localStream;

        async function startCamera() {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({ 
                    video: { width: 640, height: 480 } 
                });
                video.srcObject = stream;
                localStream = stream;
                
                video.onloadedmetadata = () => {
                    video.play();
                    console.log("Caméra prête");
                    btnPointer.disabled = false;
                    btnPointer.setAttribute('aria-busy', 'false');
                };
            } catch (err) {
                console.error("Erreur caméra: ", err);
                resultatDiv.innerHTML = `
                    <div class="result-error" role="alert">
                        <span class="result-icon">❌</span>
                        <div class="result-text">
                            <strong>Accès caméra refusé</strong>
                            <p>Veuillez autoriser l'accès à votre caméra pour utiliser le système de pointage facial.</p>
                        </div>
                    </div>
                `;
                btnPointer.disabled = true;
                btnPointer.setAttribute('aria-disabled', 'true');
            }
        }

        startCamera();

        btnPointer.addEventListener('click', async () => {
            btnPointer.disabled = true;
            btnPointer.setAttribute('aria-busy', 'true');
            
            // Afficher un message "en cours"
            resultatDiv.innerHTML = `
                <div class="result-loading">
                    <div class="loading-spinner"></div>
                    <p>Analyse en cours...</p>
                </div>
            `;

            const context = canvas.getContext('2d');
            
            if (video.paused || video.ended) {
                resultatDiv.innerHTML = `
                    <div class="result-warning" role="alert">
                        <span class="result-icon">⚠️</span>
                        <div class="result-text">
                            <strong>Caméra non disponible</strong>
                            <p>La caméra n'est pas en cours de lecture. Veuillez actualiser la page.</p>
                        </div>
                    </div>
                `;
                btnPointer.disabled = false;
                btnPointer.setAttribute('aria-busy', 'false');
                return;
            }

            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            
            canvas.toBlob(async (blob) => {
                if (!blob) {
                    resultatDiv.innerHTML = `
                        <div class="result-error" role="alert">
                            <span class="result-icon">❌</span>
                            <div class="result-text">
                                <strong>Erreur de capture</strong>
                                <p>Impossible de capturer l'image. Veuillez réessayer.</p>
                            </div>
                        </div>
                    `;
                    btnPointer.disabled = false;
                    btnPointer.setAttribute('aria-busy', 'false');
                    return;
                }

                const formData = new FormData();
                formData.append('photo', blob, 'capture.jpg');

                try {
                    const response = await fetch('http://127.0.0.1:8001/check-presence', {
                        method: 'POST',
                        body: formData
                    });
                    const data = await response.json();
                    
                    if (data.status === 'success') {
                        resultatDiv.innerHTML = `
                            <div class="result-success" role="status">
                                <span class="result-icon">✅</span>
                                <div class="result-text">
                                    <strong>Pointage enregistré !</strong>
                                    <p>Bienvenue <em>${data.employee_id}</em></p>
                                </div>
                            </div>
                        `;
                    } else {
                        resultatDiv.innerHTML = `
                            <div class="result-error" role="alert">
                                <span class="result-icon">❌</span>
                                <div class="result-text">
                                    <strong>Reconnaissance échouée</strong>
                                    <p>${data.message || 'Visage non reconnu. Veuillez réessayer.'}</p>
                                </div>
                            </div>
                        `;
                    }
                } catch (error) {
                    console.error("Erreur serveur: ", error);
                    resultatDiv.innerHTML = `
                        <div class="result-warning" role="alert">
                            <span class="result-icon">⚠️</span>
                            <div class="result-text">
                                <strong>Erreur serveur IA</strong>
                                <p>Le serveur de reconnaissance faciale n'est pas disponible. Veuillez réessayer.</p>
                            </div>
                        </div>
                    `;
                }
                
                btnPointer.disabled = false;
                btnPointer.setAttribute('aria-busy', 'false');
            }, 'image/jpeg', 0.9);
        });

        // Cleanup: arrêter les flux vidéo quand on quitte la page
        window.addEventListener('beforeunload', () => {
            if (localStream) {
                localStream.getTracks().forEach(track => track.stop());
            }
        });
    });
</script>
@endsection