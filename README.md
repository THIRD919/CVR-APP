# CVR-APP · One-page website

เว็บไซต์หน้าเดียว (PHP + Tailwind CSS v4) สำหรับโครงการ CMU Veterinary Referral & Academic Partnership Program
เนื้อหาอ้างอิงจาก `assets/docs/CVR-APP-2026.pdf`

## โครงสร้าง

```
index.php               หน้าเว็บ (Tailwind utility classes + @theme สี/ฟอนต์/breakpoint อยู่ใน <head>)
includes/content.php    เนื้อหาทั้งหมด: ระดับสมาชิก, เกณฑ์คะแนน, KPI ฯลฯ — แก้ข้อความที่นี่
assets/js/app.js        เมนูมือถือ, แอนิเมชันตอนเลื่อน
assets/img/logo-mark.svg  สัญลักษณ์โลโก้ (ใช้เป็น favicon ด้วย)
assets/docs/            ไฟล์ PDF ต้นฉบับ (ลิงก์ดาวน์โหลด)
```

## Tailwind

ใช้ Tailwind v4 แบบ CDN (`@tailwindcss/browser@4`) — ไม่ต้อง build แต่ต้องต่ออินเทอร์เน็ต
สีและค่าต่าง ๆ ของแบรนด์กำหนดใน `<style type="text/tailwindcss">` ส่วน `@theme` ของ `index.php`
breakpoint เพิ่มเติม: `xs:` (≥401px) และ `nav:` (≥1121px = แสดงเมนูเต็ม)

## วิธีรัน

ต้องมี PHP 7.4 ขึ้นไป

- **PHP built-in server:** `C:\xampp\php\php.exe -S localhost:8000` ในโฟลเดอร์นี้ แล้วเปิด http://localhost:8000
- **XAMPP Apache:** คัดลอกโฟลเดอร์ไปไว้ใน `C:\xampp\htdocs` แล้วเปิด http://localhost/CVR-APP/
