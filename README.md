# seo-site-automate-competitor

โครง PHP front controller สำหรับ SEO landing page แบบ static ที่ xCloud clone ไปทุกไซต์

Cloudflare ชี้โดเมนมาที่ xCloud จากนั้น xCloud clone repo นี้เป็น document root แล้ว n8n เติม `config/site.json`, `pages/`, `meta/`, `partials/`, `posts/` และ `assets/css/theme.css`

บทความเก็บใน `posts/` แต่เปิดที่ `/articles` และ `/articles/{slug}` ชื่อโฟลเดอร์ไม่ซ้ำกับ URL เพื่อกัน redirect 301 ของเว็บเซิร์ฟเวอร์ เมนูบทความและหน้ารายการโผล่เมื่อมีบทความอย่างน้อย 1 บทความ

ขอบเขตคือหน้า landing แบบ static เท่านั้น ไม่มี login, ฐานข้อมูล หรือระบบหลังบ้าน

`/login` และ `/register` (มีหรือไม่มี slash) ตอบ 307 ไปที่ `af_link` ใน `config/site.json` ทุกครั้ง ถึงจะมี `pages/login.html` หรือ `pages/register.html` อยู่ก็ตาม ถ้า `af_link` ว่างหรือไม่ใช่ URL `http(s)` จะใช้ `https://cutt.ly/xydl3Akk` แทน ส่วนนี้อยู่ใน `index.php` ไม่ได้แก้ `.htaccess` และห้ามสร้างโฟลเดอร์ `login/` หรือ `register/` เพราะเว็บเซิร์ฟเวอร์จะตอบ 301 ก่อน

## โครงร่วมกับ seo-site-amp

repo นี้ใช้เป็นโครงตั้งต้นร่วมกับ seo-site-amp `assets/img/*` และ `robots.txt` เป็น placeholder เปลี่ยนเป็นรูปจริงได้โดยใช้ชื่อไฟล์เดิม

workflow ของ AMP จะเขียนทับ `index.php` และสร้าง `theme.json` กับ `{slug}/index.php` ฝั่ง competitor ไม่ใช้โฟลเดอร์ `assets/img/`
