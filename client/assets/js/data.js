const { courses, repos } = initialState;
const levelLabel = { boshlangich: "Boshlang‘ich", orta: "O‘rta" };
const getCourse = (id) => courses.find((c) => c.id === id);
function flatLessons(course) {
  const entries = [];
  for (let moduleIndex = 0; moduleIndex < course.modules.length; moduleIndex++) {
    const module = course.modules[moduleIndex];
    for (let lessonIndex = 0; lessonIndex < module.lessons.length; lessonIndex++) {
      const lesson = module.lessons[lessonIndex];
      entries.push({ lesson, module, moduleIndex, lessonIndex, number: entries.length + 1 });
    }
  }
  return entries;
}
const toSeconds = (duration) => {
  const [m, s] = duration.split(":").map(Number);
  return (m || 0) * 60 + (s || 0);
};
function formatTotal(seconds) {
  const h = Math.floor(seconds / 3600);
  const m = Math.round(seconds % 3600 / 60);
  if (!h) return `${m} daq`;
  return m ? `${h} soat ${m} daq` : `${h} soat`;
}
function courseStats(course) {
  const lessons = flatLessons(course);
  const seconds = lessons.reduce((sum, l) => sum + toSeconds(l.lesson.duration), 0);
  return { modules: course.modules.length, lessons: lessons.length, seconds };
}
const moduleSeconds = (module) => module.lessons.reduce((sum, l) => sum + toSeconds(l.duration), 0);
const GITHUB_OWNER = "jony-academy";
