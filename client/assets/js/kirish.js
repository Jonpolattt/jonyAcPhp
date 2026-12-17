// Kirish va ro‘yxatdan o‘tish bir xil formadan foydalanadi.
const registering = document.body.dataset.page === "royxat";
const authTitle = registering ? "Ro‘yxatdan o‘tish" : "Kirish";
const submitLabel = registering ? "Hisob yaratish" : "Kirish";
const accountPages = [
  urls.dashboard,
  urls.courses,
  "kurs.php",
  "dars.php",
  urls.sources,
  urls.playground(),
  urls.profile,
  urls.settings,
];
// Hisobga kirgach, foydalanuvchi tanlagan ichki sahifani ochamiz.
const requestedUrl = query.get("next") || "";
const pageName = requestedUrl.split("?")[0];
const authTarget = accountPages.includes(pageName) ? requestedUrl : urls.dashboard;

function renderAuth() {
  const switchHref = registering
    ? urls.login(authTarget)
    : urls.register(authTarget);
  document.title = `${authTitle} — Jony ac.`;
  $("#page").innerHTML = `
    <header class="glass-nav">${publicBrand()} ${themeButton()}</header>
    <div class="public-auth-wrap">
      <a class="auth-back" href="${urls.home}">${icon("arrow-left", 16)} Bosh sahifaga qaytish</a>
      <section class="auth-glass public-enter" aria-labelledby="account-heading">
        <h1 tabindex="-1" id="account-heading">${authTitle}</h1>
        <p class="public-muted">${registering ? "Darslarni boshlash uchun hisob yarating." : "Hisobingizga kirib, darslarni davom ettiring."}</p>
        ${!registering && query.get("created") ? '<p role="status">Hisob yaratildi. Endi tizimga kiring.</p>' : ""}
        <form class="public-auth-form" novalidate>
          ${registering ? '<label>Ismingiz<input name="name" autocomplete="name" maxlength="40" required></label>' : ""}
          <label>Elektron pochta<input name="email" type="email" autocomplete="username" placeholder="siz@example.com" required></label>
          <div class="public-password-field">
            <label for="demo-password">Parol</label>
            <div class="public-password">
              <input id="demo-password" name="password" type="password" autocomplete="${registering ? "new-password" : "current-password"}" ${registering ? 'placeholder="Kamida 8 ta belgi"' : ""} required>
              <button type="button" aria-label="Parolni ko‘rsatish" aria-pressed="false">${icon("eye", 18)}</button>
            </div>
          </div>
          <p role="alert" class="demo-error" hidden></p>
          <button class="public-cta" type="submit">${submitLabel} ${icon("arrow", 17)}</button>
        </form>
        <p class="public-auth-switch public-muted">${registering ? "Hisobingiz bormi?" : "Hisobingiz yo‘qmi?"}
          <a href="${esc(switchHref)}">${registering ? "Kirish" : "Ro‘yxatdan o‘tish"}</a>
        </p>
      </section>
    </div>`;
  setupPublicTheme();
  $("#account-heading").focus({ preventScroll: true });
}

function setAuthError(text) {
  const alert = $(".demo-error");
  alert.textContent = text;
  alert.hidden = !text;
}

function togglePassword() {
  const password = $("#demo-password");
  const toggle = $(".public-password button");
  const visible = password.type === "password";
  password.type = visible ? "text" : "password";
  toggle.setAttribute("aria-pressed", visible);
  toggle.setAttribute("aria-label", visible ? "Parolni yashirish" : "Parolni ko‘rsatish");
  toggle.innerHTML = icon(visible ? "eye-off" : "eye", 18);
}

async function submitAuth(event) {
  event.preventDefault();
  const form = event.currentTarget;
  const submit = $('button[type="submit"]', form);
  if (submit.disabled) return;
  const email = form.elements.email.value;
  const password = form.elements.password.value;
  const name = registering ? form.elements.name.value.trim() : "";
  if (registering && !name) {
    return setAuthError(authErrorText.NAME_REQUIRED);
  }
  if (!isEmail(email)) return setAuthError(authErrorText.EMAIL_INVALID);
  if (!password) return setAuthError("Parolni kiriting.");
  setAuthError("");
  submit.disabled = true;
  submit.setAttribute("aria-busy", "true");
  submit.textContent = "Kuting…";
  try {
    if (registering) {
      await api('register', { name, email, password });
      location.replace(urls.login(authTarget) + '&created=1');
    } else {
      const account = await api('login', { email, password });
      writeJson('jony:auth', Date.now());
      location.replace(account.role === 'admin' ? 'admin/' : authTarget);
    }
    return;
  } catch (error) {
    setAuthError(error.message);
  }
  submit.disabled = false;

  submit.setAttribute("aria-busy", "false");
  submit.innerHTML = `${submitLabel} ${icon("arrow", 17)}`;
}

if (currentUser()) {
  location.replace(authTarget);
} else {
  renderAuth();
  const form = $(".public-auth-form");
  form.addEventListener("submit", submitAuth);
  form.addEventListener("input", () => setAuthError(""));
  $(".public-password button").addEventListener("click", togglePassword);
}
