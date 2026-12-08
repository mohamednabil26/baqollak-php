import * as S from '../core/api.js';
import { I } from '../lib/icons.js';
import { esc, avatar } from '../lib/ui.js';

function followButton(u, vid) {
  if (!vid) return `<a class="btn btn-ink btn-sm" href="#/login">Follow</a>`;
  if (u.id === vid) return '';
  if (S.hasBlocked(vid, u.id)) return `<button class="btn btn-danger btn-sm" data-act="unblock" data-uid="${u.id}">Unblock</button>`;
  if (S.isFollowing(vid, u.id)) return `<button class="btn btn-ghost btn-sm following" data-act="unfollow" data-uid="${u.id}"><span class="t1">Following</span><span class="t2">Unfollow</span></button>`;
  return `<button class="btn btn-ink btn-sm" data-act="follow" data-uid="${u.id}">Follow</button>`;
}

export function userRow(u, meU, extra = '') {
  const vid = meU?.id;
  const followsYou = vid && u.id !== vid && S.isFollowing(u.id, vid) ? '<span class="chip">Follows you</span>' : '';
  return `<div class="user-row" data-open="#/u/${esc(u.handle)}">
    ${avatar(u)}
    <div class="ur-names"><a href="#/u/${esc(u.handle)}"><b dir="auto">${esc(u.name)}</b></a>${u.verified ? I.verified : ''}<small>@${esc(u.handle)}</small>${followsYou}${u.bio ? `<p dir="auto">${esc(u.bio)}</p>` : ''}</div>
    <div class="ur-btns">${extra}${followButton(u, vid)}</div>
  </div>`;
}
