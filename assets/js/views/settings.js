import * as S from '../core/api.js';
import { currentTheme } from '../core/theme.js';
import { canInstall } from '../core/pwa.js';
import { I } from '../lib/icons.js';
import { esc, num, avatar } from '../lib/ui.js';
import { pageHeader } from '../components/common.js';
import { userRow } from '../components/user-row.js';

function profileCard(meU) {
  return `
    <section class="card settings-card">
      <h3>${I.user} Profile</h3>
      <form data-form="profile" class="stack">
        <div class="av-edit">${avatar(meU, 'xl', false)}
          <div class="stack">
            <label class="btn btn-ghost btn-sm">${I.image} Change photo<input type="file" accept="image/jpeg,image/png,image/gif,image/webp" hidden data-avatar></label>
            ${meU.avatar ? `<button type="button" class="btn btn-ghost btn-sm" data-act="removeAvatar">Remove photo</button>` : ''}
          </div>
        </div>
        <label class="field"><span>Name</span><input name="name" maxlength="40" value="${esc(meU.name)}" required dir="auto"></label>
        <label class="field"><span>Bio</span><textarea name="bio" maxlength="160" rows="3" dir="auto">${esc(meU.bio)}</textarea></label>
        <div class="grid2">
          <label class="field"><span>Location</span><input name="location" maxlength="40" value="${esc(meU.location)}" dir="auto"></label>
          <label class="field"><span>Website</span><input name="website" maxlength="100" value="${esc(meU.website)}" inputmode="url" autocapitalize="none" placeholder="example.com"></label>
        </div>
        <fieldset class="field"><legend>Your vibe color</legend><div class="swatches">
          ${S.COLORS.map(c => `<label class="sw" style="--c:${c}"><input type="radio" name="color" value="${c}" ${c === meU.color ? 'checked' : ''} aria-label="${c}"><span></span></label>`).join('')}
        </div></fieldset>
        <button class="btn btn-primary" type="submit">Save</button>
      </form>
    </section>`;
}

function appearanceCard() {
  const theme = currentTheme();
  const options = [['light', 'Light'], ['dark', 'Dark'], ['auto', 'System']];
  return `
    <section class="card settings-card"><h3>${I.sun} Appearance</h3>
      <div class="seg wide">${options.map(([key, label]) => `<button data-act="theme" data-v="${key}" class="${theme === key ? 'on' : ''}">${label}</button>`).join('')}</div>
    </section>`;
}

function listCard(icon, title, hint, users, meU, extra) {
  return `
    <section class="card settings-card"><h3>${icon} ${title} <small class="muted">(${num(users.length)})</small></h3>
      <p class="muted small">${hint}</p>
      ${users.map(u => userRow(u, meU, extra(u))).join('') || '<p class="muted">Nobody</p>'}
    </section>`;
}

function accountCard() {
  return `
    <section class="card settings-card"><h3>${I.lock} Password</h3>
      <form data-form="password" class="stack" novalidate>
        <label class="field"><span>Current password</span><input name="current" type="password" autocomplete="current-password" required></label>
        <label class="field"><span>New password</span><input name="password" type="password" autocomplete="new-password" minlength="6" required placeholder="At least 6 characters"></label>
        <p class="form-err" role="alert"></p>
        <button class="btn btn-ghost" type="submit">Change password</button>
      </form>
    </section>
    <section class="card settings-card"><h3>${I.download} App</h3>
      <p class="muted small"><span lang="ar">بقولك ايه</span> is a PWA — install it on your phone or computer like a real app.</p>
      <div class="row wrap">
        <button class="btn btn-lime" data-act="install" ${canInstall() ? '' : 'hidden'}>${I.download} Install app</button>
        <button class="btn btn-ghost" data-act="share" data-id="">${I.share} Invite friends</button>
        <button class="btn btn-ghost" data-act="logout">${I.logout} Log out</button>
      </div>
    </section>
    <section class="card settings-card danger-zone"><h3>${I.trash} Delete account</h3>
      <p class="muted small">This permanently deletes your profile, posts, likes and followers. It can’t be undone.</p>
      <button class="btn btn-danger" data-act="deleteAccount">Delete my account</button>
    </section>`;
}

export function settingsView(r, meU) {
  document.title = 'Settings · بقولك ايه';
  const muted = S.mutedList().map(S.getUser);
  const blocked = S.blockedList(meU.id).map(S.getUser);
  return `${pageHeader('Settings', esc(S.authEmail()))}
    ${profileCard(meU)}
    ${appearanceCard()}
    ${listCard(I.mute, 'Muted', 'Their posts won’t show in your timeline. They won’t know.', muted, meU,
      u => `<button class="btn btn-ghost btn-sm" data-act="unmute" data-uid="${u.id}">Unmute</button>`)}
    ${listCard(I.block, 'Blocked', 'They can’t see your posts or follow you.', blocked, meU, () => '')}
    ${accountCard()}`;
}
