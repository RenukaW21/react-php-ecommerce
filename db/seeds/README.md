# 🗄️ backend_db — Seed Data Guide

Database se related saare commands yahan hain.  
Copy-paste karke seedha **PowerShell** ya **CMD** mein run karo.

> **MySQL path:** `C:\xampp\mysql\bin\mysql.exe`  
> **Database:** `backend_db`  
> **User:** `root` (no password)

---

## ⚡ Quick Reference Commands

### ▶️ Pura Data Ek Saath Insert Karo (Sab Tables)

```powershell
Get-Content "C:\xampp\htdocs\fullstack\backend_project\db\seeds\1_users.sql"            | C:\xampp\mysql\bin\mysql.exe -u root backend_db
Get-Content "C:\xampp\htdocs\fullstack\backend_project\db\seeds\2_categories.sql"       | C:\xampp\mysql\bin\mysql.exe -u root backend_db
Get-Content "C:\xampp\htdocs\fullstack\backend_project\db\seeds\3_products.sql"         | C:\xampp\mysql\bin\mysql.exe -u root backend_db
Get-Content "C:\xampp\htdocs\fullstack\backend_project\db\seeds\4_addresses.sql"        | C:\xampp\mysql\bin\mysql.exe -u root backend_db
Get-Content "C:\xampp\htdocs\fullstack\backend_project\db\seeds\5_cart.sql"             | C:\xampp\mysql\bin\mysql.exe -u root backend_db
Get-Content "C:\xampp\htdocs\fullstack\backend_project\db\seeds\6_orders_payments.sql"  | C:\xampp\mysql\bin\mysql.exe -u root backend_db
Get-Content "C:\xampp\htdocs\fullstack\backend_project\db\seeds\7_women_clothing.sql"   | C:\xampp\mysql\bin\mysql.exe -u root backend_db
```

---

## 📂 Alag-Alag Table ka Data Insert Karo

### 👤 Sirf Users
```powershell
Get-Content "C:\xampp\htdocs\fullstack\backend_project\db\seeds\1_users.sql" | C:\xampp\mysql\bin\mysql.exe -u root backend_db
```

### 🗂️ Sirf Categories
```powershell
Get-Content "C:\xampp\htdocs\fullstack\backend_project\db\seeds\2_categories.sql" | C:\xampp\mysql\bin\mysql.exe -u root backend_db
```

### 🛍️ Sirf Products (General — Electronics, Books, etc.)
```powershell
Get-Content "C:\xampp\htdocs\fullstack\backend_project\db\seeds\3_products.sql" | C:\xampp\mysql\bin\mysql.exe -u root backend_db
```

### 👗 Sirf Women's Clothing Brands
```powershell
Get-Content "C:\xampp\htdocs\fullstack\backend_project\db\seeds\7_women_clothing.sql" | C:\xampp\mysql\bin\mysql.exe -u root backend_db
```

### 🏠 Sirf Addresses
```powershell
Get-Content "C:\xampp\htdocs\fullstack\backend_project\db\seeds\4_addresses.sql" | C:\xampp\mysql\bin\mysql.exe -u root backend_db
```

### 🛒 Sirf Cart Data
```powershell
Get-Content "C:\xampp\htdocs\fullstack\backend_project\db\seeds\5_cart.sql" | C:\xampp\mysql\bin\mysql.exe -u root backend_db
```

### 📦 Sirf Orders + Payments
```powershell
Get-Content "C:\xampp\htdocs\fullstack\backend_project\db\seeds\6_orders_payments.sql" | C:\xampp\mysql\bin\mysql.exe -u root backend_db
```

---

## 🔄 Pura Data Reset Karo (Delete + Fresh Start)

> ⚠️ **Warning:** Yeh command saara data DELETE kar deta hai!

```powershell
Get-Content "C:\xampp\htdocs\fullstack\backend_project\db\seeds\_reset_seeds.sql" | C:\xampp\mysql\bin\mysql.exe -u root backend_db
```

---

