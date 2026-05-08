# Taxi Management System

> 大二「網路資料庫應用」課程期末專題 — 為地方計程車「小甜田」設計的訂單管理系統，給司機端使用。

PHP + MySQL（MariaDB）開發，2023 年完成。

---

## 🎯 系統介紹

「**小甜田乘客管理系統**」是針對單一司機（甜田）設計的訂單管理後台，從乘客建立預約、司機回覆、訂單編輯到完成都涵蓋，並提供今日日程查詢與訂單搜尋功能。

### 主要功能

| 功能 | 說明 | 對應檔案 |
|------|------|---------|
| 司機登入 | 帳號密碼驗證進入後台 | `login.php` |
| 乘客預約 | 填寫姓名 / 日期 / 時間 / 起點 / 終點 / 人數 / 電話 / 備註 | `booking.php` |
| 司機回覆 | 同意訂單、否決訂單、另外排車、延後 10–15 分鐘 | `reply.php`、`receive.php` |
| 今日日程 | 依日期查詢當天已確認訂單，依時間排序 | `today.php` |
| 訂單查詢 | 多條件搜尋訂單 | `searching.php` |
| 訂單編輯 | 選擇訂單後修改欄位 | `select_edit.php`、`edit.php` |
| 訂單刪除 | 刪除特定訂單 | `delete.php` |
| 完成訂單 | 標記訂單完成 | `complete.php` |

---

## 🛠 技術棧

- **後端**：PHP 8.x（原生，無框架）
- **資料庫**：MySQL / MariaDB 10.4
- **前端**：HTML + CSS（自製，無使用框架）
- **開發環境**：XAMPP（Apache + PHP + MySQL）

---

## 📁 檔案結構

```
taxi-management-system/
├── README.md
├── .gitignore
├── db.example.php          # DB 連線設定範例（複製成 db.php 並填入密碼）
│
├── frontpage.php           # 系統首頁（含登入入口）
├── login.php               # 司機登入
├── register.php            # 司機註冊
├── booking.php             # 乘客建立預約
├── reply.php               # 司機回覆訂單
├── receive.php             # 訂單接收頁（登入後首頁）
├── today.php               # 今日日程查詢
├── searching.php           # 訂單搜尋
├── select_edit.php         # 選擇要編輯的訂單
├── edit.php                # 編輯訂單欄位
├── delete.php              # 刪除訂單
├── complete.php            # 完成訂單
│
├── css/                    # 4 套不同頁面的樣式
│   ├── style.css           # 首頁
│   ├── style2.css          # 登入頁
│   ├── style3.css          # 預約表單
│   └── style4.css          # 後台管理頁
├── img/                    # 背景與裝飾圖
└── sql/
    └── taxi.sql            # 資料表 schema 與測試資料
```

---

## 🗄 資料庫 Schema

### `driver` — 司機帳號
| 欄位 | 型別 | 說明 |
|------|------|------|
| `account` | VARCHAR(20) PRIMARY KEY | 帳號 |
| `pwd` | VARCHAR(20) | 密碼 |

### `reverse` — 訂單表
| 欄位 | 型別 | 說明 |
|------|------|------|
| `form_id` | INT AUTO_INCREMENT PRIMARY KEY | 訂單編號 |
| `name` | VARCHAR(50) | 乘客姓名 |
| `day` | DATE | 預約日期 |
| `time` | TIME | 預約時間 |
| `start` | VARCHAR(50) | 起點 |
| `end` | VARCHAR(50) | 終點 |
| `number` | INT | 人數 |
| `phone` | TEXT | 聯絡電話 |
| `memo` | VARCHAR(50) | 備註 |
| `drive_reply` | VARCHAR(100) | 司機回覆（同意 / 否決 / 另外排車 / 延後 10–15 分鐘） |
| `user_reply` | VARCHAR(100) | 乘客回覆（同意 / 取消） |

---

## 🚀 本機架設（XAMPP）

### 1. 環境準備

下載安裝 [XAMPP](https://www.apachefriends.org/)，啟動 **Apache** 與 **MySQL**。

### 2. 取得程式碼

```bash
git clone https://github.com/sembeiiiii/taxi-management-system.git
```

把整個資料夾複製到 XAMPP 的 `htdocs` 目錄底下，例如：
```
C:\xampp\htdocs\taxi-management-system\
```

### 3. 建立資料庫

1. 開啟 `http://localhost/phpmyadmin`
2. 新增資料庫 `taxi`（編碼 `utf8mb4_general_ci`）
3. 進入該資料庫 → **匯入** → 選擇 `sql/taxi.sql` → 執行

### 4. 設定資料庫連線

```bash
copy db.example.php db.php
```

編輯 `db.php`，填入您本機的 MySQL 帳號密碼（XAMPP 預設 `root` / 空密碼）。

### 5. 開啟系統

瀏覽器打開：
```
http://localhost/taxi-management-system/frontpage.php
```

預設司機帳號：`Tian` / 密碼：`1203`

---

## ☁ 部署到免費 PHP 主機

推薦使用 **[InfinityFree](https://infinityfree.net/)**（免費 PHP + MySQL，無時間限制）：

### 步驟

1. **註冊帳號** → 建立新網站，取得免費子網域（例：`xxx.infinityfreeapp.com`）

2. **建立資料庫**
   - 控制台 → MySQL Databases → 新增資料庫 `xxx_taxi`
   - 記下 hostname、username、password

3. **匯入資料表**
   - 進入 phpMyAdmin → 選擇剛建立的資料庫
   - 匯入 `sql/taxi.sql`

4. **修改 `db.php`**
   ```php
   $host = 'sqlXXX.infinityfree.com';   // InfinityFree 提供的 host
   $user = 'if0_xxxxx';                  // 它給的帳號
   $pass = 'YOUR_PASSWORD';
   $db   = 'if0_xxxxx_taxi';             // 它給的 db 名
   ```

5. **上傳檔案**
   - 控制台 → File Manager → 進入 `htdocs/`
   - 上傳所有 `.php`、`css/`、`img/` 資料夾（**不需要上傳 `sql/`**）

6. **訪問網站**：`https://your-subdomain.infinityfreeapp.com/frontpage.php`

> 💡 其他選擇：[000webhost](https://www.000webhost.com/)、[AwardSpace](https://www.awardspace.com/)

---

## 📸 系統截圖

> 待補：登入頁、預約表單、訂單回覆、今日日程、訂單查詢、編輯介面

（截圖會放在 `docs/screenshots/` 資料夾）

---

## ⚠ 已知限制與改進方向

這是大二時期的作品，現在回頭看有幾個可以改進的地方：

- **密碼明文儲存**：應使用 `password_hash()` / `password_verify()`
- **SQL Injection 風險**：`booking.php`、`edit.php` 等使用字串拼接，應改用 prepared statement（`login.php` 已正確使用）
- **無 CSRF 保護**：表單缺少 CSRF token
- **無 session 管理**：登入後直接 redirect，未驗證後續頁面登入狀態
- **資料表名稱 `reverse`** 是 SQL 保留字，應改為其他名稱（如 `orders`、`bookings`）

留作為日後重構時的清單。

---

## 📝 關於這個專案

- 開發時間：2023 年（大二下）
- 課程：網路資料庫應用 / 資料庫管理
- 客戶情境：地方接送服務「小甜田」司機端管理需求
- 學到的東西：完整的 CRUD 流程、PHP + MySQL 整合、表單驗證、跨頁資料傳遞

雖然程式碼還很青澀，但這是第一次把資料庫、前端、後端整合起來的完整專案，留在這裡記錄一下。
