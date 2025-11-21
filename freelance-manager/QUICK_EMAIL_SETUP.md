# ⚡ Quick Email Notification Setup (5 Minutes)

## 🎯 **Goal**: Get email notifications working for task deadlines

## 📧 **Step 1: Configure Email (Choose One)**

### Option 1: Gmail (Easiest)

1. **Open `.env` file** in your project root
2. **Add/Update these lines:**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password-here
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="OBADIA"
```

3. **Get Gmail App Password:**
   - Go to: https://myaccount.google.com/security
   - Enable "2-Step Verification" (if not enabled)
   - Go to "App passwords"
   - Create password for "Mail"
   - Copy the 16-character password
   - Paste in `.env` as `MAIL_PASSWORD`

### Option 2: Mailtrap (For Testing - No Real Emails)

1. **Sign up**: https://mailtrap.io (free)
2. **Copy credentials** from inbox
3. **Update `.env`:**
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

## ✅ **Step 2: Test Email**

```bash
php artisan config:clear
php artisan tinker
```

Then in tinker:
```php
Mail::raw('Test email from OBADIA', function($message) {
    $message->to('your-email@example.com')
            ->subject('OBADIA Test Email');
});
```

Check your email (or Mailtrap inbox) - you should receive it!

## 🚀 **Step 3: Start Automatic Notifications**

### Windows (Easiest):
**Double-click**: `start-scheduler.bat`

Or manually:
```bash
php artisan schedule:work
```

This will:
- ✅ Check for deadlines every hour
- ✅ Send 24h and 5h notifications automatically
- ✅ Keep running until you stop it (Ctrl+C)

### Keep It Running:
- **For testing**: Run `start-scheduler.bat` when needed
- **For production**: Set up Windows Task Scheduler to run it automatically

## 🧪 **Step 4: Test Notifications**

1. **Create a test task:**
   - Deadline: **24 hours from now** (to test 24h notification)
   - Status: **Pending**
   - Make sure deadline is set!

2. **Run command manually** (to test immediately):
```bash
php artisan tasks:check-deadlines
```

3. **Check your email** - you should receive a notification!

## 📋 **What You'll Get**

### Email 1: 24 Hours Before Deadline
- ⚠️ Yellow alert: "24 Hours Remaining!"
- Full task details
- Link to view/edit task

### Email 2: 5 Hours Before Deadline  
- 🚨 Red alert: "5 Hours Remaining!"
- Urgent reminder
- Link to view/edit task

## ✅ **Done!**

Your notifications are now set up! The system will:
- ✅ Check every hour automatically
- ✅ Send 24h reminder
- ✅ Send 5h reminder
- ✅ Prevent duplicate emails

**Just keep `php artisan schedule:work` running!** 🎉

