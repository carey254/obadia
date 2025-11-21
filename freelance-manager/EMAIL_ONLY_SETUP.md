# 📧 Email Notifications Setup (Gmail Only)

## ✅ **Gmail Email Notifications**

**Important:**
- ✅ **Gmail** = Email service (for sending notifications)
- ✅ **You already have Gmail setup!**

---

## 🎯 **What You Need (Gmail Only)**

### ✅ **Already Set Up:**
- Email notification system ✅
- Gmail configuration ready ✅
- Automatic scheduling ready ✅

### ⚠️ **What You Need to Do:**

**Just configure Gmail in `.env` file!**

---

## 📋 **Gmail Setup (5 Minutes)**

### Step 1: Get Gmail App Password

1. Go to: https://myaccount.google.com/security
2. Enable **"2-Step Verification"** (if not already)
3. Go to **"App passwords"**
4. Select:
   - App: **"Mail"**
   - Device: **"Other (Custom name)"** → Enter "OBADIA"
5. Click **"Generate"**
6. **Copy the 16-character password** (save it!)

### Step 2: Update `.env` File

**Open:** `freelance-manager/.env`

**Add/Update these lines:**

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-16-character-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="OBADIA"
```

**Replace:**
- `your-email@gmail.com` → Your Gmail address
- `your-16-character-app-password` → The password from Step 1

### Step 3: Clear Cache

```bash
php artisan config:clear
```

### Step 4: Start Scheduler

**Double-click:** `start-scheduler.bat`

**Or run:**
```bash
php artisan schedule:work
```

---

## ✅ **That's It!**

**You DON'T need:**
- ❌ Any other service

**You ONLY need:**
- ✅ Gmail account
- ✅ Gmail App Password
- ✅ `.env` configuration
- ✅ Scheduler running

---

## 🎯 **How It Works**

1. **You create task** with deadline
2. **Scheduler runs** every hour (`php artisan schedule:work`)
3. **System checks** for deadlines
4. **Gmail sends** notification to your registered email
5. **You receive** email 24h and 5h before deadline

**All through Gmail!**

---

## 📝 **Complete `.env` Example**

```env
# Application
APP_NAME="OBADIA"
APP_ENV=local
APP_KEY=base64:your-key
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database (SQLite)
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

# Email (Gmail Only - This is what you need!)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=abcd efgh ijkl mnop
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="OBADIA"
```

---

## 🚀 **Quick Checklist**

- [ ] Get Gmail App Password
- [ ] Update `.env` with Gmail settings
- [ ] Run `php artisan config:clear`
- [ ] Start scheduler: `php artisan schedule:work`
- [ ] Create test task with deadline
- [ ] Check email!

---

## ❓ **FAQ**

**Q: Do I need any database service?**
- ❌ **NO!** You're using SQLite for the database.

**Q: Can I use Gmail for notifications?**
- ✅ **YES!** That's exactly what you need!

**Q: Will it work when hosted?**
- ✅ **YES!** Gmail works from anywhere.

**Q: Do I need anything else?**
- ❌ **NO!** Just Gmail configuration.

---

## 🎉 **Summary**

**You want:**
- ✅ Email notifications through Gmail
- ✅ Keep SQLite database

**You DON'T need:**
- ❌ Any other service

**Just configure Gmail in `.env` and you're done!** 📧

---

**Need help? See `QUICK_EMAIL_SETUP.md` or `EMAIL_SERVICE_SETUP.md`**

