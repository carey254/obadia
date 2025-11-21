# 🎉 OBADIA - Quick Reference Guide

## ✅ **Everything is Working!**

---

## 🚀 **Quick Start**

### **Start the Application:**
```bash
php artisan serve
```
**Then visit:** http://127.0.0.1:8000

### **Start Email Notifications:**
**Double-click:** `start-scheduler.bat`

**Or run:**
```bash
php artisan schedule:work
```

---

## 📧 **Email Notifications**

**Configured Email:** carenjeruto477@gmail.com

**How it works:**
- ✅ Checks deadlines every hour
- ✅ Sends email 24 hours before deadline
- ✅ Sends email 5 hours before deadline
- ✅ Emails sent to your registered account email

**Status:** ✅ Configured and ready!

---

## 🎯 **Key Features**

### ✅ **Task Management**
- Create tasks with deadlines
- Track status: Pending, Unpaid, Paid
- Filter by employer, status, date
- Search functionality
- Bulk operations (mark paid, delete, etc.)
- Export to CSV

### ✅ **Dashboard**
- All-time income, expenses, balance
- Pending payments tracking
- Monthly breakdown
- Quick stats (This Week, This Month)
- Employer analytics
- Income history protection (preserves totals even if tasks deleted)

### ✅ **Financial Tracking**
- Track expenses by category
- Budget management
- Monthly financial reports
- Export financial data to CSV

### ✅ **Email Notifications**
- Automatic deadline reminders
- 24h and 5h notifications
- Sent to registered email

---

## 📋 **Common Tasks**

### **Add a New Task:**
1. Go to: Tasks → Create Task
2. Fill in details (employer, description, pages, rate, deadline)
3. Set status (Pending/Unpaid/Paid)
4. Save

### **View Dashboard:**
- Go to: Dashboard
- See all-time totals and monthly breakdown
- View quick stats

### **Export Data:**
- Tasks: Tasks page → "Export CSV" button
- Financial Report: Available in dashboard

### **Search Tasks:**
- Use search box on Tasks page
- Search by: task description, employer, notes

### **Bulk Actions:**
- Select tasks with checkboxes
- Choose action: Mark Paid, Mark Unpaid, Mark Pending, Delete
- Click "Apply"

---

## 🔧 **Configuration Files**

### **Email Settings** (`.env`):
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=carenjeruto477@gmail.com
MAIL_PASSWORD="your-app-password"
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="carenjeruto477@gmail.com"
MAIL_FROM_NAME="OBADIA"
```

### **Database:**
- Using: SQLite
- Location: `database/database.sqlite`

---

## 📁 **Important Files**

- **Start Scheduler:** `start-scheduler.bat` (Windows)
- **Email Setup Guide:** `EMAIL_ONLY_SETUP.md`
- **Gmail Config:** `GMAIL_CONFIGURED.md`
- **Testing Guide:** `TESTING_CHECKLIST.md`

---

## 🎯 **Tips**

1. **Always start scheduler** for email notifications
2. **Mark tasks as "Paid"** when payment received (preserves in income history)
3. **Use search** to quickly find tasks
4. **Export data** regularly for backups
5. **Check dashboard** for financial overview

---

## 🆘 **Quick Troubleshooting**

### **Email not working?**
- Check Gmail App Password is correct (16 characters)
- Verify scheduler is running
- Check spam folder

### **Tasks not showing?**
- Check date filters
- Try "Show All Tasks" button
- Use search to find specific tasks

### **Server not starting?**
- Make sure you're in `freelance-manager` directory
- Check port 8000 is available
- Try: `php artisan serve --port=8001`

---

## 🎉 **You're All Set!**

**Everything is working well!** Enjoy managing your freelance tasks and finances with OBADIA! 🚀

---

**Last Updated:** November 2025  
**Status:** ✅ All Systems Operational

