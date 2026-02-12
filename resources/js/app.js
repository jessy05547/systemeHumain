import './bootstrap';

// Animation logout door
window.addEventListener('DOMContentLoaded', () => {
    const logoutBtn = document.querySelector('.logout-btn');
    if (!logoutBtn) return;

    // Remplacer le bouton par l'image SVG
    const form = logoutBtn.closest('form');
    const doorSvg = document.createElement('img');
    doorSvg.src = '/images/logout/door_logout.svg';
    doorSvg.alt = 'Déconnexion';
    doorSvg.className = 'logout-door-img';
    doorSvg.style.cursor = 'pointer';
    doorSvg.style.width = '48px';
    doorSvg.style.height = '48px';
    logoutBtn.style.display = 'none';
    form.appendChild(doorSvg);

    // Animation JS
    let doorOpen = false;
    let personVisible = false;

    doorSvg.addEventListener('mouseenter', () => {
        // Ouvre la porte et affiche la personne
        doorOpen = true;
        personVisible = true;
        doorSvg.src = '/images/logout/door_logout.svg#open'; // Utiliser un fragment ou remplacer par une version animée
    });
    doorSvg.addEventListener('mouseleave', () => {
        // Ferme la porte et cache la personne
        doorOpen = false;
        personVisible = false;
        doorSvg.src = '/images/logout/door_logout.svg';
    });
    doorSvg.addEventListener('click', (e) => {
        e.preventDefault();
        // Animation : la personne entre, la porte se ferme
        doorSvg.src = '/images/logout/door_logout.svg#close'; // Utiliser une version animée
        setTimeout(() => {
            form.submit();
        }, 1200); // Durée de l'animation
    });
});
