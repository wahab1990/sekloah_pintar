import './bootstrap';

if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => {
    navigator.serviceWorker.register('/sw.js').catch(() => {});
  });
}

window.pwaInstaller = function () {
  return {
    deferredPrompt: null,
    canInstall: false,
    show: true,
    showManual: false,

    init() {
      window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        this.deferredPrompt = e;
        this.canInstall = true;
      });

      window.addEventListener('appinstalled', () => {
        this.show = false;
      });

      // fallback manual hint
      setTimeout(() => {
        if (!this.canInstall) this.showManual = true;
      }, 1200);

      // ingat dismiss
      if (localStorage.getItem('pwa_dismissed') === '1') this.show = false;
    },

    async install() {
      if (!this.deferredPrompt) return;
      this.deferredPrompt.prompt();
      await this.deferredPrompt.userChoice;
      this.deferredPrompt = null;
      this.canInstall = false;
    },

    dismiss() {
      localStorage.setItem('pwa_dismissed', '1');
      this.show = false;
    }
  };
};
