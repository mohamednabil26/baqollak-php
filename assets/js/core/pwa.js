import { $$, toast } from '../lib/ui.js';
import { refresh } from './router.js';

let installEvent = null;

export const canInstall = () => installEvent !== null;

export function setupPwa() {
  addEventListener('beforeinstallprompt', e => {
    e.preventDefault();
    installEvent = e;
    $$('[data-act=install]').forEach(b => (b.hidden = false));
  });
  addEventListener('appinstalled', () => {
    installEvent = null;
    toast('App installed 🎉');
    refresh();
  });
  if ('serviceWorker' in navigator && location.protocol !== 'file:') {
    addEventListener('load', () => navigator.serviceWorker.register('sw.js').catch(() => { }));
  }
}

export async function promptInstall() {
  if (!installEvent) {
    toast('Use your browser menu → “Add to Home screen” 📲');
    return;
  }
  installEvent.prompt();
  await installEvent.userChoice;
  installEvent = null;
  $$('[data-act=install]').forEach(b => (b.hidden = true));
}
