# Amor Eterno - PM2 Configuration
# Process management for production deployment

# Application configuration
apps:
  - name: 'amor-eterno'
    script: 'server.js'
    instances: 1
    autorestart: true
    watch: false
    max_memory_restart: '1G'
    env:
      NODE_ENV: 'production'
      PORT: 3000
      DB_HOST: 'localhost'
      DB_NAME: 'amor_eterno'
      DB_USER: 'amor_user'
      DB_PASS: 'amor_password'
    env_production:
      NODE_ENV: 'production'
      PORT: 80
      DB_HOST: 'localhost'
      DB_NAME: 'amor_eterno'
      DB_USER: 'amor_user'
      DB_PASS: 'amor_password'

# Deployment configuration
deploy:
  production:
    user: 'node'
    host: 'your-server.com'
    ref: 'origin/main'
    repo: 'git@github.com:your-username/amor-eterno.git'
    path: '/var/www/amor-eterno'
    'pre-deploy-local': |
      echo 'Deploying Amor Eterno to production...'
    'post-deploy': |
      npm install --production
      pm2 reload ecosystem.config.js --env production
      pm2 save
    'pre-setup': |
      sudo apt-get update
      sudo apt-get install -y nginx mysql-server php8.1-fpm

# Nginx configuration for PM2
nginx:
  production:
    server:
      listen: 80
      server_name: 'amor-eterno.com'
      location /:
        proxy_pass: 'http://localhost:3000'
        proxy_http_version: 1.1
        proxy_set_header Upgrade $http_upgrade
        proxy_set_header Connection 'upgrade'
        proxy_set_header Host $host
        proxy_set_header X-Real-IP $remote_addr
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for
        proxy_set_header X-Forwarded-Proto $scheme
        proxy_cache_bypass $http_upgrade
      location /static/:
        alias: '/var/www/amor-eterno/static/'
        expires: 1y
        add_header Cache-Control "public, immutable"
      location /uploads/:
        alias: '/var/www/amor-eterno/uploads/'
        expires: 30d
        add_header Cache-Control "public"
    upstream:
      app:
        servers:
          'localhost:3000'

# Monitoring
monitoring:
  - name: 'amor-eterno-monitor'
    script: 'monitor.js'
    instances: 1
    autorestart: true
    watch: false
    env:
      MONITOR_URL: 'http://localhost:3000'
      ALERT_EMAIL: 'admin@amor-eterno.com'