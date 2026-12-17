// Hisob va o‘quv ma’lumotlari serverda. Faqat interfeys va qoralama lokal.
const storageKeys = {
  prefs: 'jony:prefs',
  draft: 'jony:playground:' + initialState.user?.id,
  flash: 'jony:flash',
};

const apiRoutes = {
  login: 'auth', register: 'auth', logout: 'auth',
  profile: 'users', password: 'users',
  lesson: 'lessons', reset: 'lessons',
  saveProject: 'projects', deleteProject: 'projects',
  catalog: 'courses',
};

async function api(action, data = {}) {
  const response = await fetch('/api/' + apiRoutes[action] + '.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': initialState.csrf },
    body: JSON.stringify({ ...data, action }),
  });
  const result = await response.json();
  if (!response.ok) throw new Error(result.message || 'So‘rov bajarilmadi.');
  return result;
}

function readJson(key, fallback) {
  try {
    const value = localStorage.getItem(key);
    if (value === null) return fallback;
    return JSON.parse(value) ?? fallback;
  } catch {
    return fallback;
  }
}

function writeJson(key, value) {
  try {
    localStorage.setItem(key, JSON.stringify(value));
    return true;
  } catch {
    return false;
  }
}

const DataStore = {
  readPrefs() {
    return readJson(storageKeys.prefs, {});
  },

  writePrefs(prefs) {
    return writeJson(storageKeys.prefs, prefs);
  },

  readDraft() {
    const draft = readJson(storageKeys.draft, null);
    if (!draft || !draft.files) return null;
    for (const file of ['html', 'css', 'js']) {
      if (typeof draft.files[file] !== 'string') return null;
    }
    return draft;
  },

  writeDraft(draft) {
    return writeJson(storageKeys.draft, draft);
  },

  readProjects() {
    return initialState.projects.map(project => ({ ...project }));
  },

  async saveProject(project) {
    try {
      initialState.projects = await api('saveProject', project);
      return true;
    } catch {
      return false;
    }
  },

  async deleteProject(id) {
    try {
      initialState.projects = await api('deleteProject', { id });
      return true;
    } catch {
      return false;
    }
  },
};

// Sahifalar orasida bir marta ko‘rsatiladigan xabar faqat joriy tabga tegishli.
function saveFlashMessage(message) {
  try {
    sessionStorage.setItem(storageKeys.flash, JSON.stringify(message));
  } catch {
    // Xabar saqlanmasa ham sahifaga o‘tish mumkin.
  }
}

function takeFlashMessage() {
  try {
    const message = sessionStorage.getItem(storageKeys.flash);
    sessionStorage.removeItem(storageKeys.flash);
    return JSON.parse(message);
  } catch {
    return null;
  }
}
