import * as S from './core/api.js';
import { applyTheme, watchSystemTheme } from './core/theme.js';
import { setupPwa } from './core/pwa.js';
import { startRouter } from './core/router.js';
import { bindEvents } from './actions/events.js';
import { toast } from './lib/ui.js';

applyTheme();
watchSystemTheme();
S.onError(e => toast(e.message, 'err'));
setupPwa();
bindEvents();
startRouter();
