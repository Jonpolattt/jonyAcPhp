CREATE DATABASE IF NOT EXISTS jonyac CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jonyac;
SET NAMES utf8mb4;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    email VARCHAR(191) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    github VARCHAR(39) NOT NULL DEFAULT '',
    role ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE courses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(60) NOT NULL UNIQUE,
    title VARCHAR(120) NOT NULL,
    category VARCHAR(60) NOT NULL,
    level ENUM('boshlangich','orta') NOT NULL,
    status ENUM('ochiq','tez-kunda') NOT NULL,
    card_description VARCHAR(250) NOT NULL,
    topics VARCHAR(250) NOT NULL,
    description TEXT NOT NULL,
    outcomes TEXT NOT NULL,
    glyph VARCHAR(30) NOT NULL,
    label VARCHAR(80) NOT NULL,
    caption VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE modules (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_id INT UNSIGNED NOT NULL,
    title VARCHAR(120) NOT NULL,
    FOREIGN KEY (course_id) REFERENCES courses(id)
) ENGINE=InnoDB;

CREATE TABLE lessons (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    module_id INT UNSIGNED NOT NULL,
    title VARCHAR(120) NOT NULL,
    duration VARCHAR(8) NOT NULL,
    practice VARCHAR(60) NOT NULL DEFAULT '',
    youtube VARCHAR(11) NOT NULL DEFAULT '',
    FOREIGN KEY (module_id) REFERENCES modules(id)
) ENGINE=InnoDB;

