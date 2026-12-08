import * as S from '../core/api.js';
import { LOGO } from '../lib/icons.js';
import { esc, avatar } from '../lib/ui.js';
import { tabs, feedList } from '../components/common.js';
import { composerHTML } from '../components/composer.js';

function ticker(trends) {
  if (!trends.length) return '';
  const links = [...trends, ...trends].map(t => `<a href="#/explore?q=${encodeURIComponent('#' + t.tag)}" dir="auto">#${esc(t.tag)}</a>`);
  return `<div class="ticker" aria-label="Trending"><div class="ticker-track">${links.join('<span>✦</span>')}</div></div>`;
}

export function homeView(r, meU) {
  const vid = meU?.id || null;
  const mode = meU && r.q.get('tab') === 'following' ? 'following' : 'all';
  document.title = 'Home · بقولك ايه';
  const empty = mode === 'following'
    ? 'Not following anyone yet? Head to <a href="#/explore">Explore</a> and find your people 👀'
    : 'It’s quiet here… be the first to say something ✨';
  return `
    <header class="page-head home-head">
      <a href="#/home" class="mobile-brand" aria-label="Home">${LOGO}</a>
      <h2 class="wordmark" lang="ar">بقولك ايه</h2>
      ${meU ? `<button class="mobile-me" data-act="meMenu" aria-label="Your account">${avatar(meU, 'sm', false)}</button>` : ''}
    </header>
    ${ticker(S.trends(vid, 8))}
    ${meU ? tabs([['all', 'For you', '#/home'], ['following', 'Following', '#/home?tab=following']], mode) : ''}
    ${meU ? `<div class="inline-composer">${composerHTML({})}</div>` : ''}
    <div class="feed">${feedList(S.timeline(vid, mode), meU, empty)}</div>`;
}
