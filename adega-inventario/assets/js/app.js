let installPrompt = null;
const installButton = document.getElementById('installApp');

window.addEventListener('beforeinstallprompt', event => {
  event.preventDefault();
  installPrompt = event;
  if (installButton) {
    installButton.classList.remove('d-none');
    installButton.addEventListener('click', async () => {
      if (!installPrompt) return;
      installPrompt.prompt();
      await installPrompt.userChoice;
      installPrompt = null;
      installButton.classList.add('d-none');
    }, {once:true});
  }
});

window.addEventListener('appinstalled', () => {
  if (installButton) installButton.classList.add('d-none');
});

if ('serviceWorker' in navigator && (location.protocol === 'https:' || location.hostname === 'localhost')) {
  window.addEventListener('load', () => {
    navigator.serviceWorker.register('./service-worker.js').catch(error => {
      console.error('Não foi possível ativar o modo instalável:', error);
    });
  });
}
