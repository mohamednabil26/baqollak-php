import * as S from '../core/api.js';
import { I } from '../lib/icons.js';
import { esc } from '../lib/ui.js';
import { pageHeader, tabs, feedList } from '../components/common.js';
import { postCard } from '../components/post-card.js';
import { userRow } from '../components/user-row.js';
import { composerHTML } from '../components/composer.js';

function hiddenReason(p, vid) {
  const author = S.getUser(p.author);
  if (S.hasBlocked(vid, p.author)) return 'You blocked the author of this post.';
  if (S.hasBlocked(p.author, vid)) return 'The author of this post blocked you.';
  return `This post is for followers only. Follow @${esc(author?.handle || '')} to see it.`;
}

function thread(p, meU, vid) {
  const chain = [];
  let current = p.replyTo && S.getPost(p.replyTo);
  while (current && chain.length < 10) {
    chain.unshift(current);
    current = current.replyTo && S.getPost(current.replyTo);
  }
  const html = chain.map(x => S.canView(x, vid) ? postCard({ post: x }, meU, { thread: true }) : `<div class="quote-embed gone">${I.lock} Post unavailable</div>`).join('');
  return { html, length: chain.length };
}

function tabContent(p, tab, meU, vid) {
  if (tab === 'quotes') return feedList(S.quotesOf(p.id, vid).map(post => ({ post })), meU, 'No quotes yet');
  if (tab === 'likes') return S.likersOf(p.id).map(id => userRow(S.getUser(id), meU)).join('') || '<div class="empty">No likes yet</div>';
  if (tab === 'reposts') return S.repostersOf(p.id).map(id => userRow(S.getUser(id), meU)).join('') || '<div class="empty">No reposts yet</div>';
  const composer = meU ? `<div class="inline-composer reply-composer">${composerHTML({ replyTo: p.id, compact: true })}</div>` : '';
  return composer + feedList(S.repliesTo(p.id, vid).map(post => ({ post })), meU, 'No replies yet — be the first 💬');
}

export function postView(r, meU) {
  const vid = meU?.id || null;
  const p = S.getPost(r.parts[1]);
  document.title = 'Post · بقولك ايه';
  if (!p) {
    const hint = meU ? '' : '<br><small>If it’s followers-only, <a href="#/login">log in</a> to see it.</small>';
    return `${pageHeader('Post', '', true)}<div class="empty">This post was deleted or doesn’t exist 🫥${hint}</div>`;
  }
  if (!S.canView(p, vid)) return `${pageHeader('Post', '', true)}<div class="empty">${I.lock}<br>${hiddenReason(p, vid)}</div>`;

  const author = S.getUser(p.author);
  document.title = `${author.name}: “${[...p.text].slice(0, 40).join('')}” · بقولك ايه`;
  const parents = thread(p, meU, vid);
  const missingRoot = p.replyTo && !S.getPost(p.replyTo) ? `<div class="quote-embed gone">The original post was deleted 🫥</div>` : '';
  const tab = ['quotes', 'likes', 'reposts'].includes(r.parts[2]) ? r.parts[2] : 'replies';

  return `${pageHeader('Post', '', true)}${missingRoot}${parents.html}
    ${postCard({ post: p }, meU, { big: true, hideReplyLine: parents.length > 0 })}
    ${tabs([['replies', 'Replies', `#/post/${p.id}`], ['quotes', 'Quotes', `#/post/${p.id}/quotes`], ['reposts', 'Reposts', `#/post/${p.id}/reposts`], ['likes', 'Likes', `#/post/${p.id}/likes`]], tab)}
    ${tabContent(p, tab, meU, vid)}`;
}
