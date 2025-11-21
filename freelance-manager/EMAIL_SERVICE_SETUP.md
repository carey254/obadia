# 📧 Email Service Setup Guide

## 🎯 **Recommended: Gmail (Google) - Easiest & Free**

Gmail is the **best choice** because:
- ✅ Free
- ✅ Easy to set up
- ✅ Reliable
- ✅ Works with any Gmail account
- ✅ No credit card needed

## 📋 **Step-by-Step: Gmail Setup**

### Step 1: Get Gmail App Password

1. **Go to Google Account**: https://myaccount.google.com
2. **Click "Security"** (left sidebar)
3. **Enable "2-Step Verification"** (if not already enabled)
   - This is required for App Passwords
4. **Go to "App passwords"** (under Security)
   - If you don't see it, search for "App passwords" in the search box
5. **Select app**: Choose "Mail"
6. **Select device**: Choose "Other (Custom name)"
7. **Enter name**: "OBADIA App"
8. **Click "Generate"**
9. **Copy the 16-character password** (looks like: `abcd efgh ijkl mnop`)
   - ⚠️ **You'll only see this once!** Save it!

### Step 2: Update `.env` File

Open `freelance-manager/.env` and add/update:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=abcd efgh ijkl mnop
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="OBADIA"
```

**Replace:**
- `your-email@gmail.com` → Your actual Gmail address
- `abcd efgh ijkl mnop` → The 16-character app password you copied

### Step 3: Clear Cache

```bash
php artisan config:clear
```

### Step 4: Test It!

```bash
php artisan tinker
```

Then type:
```php
Mail::raw('Test email from OBADIA', function($message) {
    $message->to('your-email@gmail.com')
            ->subject('OBADIA Test Email');
});
```

Check your email - you should receive it!

---

## 🔄 **Alternative Email Services**

### Option 2: Outlook/Hotmail

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp-mail.outlook.com
MAIL_PORT=587
MAIL_USERNAME=your-email@outlook.com
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@outlook.com
MAIL_FROM_NAME="OBADIA"
```

### Option 3: Yahoo Mail

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mail.yahoo.com
MAIL_PORT=587
MAIL_USERNAME=your-email@yahoo.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@yahoo.com
MAIL_FROM_NAME="OBADIA"
```

**Note**: Yahoo also requires App Password (similar to Gmail)

### Option 4: Mailtrap (For Testing Only)

**Free account**: https://mailtrap.io

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@obadia.com
MAIL_FROM_NAME="OBADIA"
```

**Note**: Mailtrap doesn't send real emails - just for testing

### Option 5: Professional Services (For Production)

**SendGrid, Mailgun, AWS SES** - For production websites
- More reliable
- Better deliverability
- Usually paid (some have free tiers)

---

## ✅ **Quick Setup Checklist**

### For Gmail (Recommended):

- [ ] Go to https://myaccount.google.com/security
- [ ] Enable 2-Step Verification
- [ ] Create App Password for "Mail"
- [ ] Copy 16-character password
- [ ] Update `.env` file with:
  - `MAIL_USERNAME` = your Gmail address
  - `MAIL_PASSWORD` = app password (16 characters, no spaces)
- [ ] Run: `php artisan config:clear`
- [ ] Test email sending
- [ ] Start scheduler: `php artisan schedule:work`

---

## 🎯 **Recommended: Use Gmail**

**Why Gmail?**
- ✅ Free forever
- ✅ Easy setup (5 minutes)
- ✅ Works immediately
- ✅ Reliable delivery
- ✅ No credit card needed
- ✅ Most people already have Gmail

**Setup Time**: ~5 minutes

---

## 📝 **Example `.env` Configuration (Gmail)**

```env
# Application Settings
APP_NAME="OBADIA"
APP_ENV=local
APP_KEY=base64:your-key-here
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

# Email Configuration (Gmail)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=yourname@gmail.com
MAIL_PASSWORD=abcd efgh ijkl mnop
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=yourname@gmail.com
MAIL_FROM_NAME="OBADIA"
```

**Important**: 
- Remove spaces from app password when pasting
- Or keep spaces - Laravel handles both

---

## 🚀 **After Setup**

1. **Test email**: Send a test email
2. **Start scheduler**: `php artisan schedule:work`
3. **Create test task**: With deadline 24h from now
4. **Wait or run manually**: `php artisan tasks:check-deadlines`
5. **Check email**: You should receive notification!

---

## 🎉 **You're Ready!**

**Use Gmail** - it's the easiest and most reliable option! 📧

