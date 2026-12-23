const bouton = document.getElementById('bouton-theme'); // bouton présent dans la navbar des 4 pages
function appliquer(theme) {
  document.documentElement.setAttribute('data-bs-theme', theme); // Bootstrap lit cet attribut sur <html>
  bouton.querySelector('.icone-lune').classList.toggle('d-none', theme === 'dark'); // lune affichée en clair
  bouton.querySelector('.icone-soleil').classList.toggle('d-none', theme === 'light'); // soleil affiché en sombre
  bouton.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false'); // nom fixe, seul l'état change
}
let memorise = null;
try { memorise = localStorage.getItem('theme'); } catch (e) {} // stockage refusé (cookies bloqués par l'utilisateur, ancien Safari privé)
const systeme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
appliquer(memorise === 'light' || memorise === 'dark' ? memorise : systeme); // choix mémorisé, sinon système
bouton.addEventListener('click', function () {
  const theme = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
  appliquer(theme);
  try { localStorage.setItem('theme', theme); } catch (e) {} // retenu pour les autres pages
});
