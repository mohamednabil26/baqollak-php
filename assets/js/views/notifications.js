import * as S from '../core/api.js';
import { I } from '../lib/icons.js';
import { esc, timeAgo, avatar } from '../lib/ui.js';
import { pageHeader } from '../components/common.js';

const TYPES = {
  like: { icon: I.heartFill, text: 'liked your post' },
  repost: { icon: I.repost, text: 'reposted your post' },
  reply: { icon: I.reply, text: 'replied to you' },
  quote: { icon: I.quote, text: 'quoted your post' },
  follow: { icon: I.userPlus, text: 'followed you' },
  mention: { icon: I.at, text: 'mentioned you' },
};

function notificationRow(n) {
  const type = TYPES[n.type];
  const from = S.getUser(n.from);
  if (!type || !from) return '';
  const post = n.postId && S.getPost(n.postId);
  const href = n.type === 'follow' || !post ? `#/u/${from.handle}` : `#/post/${post.id}`;
  return `<div class="notif ${n.read ? '' : 'unread'}" data-open="${href}">
    <span class="n-ico n-${n.type}">${type.icon}</span>
    <div>${avatar(from, 'sm')}<p><a href="#/u/${esc(from.handle)}"><b dir="auto">${esc(from.name)}</b></a> ${type.text} <small class="muted">· ${timeAgo(n.at)}</small></p>
    ${post?.text ? `<p class="muted clamp" dir="auto">${esc(post.text)}</p>` : ''}</div></div>`;
}

export function notificationsView() {
  const list = S.notificationsOf();
  if (list.some(n => !n.read)) setTimeout(() => S.markAllRead(), 1500);
  document.title = 'Notifications · بقولك ايه';
  const rows = list.map(notificationRow).join('');
  return `${pageHeader('Notifications')}${rows || '<div class="empty">All quiet… post something and the people will come 🌱</div>'}`;
}