CREATE TABLE repositories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(60) NOT NULL UNIQUE,
    name VARCHAR(80) NOT NULL,
    kind VARCHAR(40) NOT NULL,
    stack VARCHAR(250) NOT NULL,
    description TEXT NOT NULL,
    course_id INT UNSIGNED NULL,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE lesson_progress (
    user_id INT UNSIGNED NOT NULL,
    lesson_id INT UNSIGNED NOT NULL,
    started_at DATETIME NOT NULL,
    completed_at DATETIME NULL,
    PRIMARY KEY (user_id, lesson_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE projects (
    user_id INT UNSIGNED NOT NULL,
    project_key VARCHAR(64) NOT NULL,
    name VARCHAR(100) NOT NULL,
    files MEDIUMTEXT NOT NULL,
    updated_at DATETIME NOT NULL,
    PRIMARY KEY (user_id, project_key),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Katalog
INSERT INTO courses (id,slug,title,category,level,status,card_description,topics,description,outcomes,glyph,label,caption) VALUES ('1', 'html', 'HTML5', 'Frontend', 'boshlangich', 'ochiq', 'Maqola, rasm va shakllardan tuzilgan sahifa yarating.', 'Semantika · Havolalar · Formalar', 'Veb-sahifalar qanday qurilishini noldan o‘rganing: teglar, matn, havolalar, rasmlar, jadvallar va formalar. Kurs oxirida o‘zingizning portfolio sahifangizni yaratasiz.', 'HTML hujjat tuzilishi|Matn va sarlavha teglari|Havolalar va rasmlar|Ro‘yxat va jadvallar|Formalar va input turlari|Semantik teglar|Audio va video|SEO asoslari|Portfolio sahifa', '<h1>', 'THE HTML SERIES', '01 — STRUCTURE FIRST');
INSERT INTO modules (id,course_id,title) VALUES ('1', '1', 'Kirish');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('1', 'Veb qanday ishlaydi', '12:40', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('1', 'Muharrirni sozlash: VS Code', '09:15', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('1', 'Birinchi HTML sahifa', '14:05', 'html-basic');
INSERT INTO modules (id,course_id,title) VALUES ('2', '1', 'Asosiy teglar');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('2', 'Sarlavha va paragraflar', '11:20', 'html-basic');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('2', 'Havolalar', '13:45', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('2', 'Rasmlar', '10:30', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('2', 'Ro‘yxatlar', '09:50', '');
INSERT INTO modules (id,course_id,title) VALUES ('3', '1', 'Jadvallar va formalar');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('3', 'Jadvallar', '15:10', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('3', 'Forma tuzilishi', '16:25', 'html-form');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('3', 'Input turlari', '14:40', 'html-form');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('3', 'Forma validatsiyasi', '12:15', '');
INSERT INTO modules (id,course_id,title) VALUES ('4', '1', 'Semantika va loyiha');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('4', 'Semantik teglar', '13:30', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('4', 'Audio va video', '08:45', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('4', 'SEO va meta teglar', '11:05', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('4', 'Loyiha: portfolio sahifa', '24:30', 'html-basic');
INSERT INTO courses (id,slug,title,category,level,status,card_description,topics,description,outcomes,glyph,label,caption) VALUES ('2', 'css', 'CSS3', 'Frontend', 'boshlangich', 'ochiq', 'Sahifangizni turli ekranlarga mos maketga aylantiring.', 'Selektorlar · Flexbox · Grid', 'Sahifalarga uslub bering: selektorlar, box model, Flexbox va Grid, moslashuvchan dizayn hamda animatsiyalar. Kurs oxirida to‘liq landing sahifa yig‘asiz.', 'Selektorlar|Box model|Ranglar va fonlar|Flexbox|Grid|Moslashuvchan dizayn|Animatsiyalar|CSS o‘zgaruvchilari|Landing sahifa', '{ }', 'THE CSS SERIES', '02 — STYLE WITH INTENT');
INSERT INTO modules (id,course_id,title) VALUES ('5', '2', 'CSS asoslari');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('5', 'CSS ni ulash usullari', '10:20', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('5', 'Selektorlar', '14:35', 'css-flex');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('5', 'Ranglar va o‘lchov birliklari', '12:10', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('5', 'Box model', '15:45', '');
INSERT INTO modules (id,course_id,title) VALUES ('6', '2', 'Joylashuv');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('6', 'Display va position', '16:20', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('6', 'Flexbox', '18:40', 'css-flex');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('6', 'Grid', '19:15', 'css-flex');
INSERT INTO modules (id,course_id,title) VALUES ('7', '2', 'Moslashuvchan dizayn');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('7', 'Media so‘rovlar', '13:25', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('7', 'Mobil birinchi yondashuv', '11:50', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('7', 'Rasmlarni moslashtirish', '09:40', '');
INSERT INTO modules (id,course_id,title) VALUES ('8', '2', 'Animatsiya va loyiha');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('8', 'Transition va transform', '12:30', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('8', 'Keyframes animatsiyalar', '14:05', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('8', 'CSS o‘zgaruvchilari', '10:15', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('8', 'Loyiha: landing sahifa', '27:20', 'css-flex');
INSERT INTO courses (id,slug,title,category,level,status,card_description,topics,description,outcomes,glyph,label,caption) VALUES ('3', 'javascript', 'JavaScript', 'Frontend', 'boshlangich', 'ochiq', 'Sahifaga hodisalar va foydalanuvchi bilan ishlaydigan mantiq qo‘shing.', 'Funksiyalar · DOM · Hodisalar', 'Sahifalarni jonlantiring: o‘zgaruvchilar, funksiyalar, massiv va obyektlar, DOM, hodisalar va API bilan ishlash. Kurs davomida bir nechta mini ilova yaratasiz.', 'O‘zgaruvchilar va turlar|Shartlar va sikllar|Funksiyalar|Massiv va obyektlar|DOM bilan ishlash|Hodisalar|Asinxron kod|Fetch va API|Mini ilovalar', '() =>', 'THE JAVASCRIPT SERIES', '03 — MAKE IT INTERACTIVE');
INSERT INTO modules (id,course_id,title) VALUES ('9', '3', 'Til asoslari');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('9', 'JavaScript nima?', '11:30', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('9', 'O‘zgaruvchilar va turlar', '16:15', 'js-counter');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('9', 'Operatorlar', '13:40', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('9', 'Shartlar', '14:55', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('9', 'Sikllar', '15:30', '');
INSERT INTO modules (id,course_id,title) VALUES ('10', '3', 'Funksiyalar va ma’lumotlar');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('10', 'Funksiyalar', '17:05', 'js-counter');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('10', 'Massivlar', '18:20', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('10', 'Obyektlar', '16:45', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('10', 'Massiv metodlari', '19:30', '');
INSERT INTO modules (id,course_id,title) VALUES ('11', '3', 'Brauzer va DOM');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('11', 'DOM bilan tanishuv', '14:10', 'js-counter');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('11', 'Elementlarni o‘zgartirish', '15:25', 'js-counter');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('11', 'Hodisalar', '16:50', 'js-counter');
INSERT INTO modules (id,course_id,title) VALUES ('12', '3', 'Asinxron JavaScript');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('12', 'Promise', '17:35', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('12', 'async / await', '14:20', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('12', 'Fetch va API', '18:45', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('12', 'Loyiha: ob-havo ilovasi', '29:10', '');
INSERT INTO courses (id,slug,title,category,level,status,card_description,topics,description,outcomes,glyph,label,caption) VALUES ('4', 'typescript', 'TypeScript', 'Frontend', 'orta', 'tez-kunda', 'JavaScript loyihasini tiplab, xatolarni kod yozish paytida aniqlang.', 'Tiplar · Interfeyslar · Generiklar', 'JavaScript kodingizga turlar qo‘shing va xatolarni kod ishga tushmasdan oldin toping. Interfeyslar, generiklar va real loyihada TypeScript.', 'Asosiy turlar|Interfeys va type|Union va narrowing|Generiklar|Utility turlar|Loyihani sozlash', ': type', 'THE TYPESCRIPT SERIES', '04 — SAFER BY DESIGN');
INSERT INTO modules (id,course_id,title) VALUES ('13', '4', 'Turlar bilan tanishuv');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('13', 'Nega TypeScript?', '10:40', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('13', 'Asosiy turlar', '15:20', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('13', 'Interfeys va type', '16:05', '');
INSERT INTO modules (id,course_id,title) VALUES ('14', '4', 'Chuqurroq');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('14', 'Union va narrowing', '14:30', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('14', 'Generiklar', '18:10', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('14', 'Utility turlar', '13:55', '');
INSERT INTO modules (id,course_id,title) VALUES ('15', '4', 'Amaliyot');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('15', 'tsconfig sozlamalari', '11:25', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('15', 'Loyiha: TypeScript bilan to-do', '26:40', '');
INSERT INTO courses (id,slug,title,category,level,status,card_description,topics,description,outcomes,glyph,label,caption) VALUES ('5', 'react', 'React', 'Frontend', 'orta', 'tez-kunda', 'Qayta ishlatiladigan komponentlardan interfeys tuzing.', 'Komponentlar · Props · Hook’lar', 'G‘oyalaringizni interaktiv interfeyslarga aylantiring: komponentlar, props, state, hooklar va ma’lumot bilan ishlash. Kurs oxirida to‘liq SPA yaratasiz.', 'JSX|Komponentlar va props|State va hodisalar|Hooklar|Formalar|Router|API bilan ishlash|Loyiha', '<App />', 'THE REACT SERIES', '05 — BUILD SOMETHING REAL');
INSERT INTO modules (id,course_id,title) VALUES ('16', '5', 'React asoslari');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('16', 'React nima?', '12:15', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('16', 'JSX bilan tanishuv', '14:40', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('16', 'Komponentlar va props', '17:25', '');
INSERT INTO modules (id,course_id,title) VALUES ('17', '5', 'State va hooklar');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('17', 'useState', '16:30', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('17', 'useEffect', '18:05', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('17', 'Maxsus hooklar', '15:50', '');
INSERT INTO modules (id,course_id,title) VALUES ('18', '5', 'Ilova yaratish');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('18', 'Router', '14:15', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('18', 'API bilan ishlash', '19:40', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('18', 'Loyiha: kino katalogi', '31:20', '');
INSERT INTO courses (id,slug,title,category,level,status,card_description,topics,description,outcomes,glyph,label,caption) VALUES ('6', 'redux', 'Redux', 'Frontend', 'orta', 'tez-kunda', 'Ilovangizning umumiy holatini bitta joydan boshqaring.', 'Store · Reducer · Redux Toolkit', 'Katta ilovalarda holatni tartibli boshqaring: store, action va reducerlar, Redux Toolkit hamda server ma’lumotlari bilan ishlash.', 'Store va reducer|Action va dispatch|Redux Toolkit|Slice’lar|Asinxron so‘rovlar|DevTools', 'dispatch()', 'THE STATE SERIES', '06 — ONE SOURCE OF TRUTH');
INSERT INTO modules (id,course_id,title) VALUES ('19', '6', 'Asoslar');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('19', 'Holat boshqaruvi nima?', '11:05', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('19', 'Store, action, reducer', '16:45', '');
INSERT INTO modules (id,course_id,title) VALUES ('20', '6', 'Redux Toolkit');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('20', 'createSlice', '15:30', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('20', 'Asinxron thunk’lar', '18:20', '');
INSERT INTO lessons (module_id,title,duration,practice) VALUES ('20', 'Loyiha: savatcha', '24:50', '');
INSERT INTO repositories (slug,name,kind,stack,description,course_id) VALUES ('portfolio-page', 'Portfolio sahifa', 'Loyiha', 'html, css, semantic-html', 'HTML kursi yakuniy loyihasi', '1');
INSERT INTO repositories (slug,name,kind,stack,description,course_id) VALUES ('landing-page', 'Landing sahifa', 'Loyiha', 'html, css, flexbox, grid', 'CSS kursi yakuniy loyihasi', '2');
INSERT INTO repositories (slug,name,kind,stack,description,course_id) VALUES ('todo-app', 'To-do ilova', 'Loyiha', 'javascript, dom, localstorage', 'Vazifalar ro‘yxati, filtr va saqlash', '3');
INSERT INTO repositories (slug,name,kind,stack,description,course_id) VALUES ('calculator', 'Kalkulyator', 'Loyiha', 'javascript, css-grid', 'Klaviatura bilan ishlaydigan kalkulyator', '3');
INSERT INTO repositories (slug,name,kind,stack,description,course_id) VALUES ('weather-app', 'Ob-havo ilovasi', 'API', 'javascript, fetch, rest-api', 'Shahar bo‘yicha ob-havo ma’lumoti', '3');
INSERT INTO repositories (slug,name,kind,stack,description,course_id) VALUES ('currency-converter', 'Valyuta konvertori', 'API', 'javascript, fetch, async-await', 'Kurslar API orqali valyuta hisoblash', NULL);
INSERT INTO repositories (slug,name,kind,stack,description,course_id) VALUES ('movie-search', 'Kino qidiruvi', 'API', 'react, typescript, rest-api', 'Filmlar katalogi va qidiruv', '5');
INSERT INTO repositories (slug,name,kind,stack,description,course_id) VALUES ('video-platform-ui', 'Video platforma interfeysi', 'Klon', 'react, tailwindcss, vite', 'Mashhur video servisning bosh sahifasi klon qilinadi', NULL);
INSERT INTO repositories (slug,name,kind,stack,description,course_id) VALUES ('kanban-board', 'Kanban doska', 'Klon', 'react, typescript, redux-toolkit', 'Drag-and-drop vazifalar doskasi', '6');
