import { LOGO } from '../lib/icons.js';

function loginFields() {
  return `<label class="field"><span>Username or email</span><input name="login" required autocomplete="username" autocapitalize="none" spellcheck="false" placeholder="nour_draws"></label>`;
}

function signupFields() {
  return `
    <label class="field"><span>Name</span><input name="name" maxlength="40" required autocomplete="name" placeholder="e.g. Nour"></label>
    <label class="field"><span>Username</span><div class="prefix"><b>@</b><input name="handle" required autocomplete="username" autocapitalize="none" spellcheck="false" maxlength="15" placeholder="nour_draws"></div></label>
    <label class="field"><span>Email</span><input name="email" type="email" required autocomplete="email" inputmode="email" placeholder="you@example.com"></label>`;
}

export function authView(mode) {
  const signup = mode === 'signup';
  return `
  <div class="auth">
    <section class="auth-hero">
      <div class="hero-logo">${LOGO}</div>
      <h1 class="wordmark big" lang="ar">بقولك ايه</h1>
      <p class="hero-sub">ba’ollak eh — <i>“hey, listen…”</i></p>
      <p class="hero-line">Say what’s on your mind… <mark>in 280 characters</mark></p>
      <div class="stickers" aria-hidden="true">
        <span class="sticker s1">#first_post</span><span class="sticker s2">❤️ 123</span><span class="sticker s3">Repost 🔁</span><span class="sticker s4">@you</span>
      </div>
    </section>
    <section class="auth-card card">
      <div class="seg"><a href="#/login" class="${signup ? '' : 'on'}">Log in</a><a href="#/signup" class="${signup ? 'on' : ''}">Sign up</a></div>
      <form data-form="${mode}" class="stack" novalidate>
        ${signup ? signupFields() : loginFields()}
        <label class="field"><span>Password</span><input name="password" type="password" required minlength="6" autocomplete="${signup ? 'new-password' : 'current-password'}" placeholder="${signup ? 'At least 6 characters' : '••••••'}"></label>
        <p class="form-err" role="alert"></p>
        <button class="btn btn-primary btn-big" type="submit">${signup ? "Let's go" : 'Log in'}</button>
      </form>
      <div class="or"><span>or</span></div>
      <button class="btn btn-ghost" data-act="guest">Just look around</button>
      ${signup ? '' : '<p class="muted small center">Demo accounts use the password <code>123456</code> (e.g. <code>nour_draws</code>)</p>'}
    </section>
  </div>`;
}
