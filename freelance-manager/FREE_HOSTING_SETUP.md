# 🆓 FREE Hosting Setup - Step by Step

## 🎯 **Best FREE Option: Render (Recommended)**

**Why Render?**
- ✅ 100% FREE tier
- ✅ PostgreSQL database included (FREE)
- ✅ Cron jobs supported
- ✅ Easy deployment
- ✅ Works with your domain
- ✅ Perfect for Laravel

---

## 📋 **Step-by-Step: Deploy to Render (FREE)**

### **Step 1: Prepare Your Code**

Make sure your code is on GitHub:

```bash
# If not already on GitHub:
git init
git add .
git commit -m "Initial commit"
git remote add origin https://github.com/yourusername/obadia.git
git push -u origin main
```

### **Step 2: Sign Up at Render**

1. Go to: https://render.com
2. Click "Get Started for Free"
3. Sign up with GitHub (easiest)
4. Authorize Render to access your repositories

### **Step 3: Create PostgreSQL Database (FREE)**

1. In Render dashboard, click **"New +"**
2. Select **"PostgreSQL"**
3. Name it: `obadia-db`
4. Region: Choose closest to you
5. PostgreSQL Version: 15 (or latest)
6. Click **"Create Database"**
7. **Save the connection details!** (you'll need them)

### **Step 4: Create Web Service**

1. Click **"New +"** → **"Web Service"**
2. Connect your GitHub repository
3. Select your `obadia` repository
4. Configure:

**Basic Settings:**
- **Name:** `obadia-freelance-manager`
- **Region:** Same as database
- **Branch:** `main` (or your branch)
- **Root Directory:** `freelance-manager` (if repo is in subfolder)

**Build & Deploy:**
- **Environment:** `PHP`
- **Build Command:**
  ```bash
  cd freelance-manager && composer install --no-dev --optimize-autoloader && php artisan key:generate --force
  ```
- **Start Command:**
  ```bash
  cd freelance-manager && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=$PORT
  ```

### **Step 5: Add Environment Variables**

Click **"Environment"** tab and add:

```env
APP_NAME=OBADIA
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-app-name.onrender.com

# Database (from Step 3)
DB_CONNECTION=pgsql
DB_HOST=your-render-db-host
DB_PORT=5432
DB_DATABASE=your-db-name
DB_USERNAME=your-db-user
DB_PASSWORD=your-db-password

# Generate new key (or use existing)
APP_KEY=base64:your-key-here

# Email (Gmail)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=carenjeruto477@gmail.com
MAIL_PASSWORD=your-gmail-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=carenjeruto477@gmail.com
MAIL_FROM_NAME=OBADIA
```

**Important:**
- Get database credentials from Step 3
- Use your Gmail app password
- Generate new `APP_KEY` if needed: `php artisan key:generate`

### **Step 6: Deploy**

1. Click **"Create Web Service"**
2. Wait 5-10 minutes for first deployment
3. Your app will be live at: `https://your-app-name.onrender.com`

### **Step 7: Run Migrations**

After first deployment, go to **"Shell"** tab and run:

```bash
php artisan migrate
php artisan db:seed  # If you have seeders
```

### **Step 8: Set Up Cron Job (Scheduler)**

1. Click **"New +"** → **"Cron Job"**
2. Name: `obadia-scheduler`
3. Schedule: `* * * * *` (every minute, or `0 * * * *` for hourly)
4. Command:
   ```bash
   cd freelance-manager && php artisan schedule:run
   ```
5. Click **"Create Cron Job"**

**Note:** For hourly, use: `0 * * * *`

### **Step 9: Add Your Domain**

1. Go to your Web Service → **"Settings"** → **"Custom Domain"**
2. Enter your domain: `yourdomain.com`
3. Render will provide DNS records:
   - **CNAME:** `@` → `your-app-name.onrender.com`
   - **CNAME:** `www` → `your-app-name.onrender.com`
4. Add these records in your domain registrar's DNS settings
5. Wait 24-48 hours for DNS propagation
6. Render will automatically provision SSL certificate

---

## 🎯 **Alternative: Vercel + Supabase (Also FREE)**

### **Why This Option?**
- ✅ Better performance
- ✅ Faster deployments
- ✅ Global CDN
- ✅ 100% FREE

### **Setup:**

**1. Deploy to Vercel:**
1. Go to: https://vercel.com
2. Sign up with GitHub
3. Import your repository
4. Framework: Laravel
5. Deploy!

**2. Set Up Supabase Database:**
1. Go to: https://supabase.com
2. Create free account
3. Create new project
4. Copy connection string
5. Add to Vercel environment variables

**3. Configure:**
- Update `.env` with Supabase credentials
- Use external cron service (cron-job.org - FREE) for scheduler

**4. Add Domain:**
- Vercel Dashboard → Settings → Domains
- Add your domain
- Follow DNS instructions

---

## 💰 **Cost Comparison**

| Service | Monthly Cost | Database | Cron Jobs | Performance |
|---------|-------------|----------|-----------|-------------|
| **Render** | **$0** | ✅ FREE | ✅ Included | Good |
| **Vercel + Supabase** | **$0** | ✅ FREE | ⚠️ External | **Excellent** |
| **Railway** | **$0-3** | ✅ FREE | ✅ Included | Good |

---

## ✅ **After Deployment Checklist**

- [ ] App is accessible
- [ ] Database migrations run successfully
- [ ] Can login/register
- [ ] Can create tasks
- [ ] Email notifications work
- [ ] Domain is connected
- [ ] SSL certificate active (HTTPS)
- [ ] Cron job running

---

## 🆘 **Troubleshooting**

### **App won't start:**
- Check build/start commands
- Verify environment variables
- Check logs in Render dashboard

### **Database connection error:**
- Verify database credentials
- Check database is running
- Ensure `DB_CONNECTION=pgsql`

### **Domain not working:**
- Wait 24-48 hours for DNS
- Verify DNS records are correct
- Check domain in Render settings

### **Cron job not running:**
- Verify schedule syntax
- Check cron job is active
- View logs in Render dashboard

---

## 🎉 **You're Done!**

**Your app is now:**
- ✅ Hosted for FREE
- ✅ Using your domain
- ✅ With HTTPS (SSL)
- ✅ Database included
- ✅ Cron jobs working
- ✅ Email notifications active

**Total Cost: $0/month!** 🎉

---

**Need help? Check Render docs: https://render.com/docs**

