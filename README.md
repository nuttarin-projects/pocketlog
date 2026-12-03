# 💰 PocketLog

เว็บแอปพลิเคชันบันทึกรายรับ-รายจ่ายประจำวัน พร้อม Dashboard วิเคราะห์ภาพรวมรายเดือนและรายปี พัฒนาด้วย **PHP Laravel** และรันบน **Docker** (Nginx + PHP-FPM)

## ✨ ฟีเจอร์หลัก (Features)
- **ระบบสมาชิก (Authentication):** สมัครสมาชิก เข้าสู่ระบบ และแยกข้อมูลบัญชีรายบุคคลอย่างปลอดภัย
- **บันทึกรายการรายวัน:** เพิ่มและลบรายการรายรับ-รายจ่าย พร้อมระบุวันที่ (รองรับเขตเวลาประเทศไทย `Asia/Bangkok`)
- **ตารางแยกฝั่งรายรับ-รายจ่าย:** แสดงรายการรับและรายการจ่ายแยกฝั่งซ้าย-ขวาชัดเจน พร้อมการ์ดสรุปยอดคงเหลือสุทธิประจำเดือน
- **Dashboard & Data Visualization:**
  - การ์ดสรุปยอดรวมรายปี (รายรับรวม, รายจ่ายรวม, เงินออมสุทธิ)
  - กราฟแท่งเปรียบเทียบรายรับ-รายจ่ายทั้ง 12 เดือน (Chart.js)
  - ตารางสรุปตัวเลขรายเดือนครบทั้ง 12 เดือน พร้อมปุ่มลิงก์ดูรายการย้อนหลังของแต่ละเดือน
  - กราฟเปรียบเทียบรายรับ-รายจ่ายข้ามปี **YoY (Year-over-Year)** ย้อนหลัง 5 ปี
- **Clean Architecture (Frontend):** จัดโครงสร้างด้วย **Blade Layout** และแยกไฟล์ **CSS / JavaScript** ออกจากไฟล์ View เพื่อความเป็นระเบียบและดูแลรักษาง่าย

## 🛠️ เทคโนโลยีที่ใช้ (Tech Stack)
- **Backend:** PHP 8.3, Laravel Framework
- **Frontend:** Blade Template (Layout Inheritance), Bootstrap 5, Google Fonts (Prompt), Chart.js
- **Web Server:** Nginx (Alpine)
- **Database:** MySQL (เชื่อมต่อผ่าน Shared Docker Network)
- **Environment:** Docker & Docker Compose

---

## 🚀 วิธีติดตั้งและรันโปรเจกต์ (เมื่อ Clone โค้ดใหม่)

### สิ่งที่ต้องเตรียมก่อน (Prerequisites)
1. ติดตั้ง **Docker Desktop** และเปิดใช้งานให้เรียบร้อย
2. มี Network กลางชื่อ `shared_db_net` และ Container MySQL กลางชื่อ `db` รันอยู่แล้ว (หากยังไม่มี ให้สร้าง Network ด้วยคำสั่ง `docker network create shared_db_net`)
3. สร้างฐานข้อมูลชื่อ **`pocketlog_db`** ใน MySQL (หรือผ่าน phpMyAdmin)

### ขั้นตอนการติดตั้ง
1. **Clone โปรเจกต์ลงเครื่อง:**
   ```bash
   git clone https://github.com/nuttarin-projects/pocketlog.git
   cd pocketlog
   ```

2. **เปิดใช้งาน Docker Container:**
   ```bash
   docker compose up -d --build
   ```

3. **ติดตั้ง Dependency ของ Laravel (`vendor`):**
   ```bash
   docker compose exec app composer install
   ```

4. **ตั้งค่าไฟล์ `.env`:**
   ```bash
   docker compose exec app cp .env.example .env
   ```
   เปิดไฟล์ `src/.env` และแก้ไขการเชื่อมต่อฐานข้อมูลให้ตรงกับ MySQL กลางของคุณ:
   ```env
   APP_TIMEZONE=Asia/Bangkok

   DB_CONNECTION=mysql
   DB_HOST=db
   DB_PORT=3306
   DB_DATABASE=pocketlog_db
   DB_USERNAME=your_db_username
   DB_PASSWORD=your_db_password
   ```

5. **สร้าง Application Key, ตั้งสิทธิ์โฟลเดอร์ และสร้างตารางฐานข้อมูล:**
   ```bash
   docker compose exec app php artisan key:generate
   docker compose exec app chmod -R 777 storage bootstrap/cache
   docker compose exec app php artisan migrate
   ```

6. **เข้าใช้งานผ่านเบราว์เซอร์:**
   เปิดเว็บไปที่ 👉 **`http://localhost:8002`**

---

## 📁 โครงสร้างโฟลเดอร์ (Project Structure)
```text
pocketlog/
├── docker/
│   ├── nginx/
│   │   └── default.conf              # ตั้งค่า Nginx Web Server
│   └── php/
│       └── Dockerfile                # ตั้งค่า PHP 8.3-FPM, Composer และ Timezone
├── src/                              # โค้ดโปรเจกต์ Laravel ทั้งหมด
│   ├── app/Http/Controllers/
│   │   ├── AuthController.php        # จัดการสมัครสมาชิก, เข้าสู่ระบบ และออกจากระบบ
│   │   └── TransactionController.php # จัดการรายรับ-รายจ่าย และคำนวณข้อมูล Dashboard
│   ├── public/
│   │   ├── css/
│   │   │   └── style.css             # สไตล์ชีตกลาง (ฟอนต์ Prompt และขนาดตัวอักษร)
│   │   └── js/
│   │       └── dashboard-charts.js   # สคริปต์วาดกราฟ 12 เดือน และกราฟ YoY
│   └── resources/views/
│       ├── auth/                     # หน้า Login และ Register
│       ├── layouts/
│       │   └── app.blade.php         # เทมเพลตหลักของเว็บไซต์ (Blade Layout)
│       ├── dashboard.blade.php       # หน้า Dashboard สรุปรายเดือนและรายปี
│       └── pocketlog.blade.php       # หน้าหลักบันทึกรายการรายวัน
├── docker-compose.yml                # ตั้งค่า Container (เชื่อมต่อ shared_db_net)
└── README.md                         # คู่มือการติดตั้งและใช้งาน
```
