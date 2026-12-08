import * as S from '../core/api.js';
import { I } from '../lib/icons.js';
import { esc, num } from '../lib/ui.js';
import { pageHeader, tabs, feedList, plural } from '../components/common.js';
import { userRow } from '../components/user-row.js';

function searchResults(q, type, meU) {
  const results = S.search(q, meU?.id || null);
  const enc = encodeURIComponent(q);
  const tabBar = tabs([
    ['posts', `Posts (${num(results.posts.length)})`, `#/explore?q=${enc}`],
    ['people', `People (${num(results.users.length)})`, `#/explore?q=${enc}&t=people`],
  ], type);
  const body = type === 'people'
    ? (results.users.map(u => userRow(u, meU)).join('') || '<div class="empty">Nobody by that name</div>')
    : feedList(results.posts.map(post => ({ post })), meU, `No posts with “${esc(q)}”`);
  return tabBar + body;
}

function discover(meU) {
  const vid = meU?.id || null;
  const trends = S.trends(vid, 10);
  const people = S.allUsers().filter(u => u.id !== vid && !S.hasBlocked(u.id, vid)).sort((a, b) => b.joined - a.joined);
  const tiles = trends.length
    ? `<section class="explore-trends">${trends.map((t, i) => `<a class="trend-tile tt${i % 5}" href="#/explore?q=${encodeURIComponent('#' + t.tag)}"><small>${i + 1}</small><b dir="auto">#${esc(t.tag)}</b><span>${plural(t.count, 'post')}</span></a>`).join('')}</section>`
    : '';
  return `${tiles}<h3 class="section-title">People on <span lang="ar">بقولك ايه</span></h3>${people.map(u => userRow(u, meU)).join('') || '<div class="empty">No one else yet — invite your friends!</div>'}`;
}

export function exploreView(r, meU) {
  const q = r.q.get('q') || '';
  const type = r.q.get('t') === 'people' ? 'people' : 'posts';
  document.title = (q ? q + ' · ' : '') + 'Explore · بقولك ايه';
  return `${pageHeader('Explore')}
    <form class="search-box big" data-form="search" role="search"><span>${I.search}</span><input name="q" type="search" enterkeyhint="search" value="${esc(q)}" placeholder="Search #hashtags, @people or anything…" aria-label="Search"></form>
    ${q ? searchResults(q, type, meU) : discover(meU)}`;
}
