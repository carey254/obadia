# Email Configuration Guide for Task Deadline Notifications

## Current Status
The system is currently configured to use the **`log`** driver, which means emails are written to log files instead of being sent. This is fine for development/testing.

## How to Configure Real Email Sending

### Option 1: SMTP (Recommended - Works with Gmail, Outlook, etc.)

1. **Add these variables to your `.env` file:**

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

2. **For Gmail specifically:**
   - Enable 2-Step Verification
   - Generate an App Password: https://myaccount.google.com/apppasswords
   - Use the app password (not your regular password) in `MAIL_PASSWORD`

3. **For Outlook/Hotmail:**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp-mail.outlook.com
MAIL_PORT=587
MAIL_USERNAME=your-email@outlook.com
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
```

4. **For Custom SMTP Server:**
```env
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-server.com
MAIL_PORT=587
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
```

### Option 2: Mailgun

1. **Sign up at:** https://www.mailgun.com
2. **Add to `.env`:**
```env
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=your-domain.mailgun.org
MAILGUN_SECRET=your-mailgun-secret-key
MAILGUN_ENDPOINT=api.mailgun.net
MAIL_FROM_ADDRESS=noreply@your-domain.com
```

3. **Install Mailgun package:**
```bash
composer require symfony/mailgun-mailer symfony/http-client
```

### Option 3: Postmark

1. **Sign up at:** https://postmarkapp.com
2. **Add to `.env`:**
```env
MAIL_MAILER=postmark
POSTMARK_TOKEN=your-postmark-token
MAIL_FROM_ADDRESS=noreply@your-domain.com
```

3. **Install Postmark package:**
```bash
composer require symfony/postmark-mailer symfony/http-client
```

### Option 4: Amazon SES

1. **Set up AWS SES**
2. **Add to `.env`:**
```env
MAIL_MAILER=ses
AWS_ACCESS_KEY_ID=your-access-key
AWS_SECRET_ACCESS_KEY=your-secret-key
AWS_DEFAULT_REGION=us-east-1
MAIL_FROM_ADDRESS=noreply@your-domain.com
```

3. **Install AWS SDK:**
```bash
composer require aws/aws-sdk-php
```

## Testing Email Configuration

After configuring, test with:

```bash
php artisan tasks:check-deadlines
```

Or create a test task with a deadline and wait for the scheduled check.

## Viewing Logged Emails (Development)

If using `log` driver, check:
- `storage/logs/laravel.log` - All emails are logged here

## Important Notes

1. **For Production:** Always use a proper mail service (SMTP, Mailgun, Postmark, or SES)
2. **Rate Limits:** Be aware of email sending limits on your chosen service
3. **Spam:** Make sure your "From" address is verified/authenticated
4. **Scheduler:** Don't forget to set up the cron job for the scheduler:
   ```bash
   * * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
   ```

## Current Email Template

The system sends beautifully formatted HTML emails with:
- Task details (description, employer, pages, amount)
- Current status
- Deadline information
- Time remaining
- Link to view/edit the task

Emails are sent to the user's registered email address from their account.

