# Jony ac.

## 1. Ishga tushirish

Open Server orqali http://jonyac/ yoki http://jonyac/admin/ ni oching. Ishchi papka C:\OSPanel\domains\jonyAc. Desktop nusxasi alohida saqlanadi.

Boshqa kompyuterda ZIP ichidagi jonyAc papkasini Open Server domains papkasiga joylang. Domen ildizi index.php, .htaccess, client va server turgan papka bo‘lishi kerak. Apache 2.4, mod_rewrite, .htaccess va PHP PDO MySQL talab qilinadi. PHP 7.2 bilan mos.

Yangi bazaga phpMyAdmin orqali server/database/schema.sql faylini bir marta import qiling. server/config/local.php ichida MySQL hisobini sozlang. Bo‘sh parolli root faqat mahalliy sinov uchun. Mavjud bazani yana import qilish shart emas.

## 2. Admin

SQL fayli boshlang‘ich katalogni saqlaydi. Yangi kompyuterda royxat.php orqali hisob yarating. So‘ng loyiha ildizida Open Server terminali orqali o‘z emailingiz bilan bajaring.

    php server/database/seed.php siz@example.com

Bu buyruq mavjud hisobga admin rolini beradi. Qayta kirganingizda admin panel ochiladi.

## 3. Kod bo‘ylab yo‘l

1. Ildizdagi index.php bosh sahifani ochadi. .htaccess eski manzillarni yangi fayllarga yo‘naltiradi. Masalan, /kirish.php uchun client/auth/login.php, /kurs.php uchun client/pages/kurs.php ishlaydi.
2. client/auth ichida kirish va ro‘yxatdan o‘tish, client/pages ichida o‘quv sahifalari joylashgan. client/layout/page.php umumiy header.php, sidebar.php va footer.php fayllarini ulaydi. landing.php bosh sahifa mazmunini saqlaydi.
3. server/app/page.php sahifaga kerakli ma’lumotlarni yig‘adi. server/app/bootstrap.php sessiyani ochadi. server/config/db.php PDO orqali bazaga ulanadi. server/middleware ichida sahifa, admin va API uchun tekshiruvlar bor.
4. client/assets/js/storage.js so‘rovni mos API manziliga yuboradi. store.js joriy holatni, layout.js menyu va umumiy elementlarni boshqaradi.
5. server/api ichidagi auth.php kirish, ro‘yxat va chiqishga, users.php profil va parolga, courses.php katalogga, lessons.php natijalarga, projects.php kod loyihalariga javob beradi. index.php eski /api.php so‘rovlarini ham qabul qiladi.
6. server/app ichida auth.php hisoblar, catalog.php kurslar, learning.php dars natijalari va projects.php saqlangan kod bilan ishlaydi.
7. client/admin ichida panel va shablonlar turadi. server/app/admin.php amallarni bajaradi, admin-fields.php jadval va maydonlarni belgilaydi. Oddiy foydalanuvchi panelga kirsa, 403 qaytadi.

## 4. Bir amalni kuzatish

“Darsni tugatish” tugmasini bosganda client/assets/js/dars.js → progress.js → storage.js → server/api/lessons.php → server/app/learning.php ketma-ketligi ishlaydi. Natija lesson_progress jadvaliga foydalanuvchi va dars raqami bilan yoziladi. Mavzu va qoralama brauzerda qoladi.

## 5. Kurs qo‘shish

Avval kurs, keyin modul, so‘ng dars yarating. Kurs manzilida kichik lotin harflari, raqam va chiziqcha ishlating. Natijalarni | bilan ajrating. Dars davomiyligini 12:30 kabi kiriting. YouTube uchun 11 belgili video ID yetarli. Dars qo‘shilmaguncha kurs “Tez kunda” ko‘rinadi.

Hisob o‘chirilsa, unga tegishli natijalar va loyihalar ham o‘chadi. Dars o‘chirilsa, uning natijalari ham o‘chadi. Keyingi o‘zgarishlarni boshqa kompyuterga ko‘chirish uchun phpMyAdmin orqali joriy bazani alohida eksport qiling.
