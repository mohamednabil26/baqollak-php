import * as S from '../core/api.js';
import { route, go, refresh } from '../core/router.js';
import { I, LOGO } from '../lib/icons.js';
import { num, toast, openModal, closeModal, avatar } from '../lib/ui.js';
import { postCard, quoteEmbed } from './post-card.js';

const PLACEHOLDERS = ['So, listen…', "What's on your mind?", 'Spill it…', 'Guess what…', 'Say it like you mean it…', 'Hot take?'];
const pick = list => list[Math.floor(Math.random() * list.length)];
const RING = 62.83;

export function composerHTML({ replyTo = null, quoteOf = null, compact = false }) {
  const meU = S.me();
  const placeholder = replyTo ? 'Post your reply…' : quoteOf ? 'Add your take…' : pick(PLACEHOLDERS);
  return `<form class="composer ${compact ? 'compact' : ''}" data-form="compose" data-reply="${replyTo || ''}" data-quote="${quoteOf || ''}" data-aud="public">
    <div class="composer-row">${avatar(meU, 'md', false)}
      <div class="composer-main">
        <textarea name="text" rows="${compact ? 1 : 2}" placeholder="${placeholder}" aria-label="Write your post" dir="auto"></textarea>
        <div class="composer-media"></div>
        <div class="composer-poll" hidden>
          ${[0, 1, 2, 3].map(i => `<input name="opt${i}" maxlength="25" placeholder="Choice ${i + 1}${i > 1 ? ' (optional)' : ''}" dir="auto" aria-label="Poll choice ${i + 1}">`).join('')}
          <small class="muted">Polls stay open for 24 hours</small>
        </div>
        ${quoteOf ? quoteEmbed(quoteOf, meU.id) : ''}
        <div class="composer-bar">
          <div class="tools">
            <label class="tool" title="Image" aria-label="Add image">${I.image}<input type="file" accept="image/jpeg,image/png,image/gif,image/webp" hidden data-img></label>
            ${replyTo ? '' : `<button type="button" class="tool" data-act="togglePoll" title="Poll" aria-label="Add poll">${I.poll}</button>`}
            ${replyTo ? '' : `<button type="button" class="aud" data-act="audience" aria-label="Who can see this">${I.globe}<span>Everyone</span></button>`}
          </div>
          <div class="send">
            <svg class="ring" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10" class="ring-bg"/><circle cx="12" cy="12" r="10" class="ring-fg" stroke-dasharray="${RING}" stroke-dashoffset="${RING}"/></svg>
            <span class="left" aria-live="polite"></span>
            <button class="btn btn-primary" type="submit" disabled>${replyTo ? 'Reply' : 'Post'}</button>
          </div>
        </div>
      </div>
    </div></form>`;
}

export function askLogin() {
  openModal(`<div class="confirm center">${LOGO}<h3>Join the conversation 👋</h3><p>You need an account to post and interact. Takes a few seconds.</p>
    <div class="stack"><a class="btn btn-primary" href="#/signup">Create account</a><a class="btn btn-ghost" href="#/login">I have an account</a></div></div>`, 'modal-sm');
}

export const requireLogin = () => {
  if (S.me()) return true;
  askLogin();
  return false;
};

export function openComposer({ replyTo = null, quoteOf = null }) {
  if (!requireLogin()) return;
  const meU = S.me();
  const parent = replyTo ? postCard({ post: S.getPost(replyTo) }, meU, { noActions: true, thread: true, noQuote: true }) : '';
  const title = replyTo ? 'Reply' : quoteOf ? 'Quote' : 'New post';
  openModal(`<div class="modal-head"><button class="icon-btn" data-act="closeModal" aria-label="Close">${I.close}</button><b>${title}</b></div>
    ${parent}${composerHTML({ replyTo, quoteOf })}`, 'modal-compose');
}

export function updateComposer(form) {
  const textarea = form.querySelector('textarea');
  const length = [...textarea.value].length;
  const left = S.MAX_LEN - length;
  form.querySelector('.ring-fg').setAttribute('stroke-dashoffset', String(RING * (1 - Math.min(length / S.MAX_LEN, 1))));
  form.querySelector('.ring').classList.toggle('warn', left <= 20);
  form.querySelector('.ring').classList.toggle('over', left < 0);
  form.querySelector('.left').textContent = left <= 20 ? num(left) : '';
  const pollOn = !form.querySelector('.composer-poll').hidden;
  const pollReady = !pollOn || [...form.querySelectorAll('.composer-poll input')].filter(i => i.value.trim()).length >= 2;
  const hasContent = textarea.value.trim() || form._img || form.dataset.quote || pollOn;
  form.querySelector('[type=submit]').disabled = !hasContent || left < 0 || !pollReady;
  textarea.style.height = 'auto';
  textarea.style.height = Math.min(textarea.scrollHeight, 320) + 'px';
}

export async function submitCompose(form) {
  const button = form.querySelector('[type=submit]');
  if (button.disabled) return;
  const pollOn = !form.querySelector('.composer-poll').hidden;
  const poll = pollOn ? [...form.querySelectorAll('.composer-poll input')].map(i => i.value.trim()).filter(Boolean) : null;
  const isReply = !!form.dataset.reply;
  button.disabled = true;
  try {
    await S.createPost({
      text: form.text.value,
      image: form._img || null,
      audience: form.dataset.aud,
      replyTo: form.dataset.reply || null,
      quoteOf: form.dataset.quote || null,
      poll: poll && poll.length >= 2 ? poll : null,
    });
    form.reset();
    form._img = null;
    document.activeElement?.blur();
    closeModal();
    toast(isReply ? 'Reply sent 💬' : 'Posted! 🎉', 'ok');
    if (route().q.get('compose')) go('#/home'); else refresh();
  } catch (e) {
    button.disabled = false;
    toast(e.message, 'err');
  }
}

export function clearComposerImage(form) {
  form._img = null;
  form.querySelector('.composer-media').innerHTML = '';
  updateComposer(form);
}

export function showComposerImage(form, dataUrl) {
  form._img = dataUrl;
  form.querySelector('.composer-poll').hidden = true;
  form.querySelector('[data-act=togglePoll]')?.classList.remove('on');
  form.querySelector('.composer-media').innerHTML = `<div class="media-prev"><img src="${dataUrl}" alt="Preview"><button type="button" class="icon-btn" data-act="removeImg" aria-label="Remove image">${I.close}</button></div>`;
  updateComposer(form);
}
