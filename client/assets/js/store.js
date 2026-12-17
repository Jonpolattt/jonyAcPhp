// Sahifaga kerak bo‘lgan joriy holat. Ma’lumotni o‘qish va yozish storage.js da.
const defaultPrefs = {
  theme: matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light',
  collapsed: false,
  autoHide: false,
};

const store = {
  state: {
    user: initialState.user,
    session: initialState.user?.email ?? null,
    progress: initialState.progress,
    prefs: { ...defaultPrefs, ...DataStore.readPrefs() },
    toast: null,
  },
  listeners: new Set(),

  // Sahifalar kerakli qismi o‘zgarganda qayta chiziladi.
  subscribe(listener) {
    this.listeners.add(listener);
    return () => this.listeners.delete(listener);
  },

  set(changes, fromOtherTab = false) {
    const previous = this.state;
    this.state = { ...previous, ...changes };
    for (const listener of this.listeners) {
      listener(this.state, previous, fromOtherTab);
    }
  },
};

window.addEventListener('storage', (event) => {
  if (event.key === storageKeys.prefs) store.set({ prefs: { ...defaultPrefs, ...DataStore.readPrefs() } }, true);
  if (event.key === 'jony:auth') location.reload();
});

function currentUser() {
  return store.state.user;
}

function currentProgress() {
  return store.state.progress;
}

let toastTimer;
function showToast(text, tone = 'success') {
  clearTimeout(toastTimer);
  store.set({ toast: { text, tone } });
  toastTimer = setTimeout(hideToast, 3200);
}

function hideToast() {
  clearTimeout(toastTimer);
  store.set({ toast: null });
}

function setPrefs(changes) {
  const prefs = { ...store.state.prefs, ...DataStore.readPrefs(), ...changes };
  DataStore.writePrefs(prefs);
  store.set({ prefs });
}

function toggleAutoHide() {
  const enabled = !store.state.prefs.autoHide;
  setPrefs({ autoHide: enabled });
  showToast(enabled ? 'Avtomatik yashirish yoqildi' : 'Avtomatik yashirish o‘chirildi');
}

function isEmail(email) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.trim());
}

const authErrorText = {
  EMAIL_INVALID: 'Email manzilni to‘g‘ri kiriting.',
  NAME_REQUIRED: 'Ismingizni kiriting.',
};

async function logout() {
  await api('logout');
  writeJson('jony:auth', Date.now());
  return true;
}

async function updateAccount(changes) {
  const { name, github } = { ...currentUser(), ...changes };
  try {
    const user = await api('profile', { name, github: github ?? '' });
    store.set({ user });
    return true;
  } catch {
    return false;
  }
}

async function changePassword(current, next) {
  try {
    await api('password', { current, next });
    return null;
  } catch (error) {
    return error.message;
  }
}
