# 📧 Email Notification Setup Guide

## ✅ **Notification System Already Configured!**

Your application is set up to send **TWO email notifications** before task deadlines:
1. **24 hours before deadline** ⏰
2. **5 hours before deadline** 🚨

## 🔧 **How It Works**

### Automatic Scheduling
- ✅ Command runs **every hour** automatically
- ✅ Checks for tasks with deadlines approaching
- ✅ Sends emails to task owners
- ✅ Prevents duplicate notifications

### Notification Timing
- **First Notification**: 24 hours before deadline
- **Second Notification**: 5 hours before deadline
- Only sends to tasks with status: **Pending** or **Unpaid**
- Skips tasks already marked as **Paid**

## 📋 **Step 1: Configure Email Settings**

### Option A: Gmail (Recommended for Testing)

1. **Update `.env` file:**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

2. **Get Gmail App Password:**
   - Go to Google Account → Security
   - Enable 2-Step Verification
   - Go to App Passwords
   - Generate password for "Mail"
   - Use that password in `.env`

### Option B: Mailtrap (For Testing - Free)

1. **Sign up at**: https://mailtrap.io (free account)
2. **Get credentials** from inbox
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

### Option C: Other SMTP Services

**SendGrid, Mailgun, AWS SES, etc.**
- Use their SMTP settings
- Update `.env` with their credentials

## 🧪 **Step 2: Test Email Configuration**

### Test 1: Check Email Settings
```bash
php artisan tinker
```
Then run:
```php
Mail::raw('Test email', function($message) {
    $message->to('your-email@example.com')
            ->subject('Test Email');
});
```

### Test 2: Test Notification Command
```bash
# Run the command manually
php artisan tasks:check-deadlines
```

This will:
- Check for tasks with deadlines in 24h and 5h
- Send emails if any found
- Show results in console

## ⚙️ **Step 3: Enable Automatic Scheduling**

### For Local Development (Windows):
```bash
# Run this command in a separate terminal (keeps running)
php artisan schedule:work
```

### For Production Server:
Add to crontab (runs every minute):
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

Or use Task Scheduler on Windows:
1. Open Task Scheduler
2. Create Basic Task
3. Trigger: Daily (or when computer starts)
4. Action: Start a program
5. Program: `php`
6. Arguments: `artisan schedule:work`
7. Start in: `D:\PHP2\htdocs\obadia\freelance-manager`

## 📧 **Step 4: Create Test Task**

1. **Create a task** with:
   - Deadline set to **24 hours from now** (to test 24h notification)
   - Status: **Pending** or **Unpaid**
   - Make sure deadline is in the future

2. **Wait for next hour** (or run command manually):
```bash
php artisan tasks:check-deadlines
```

3. **Check your email** - you should receive notification!

## 🎯 **What You'll Receive**

### Email Content Includes:
- ⏰ Task deadline reminder
- 📋 Full task details (description, employer, pages, amount)
- ⏱️ Time remaining (24h or 5h)
- 🔗 Link to view/edit task
- 📊 Current task status

### Email Design:
- Professional HTML email
- Color-coded alerts (yellow for 24h, red for 5h)
- Mobile-responsive
- Clear call-to-action button

## 🔄 **How Notifications Work**

1. **Every hour**, system checks:
   - Tasks with deadlines in **24 hours** (±30 minutes)
   - Tasks with deadlines in **5 hours** (±30 minutes)

2. **For each matching task:**
   - Checks if notification already sent (prevents duplicates)
   - Sends email to task owner
   - Marks notification as sent

3. **You receive:**
   - First email: 24 hours before deadline
   - Second email: 5 hours before deadline

## ✅ **Verification Checklist**

- [ ] Email settings configured in `.env`
- [ ] Test email sent successfully
- [ ] Command `php artisan tasks:check-deadlines` works
- [ ] Created test task with deadline 24h from now
- [ ] Received 24h notification email
- [ ] Created test task with deadline 5h from now
- [ ] Received 5h notification email
- [ ] Scheduled task running (`php artisan schedule:work`)

## 🚨 **Troubleshooting**

### Emails Not Sending?
1. Check `.env` email settings
2. Verify SMTP credentials
3. Check spam folder
4. Run command manually: `php artisan tasks:check-deadlines`
5. Check Laravel logs: `storage/logs/laravel.log`

### Command Not Running Automatically?
1. Make sure `php artisan schedule:work` is running
2. Check if scheduler is enabled
3. Verify cron job (production) or Task Scheduler (Windows)

### Notifications Sent Twice?
- System prevents duplicates automatically
- Each notification only sent once per task
- Check `notification_24h_sent` and `notification_5h_sent` flags

## 📝 **Quick Start Commands**

```bash
# Test email configuration
php artisan tinker
# Then: Mail::raw('Test', fn($m) => $m->to('your@email.com')->subject('Test'));

# Test notification command
php artisan tasks:check-deadlines

# Start scheduler (local development)
php artisan schedule:work

# Clear config cache
php artisan config:clear
```

---

## 🎉 **You're All Set!**

Once email is configured, you'll automatically receive:
- ✅ **24-hour reminder** before deadline
- ✅ **5-hour reminder** before deadline

**No manual work needed - it's fully automatic!** 🚀

