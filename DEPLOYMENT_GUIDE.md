# DEPLOYMENT GUIDE

## 🚀 Production Deployment for SRMS

This guide provides step-by-step instructions for deploying the Student Registration Management System to production environments.

---

## 📋 PRE-DEPLOYMENT CHECKLIST

- [ ] All tests passing (`php artisan test`, `npm run test`)
- [ ] Environment variables configured
- [ ] Database migrations ready
- [ ] Sensitive data not in version control
- [ ] SSL certificates obtained
- [ ] Domain name configured
- [ ] Backup strategy in place
- [ ] Monitoring configured
- [ ] Team trained on deployment process

---

## 🏠 OPTION 1: VPS DEPLOYMENT (DigitalOcean, Linode, AWS EC2)

### Step 1: Server Setup

```bash
# SSH into your server
ssh root@your_server_ip

# Update system packages
apt update && apt upgrade -y

# Install required packages
apt install -y php8.2-fpm php8.2-cli php8.2-pgsql php8.2-redis \
  php8.2-xml php8.2-curl php8.2-mbstring php8.2-bcmath \
  postgresql postgresql-contrib redis-server nginx git curl wget
```

### Step 2: Create Application User

```bash
# Create non-root user for app
useradd -m -s /bin/bash appuser
usermod -aG sudo appuser

# Switch to app user
sudo -u appuser -s
```

### Step 3: Setup Application Directory

```bash
# Create app directory
mkdir -p /var/www/srms
cd /var/www/srms

# Clone repository
git clone https://github.com/your-org/srms.git .
cd srms-backend

# Install PHP dependencies
composer install --no-dev --optimize-autoloader

# Set permissions
chmod -R 755 storage bootstrap/cache
chmod -R 777 storage bootstrap/cache

# Copy environment file
cp .env.example .env
# Edit .env with production values
nano .env
```

### Step 4: Configure Environment (.env)

```bash
APP_NAME="SRMS"
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:generate_with_php_artisan_key_generate
APP_URL=https://your-domain.com

DB_CONNECTION=pgsql
DB_HOST=localhost
DB_PORT=5432
DB_DATABASE=srms_db
DB_USERNAME=srms_user
DB_PASSWORD=strong_password_here

CACHE_DRIVER=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=cookie

MAIL_DRIVER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=465
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS=noreply@srms.edu
```

### Step 5: Database Setup

```bash
# Switch to postgres user
sudo -u postgres psql

# Create database and user
CREATE DATABASE srms_db;
CREATE USER srms_user WITH PASSWORD 'strong_password_here';
ALTER ROLE srms_user SET client_encoding TO 'utf8mb4';
ALTER ROLE srms_user SET default_transaction_isolation TO 'read committed';
ALTER ROLE srms_user SET default_transaction_deferrable TO on;
ALTER ROLE srms_user SET default_time_zone TO 'UTC';
GRANT ALL PRIVILEGES ON DATABASE srms_db TO srms_user;
\q

# Run migrations
cd /var/www/srms/srms-backend
php artisan migrate --force
php artisan db:seed --class=Database\\Seeders\\DemoDataSeeder --force
```

### Step 6: Generate Application Key

```bash
php artisan key:generate
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Step 7: Configure Nginx

```bash
# Create Nginx config
sudo nano /etc/nginx/sites-available/srms

# Add this configuration:
```

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name your-domain.com www.your-domain.com;
    
    # Redirect HTTP to HTTPS
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name your-domain.com www.your-domain.com;

    ssl_certificate /etc/letsencrypt/live/your-domain.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/your-domain.com/privkey.pem;

    # Security headers
    add_header Strict-Transport-Security "max-age=31536000" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;

    # Gzip compression
    gzip on;
    gzip_types text/plain text/css application/json application/javascript;
    gzip_vary on;
    gzip_min_length 1000;

    root /var/www/srms/srms-frontend/dist;
    index index.html;

    # Frontend routes
    location / {
        try_files $uri $uri/ /index.html;
    }

    # API proxy
    location /api {
        proxy_pass http://127.0.0.1:9000;
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection 'upgrade';
        proxy_set_header Host $host;
        proxy_cache_bypass $http_upgrade;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
    }

    # Static assets caching
    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg|woff|woff2)$ {
        expires 365d;
        add_header Cache-Control "public, immutable";
    }

    # Deny access to sensitive files
    location ~ /\. {
        deny all;
    }

    location ~ /\.env {
        deny all;
    }
}
```

```bash
# Enable the site
sudo ln -s /etc/nginx/sites-available/srms /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

### Step 8: Setup PHP-FPM

```bash
# Create PHP-FPM pool configuration
sudo nano /etc/php/8.2/fpm/pool.d/www.conf

# Ensure these settings:
# listen = /run/php/php8.2-fpm.sock
# user = www-data
# group = www-data

sudo systemctl restart php8.2-fpm
```

### Step 9: Setup SSL Certificate (Let's Encrypt)

```bash
# Install Certbot
apt install -y certbot python3-certbot-nginx

# Obtain certificate
certbot certonly --nginx -d your-domain.com -d www.your-domain.com

# Auto-renewal (should be automatic, verify:)
systemctl status certbot.timer
```

### Step 10: Setup Supervisor for Queue Workers

```bash
# Install Supervisor
apt install -y supervisor