## 🏗️ Database Scratch Se Recreate Karo (Schema Only)

Agar database poori tarah crash ho jaye toh:

```powershell
# Step 1: Drop + Recreate Database
C:\xampp\mysql\bin\mysql.exe -u root -e "DROP DATABASE IF EXISTS backend_db; CREATE DATABASE backend_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"

# Step 2: Tables banao
Get-Content "C:\xampp\htdocs\fullstack\backend_project\db\backend_db.sql" | C:\xampp\mysql\bin\mysql.exe -u root backend_db
```

---

## ✅ Check Karo — Kitne Rows Hain Har Table Mein

```powershell
C:\xampp\mysql\bin\mysql.exe -u root backend_db -e "
SELECT 'users' AS tbl, COUNT(*) AS rows FROM users
UNION ALL SELECT 'categories', COUNT(*) FROM categories
UNION ALL SELECT 'products', COUNT(*) FROM products
UNION ALL SELECT 'product_images', COUNT(*) FROM product_images
UNION ALL SELECT 'product_categories', COUNT(*) FROM product_categories
UNION ALL SELECT 'addresses', COUNT(*) FROM addresses
UNION ALL SELECT 'cart', COUNT(*) FROM cart
UNION ALL SELECT 'orders', COUNT(*) FROM orders
UNION ALL SELECT 'order_items', COUNT(*) FROM order_items
UNION ALL SELECT 'payments', COUNT(*) FROM payments;"
```

---

## 📁 Seed Files Structure

```
backend_project/
└── db/
    ├── backend_db.sql          ← Schema (tables recreate karne ke liye)
    ├── db.php                  ← PHP DB connection
    └── seeds/
        ├── README.md           ← Yeh file (commands guide)
        ├── _run_all_seeds.sql  ← Reference (mysql CLI se direct use karo)
        ├── _reset_seeds.sql    ← Saara data delete karo
        ├── 1_users.sql         ← 11 dummy users
        ├── 2_categories.sql    ← 5 parent + 17 sub categories
        ├── 3_products.sql      ← 22 general products
        ├── 4_addresses.sql     ← 8 user addresses
        ├── 5_cart.sql          ← 9 cart items
        ├── 6_orders_payments.sql ← 5 orders + payments
        └── 7_women_clothing.sql  ← 23 women's brand products
```

---

## 🔐 Default Login Credentials

Saare dummy users ka password same hai:

| Email | Password |
|-------|----------|
| `aarav@example.com` | `Password@123` |
| `priya@example.com` | `Password@123` |
| `rohan@example.com` | `Password@123` |
| `sneha@example.com` | `Password@123` |
| `admin@example.com` | `Password@123` |
| _(koi bhi `@example.com`)_ | `Password@123` |

---

## 🏷️ Women's Clothing Brands (File: `7_women_clothing.sql`)

| Brand | Products |
|-------|----------|
| 🟣 Zara | Satin Slip Dress, Plaid Blazer Dress, Wide Leg Trousers |
| 🟡 H&M | Ribbed Bodycon Dress, Linen Co-ord Set, Puff Sleeve Blouse |
| 🌸 Fabindia | Cotton Anarkali, Woven Silk Dupatta, Straight Palazzo Set |
| 🔵 W for Woman | Embroidered Kurta, Fusion Dhoti Pant Set |
| 🟠 Biba | Flared Chikan Kurta, Ethnic Lehenga Choli |
| 🌿 Global Desi | Boho Maxi Dress, Printed Shorts Set |
| 🍊 Mango | Structured Blazer, Midi Wrap Skirt |
| 🟤 Only | Skinny Denim Jeans, Off-Shoulder Top |
| 💜 Vero Moda | Floral Shirt Dress, High-Rise Mom Jeans |
| 🌼 Forever New | Ruffle Hem Dress, Tailored Jumpsuit |

---

> 💡 **Tip:** Kisi ek seed file ko disable karna ho toh uske products ke  
> INSERT statements ke aage `--` laga do (comment out).
