# non-oops-auth
Non OOPs authentication system in php only router like node style.

---

### Example of **.ENV**

```env
############################################
# Application
############################################
APP_NAME="MyApp"
APP_ENV=local
APP_KEY=base64:GENERATE_THIS_KEY
APP_DEBUG=true
APP_URL=http://localhost

############################################
# Database (SQLite3 – DEFAULT)
############################################
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database.sqlite

# Optional (not used by SQLite but kept for compatibility)
DB_HOST=127.0.0.1
DB_PORT=3306
DB_USERNAME=null
DB_PASSWORD=null

############################################
# Authentication / Security
############################################
JWT_SECRET=change_this_secret
JWT_TTL=3600

SESSION_DRIVER=file
SESSION_LIFETIME=120

############################################
# Cache
############################################
CACHE_DRIVER=file

############################################
# Queue / Jobs
############################################
QUEUE_CONNECTION=sync

############################################
# Redis
############################################
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

############################################
# Mail
############################################
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_email_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your_email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"

############################################
# File Storage
############################################
FILESYSTEM_DISK=local

############################################
# AWS / S3 (Optional)
############################################
AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=ap-south-1
AWS_BUCKET=

############################################
# Logging
############################################
LOG_CHANNEL=stack
LOG_LEVEL=debug

############################################
# API / Frontend
############################################
API_RATE_LIMIT=60
FRONTEND_URL=http://localhost:5173
```

---