# Create queue worker config
sudo nano /etc/supervisor/conf.d/srms-worker.conf
```

```ini
[program:srms-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/srms/srms-backend/artisan queue:work redis --sleep=3 --tries=3 --timeout=90
autostart=true
autorestart=true
numprocs=4
redirect_stderr=true
stdout_logfile=/var/log/srms-worker.log
user=www-data
```

```bash
# Restart supervisor
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start srms-worker:*
```

### Step 11: Frontend Build & Deployment

```bash
# On local machine or CI/CD
cd srms-frontend
npm install
npm run build

# Upload dist folder to server or:
# Configure Git hooks for automatic deployment
# Or use CI/CD pipeline (GitHub Actions, GitLab CI)

# Copy to server location
scp -r dist/* user@server:/var/www/srms/srms-frontend/dist/
```

### Step 12: Cron Jobs Setup

```bash
# Edit crontab
sudo crontab -e

# Add maintenance tasks:
0 2 * * * cd /var/www/srms/srms-backend && php artisan schedule:run >> /dev/null 2>&1
0 */4 * * * cd /var/www/srms/srms-backend && php artisan backup:clean
```

---

## 🚀 OPTION 2: RAILWAY DEPLOYMENT (One-Click)

### Step 1: Connect Repository

```bash
# Install Railway CLI
npm install -g @railway/cli

# Login
railway login

# Initialize project
railway init

# Link to project
railway link
```

### Step 2: Configure Services

```yaml
# railway.json configuration
{
  "services": [
    {
      "name": "backend",
      "build": "srms-backend",
      "runtime": "php",
      "startCommand": "php artisan serve"
    },
    {
      "name": "frontend", 
      "build": "srms-frontend",
      "runtime": "node",
      "buildCommand": "npm install && npm run build",
      "startCommand": "npm run preview"
    }
  ]
}
```

### Step 3: Deploy

```bash
railway up
```

---

## 🚀 OPTION 3: VERCEL + HEROKU

### Frontend (Vercel)

```bash
# Install Vercel CLI
npm install -g vercel

# Deploy
vercel
```

### Backend (Heroku)

```bash
# Install Heroku CLI and login
npm install -g heroku
heroku login

# Create app
heroku create srms-api

# Add database addon
heroku addons:create heroku-postgresql:hobby-dev

# Deploy
git push heroku main

# Run migrations
heroku run php artisan migrate
```

---

## 📊 POST-DEPLOYMENT

### Monitoring Setup

```bash
# Install monitoring agent (New Relic)
pecl install newrelic

# Configure email notifications
# Setup uptime monitoring (Pingdom)
# Configure error tracking (Sentry)
```

### Backup Strategy

```bash
# Automated daily backup
0 3 * * * pg_dump srms_db | gzip > /backups/srms_$(date +\%Y\%m\%d).sql.gz
# Upload to S3
aws s3 cp /backups/srms_*.sql.gz s3://your-bucket/backups/
```

### Health Checks

```bash
# Add monitoring endpoint
GET /api/health/status

# Configure health check in your monitoring tool
# Alert if status != 'healthy'
```

### Performance Monitoring

```bash
# View Laravel logs
tail -f /var/www/srms/srms-backend/storage/logs/laravel.log

# Check queue status
php artisan queue:failed
php artisan queue:work --tries=3

# Database query log
php artisan tinker
# >>> DB::enableQueryLog();
```

---

## 🔐 SECURITY HARDENING

### Server Security

```bash
# Configure firewall
ufw allow 22/tcp
ufw allow 80/tcp
ufw allow 443/tcp
ufw enable

# Fail2Ban (DDoS protection)
apt install fail2ban
systemctl enable fail2ban
systemctl start fail2ban

# SSH hardening
sudo nano /etc/ssh/sshd_config
# Set: PermitRootLogin no
# Set: PasswordAuthentication no
# Set: PubkeyAuthentication yes
sudo systemctl restart ssh
```

### Application Security

- [ ] Run `php artisan tinker` and test input validation
- [ ] Test authentication with invalid tokens
- [ ] Verify CORS headers with curl
- [ ] Check sensitive files are not accessible
- [ ] Test rate limiting (hammer endpoint with many requests)

---

## 🧪 TESTING DEPLOYMENT

```bash
# Test API endpoints
curl https://your-domain.com/api/health/status
curl -X POST https://your-domain.com/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@demo.edu","password":"Admin@1234"}'

# Test frontend
curl https://your-domain.com | head -20

# Check SSL certificate
openssl s_client -connect your-domain.com:443
```

---

## 🆘 TROUBLESHOOTING

### Database Connection Issues
```bash
psql -U srms_user -d srms_db -c "SELECT 1"
```

### Permission Errors
```bash
sudo chown -R www-data:www-data /var/www/srms
chmod -R 755 /var/www/srms
chmod -R 777 /var/www/srms/storage
```

### Nginx Configuration
```bash
sudo nginx -t
sudo systemctl reload nginx
```

### PHP-FPM Issues
```bash
sudo systemctl status php8.2-fpm
tail -f /var/log/php8.2-fpm.log
```

---

## 📈 SCALING CONSIDERATIONS

### Horizontal Scaling
- Multiple app servers behind load balancer
- Separate database server
- Redis cluster for caching

### Database Optimization
- Connection pooling (PgBouncer)
- Read replicas
- Partitioning for large tables

### Content Delivery
- CloudFlare or AWS CloudFront CDN
- S3 for static assets

---

**Deployment Complete! 🎉**

For issues, check logs at `/var/log/srms-*.log`
