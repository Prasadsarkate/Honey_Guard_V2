<div align="center">

# 🛡️ HoneyGuard V2

### Deception-Based Intrusion Detection & Threat Intelligence System

[![Python](https://img.shields.io/badge/Python-3.9+-3776AB?style=for-the-badge&logo=python&logoColor=white)](https://python.org)
[![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![License](https://img.shields.io/badge/License-MIT-22c55e?style=for-the-badge)](LICENSE)
[![Stars](https://img.shields.io/github/stars/Prasadsarkate/Honey_Guard_V2?style=for-the-badge&color=f59e0b)](https://github.com/Prasadsarkate/Honey_Guard_V2/stargazers)

<br/>

**HoneyGuard** is an advanced deception-based cybersecurity tool that plants realistic decoy files (honeyfiles), monitors them for unauthorized access in real-time, deploys network traps, and pushes multi-channel alerts through a live SOC dashboard — designed to detect, deceive, and document attackers before they reach real assets.

<br/>

[🚀 Quick Start](#-quick-start) •
[📸 Screenshots](#-screenshots) •
[🏗️ Architecture](#️-architecture) •
[⚙️ Configuration](#️-configuration) •
[🌐 Dashboard Deployment](#-dashboard-deployment) •
[🤝 Contributing](#-contributing)

<br/>

</div>

---

## 📸 Screenshots

<div align="center">

| SOC Dashboard — Real-time Threat Analytics | Login — Secure Admin Access |
|:---:|:---:|
| ![Dashboard](screenshot/dashboard1.png) | ![Login](screenshot/loginpage.png) |

| Dashboard — Alert Detail & Metrics | Backend — Python Agent CLI |
|:---:|:---:|
| ![Analytics](screenshot/dashboard2.png) | ![Backend](screenshot/backend.png) |

</div>

---

## ✨ Key Features

### 🎯 Deception Engine
- **Honeyfile Generation** — Creates realistic decoy files (`passwords.txt`, `secret_keys.pem`, `bank_accounts.xlsx`, `admin_portal.html`)
- **Auto-Rotation** — Scheduled rotation (hourly/daily/weekly) with versioning to evade attacker fingerprinting
- **HTML Canary Tokens** — Embeds invisible tracking pixels in HTML honeyfiles that phone home when opened in a browser

### 🔍 Real-Time Monitoring
- **File System Watcher** — Detects create, modify, delete, and move events using Watchdog
- **Access-Time Polling** — Catches read/open operations via `atime` tracking that standard FS events miss
- **Forensic Collection** — Captures timestamp, username, hostname, PID, local IP, and active network connections on every event

### 🕸️ Network Traps
- **Fake HTTP Admin Portal** — A decoy login page on port 8080 that captures attacker credentials
- **Credential Capture** — Logs submitted usernames/passwords from POST requests with attacker IP
- **Port Scan Detection** — Alerts on any connection attempt to the trap port

### 📡 Multi-Channel Alerting
- **Telegram Bot** — Instant push notifications to your phone
- **Discord Webhook** — Team channel alerts
- **Slack Webhook** — Enterprise workspace integration
- **SIEM Webhook** — Generic HTTP POST for Splunk/ELK/Wazuh
- **Remote Dashboard** — Async push to hosted PHP SOC dashboard with retry & exponential backoff

### 📊 SOC Dashboard (Web)
- **Live Threat Analytics** — Chart.js visualizations: threats over time, security score, top attacked files, alert level breakdown
- **Alert Management** — Searchable, filterable, paginated alert table with detail modals
- **RBAC** — Role-based access (admin, analyst, viewer) with bcrypt password hashing
- **API Key Management** — Generate & manage API keys for Python agent authentication
- **Audit Trail** — Full logging of login, logout, and admin actions

### 🔒 Security Built-In
- Bcrypt password hashing (cost 12)
- CSRF protection on all forms
- Prepared statements (SQL injection prevention)
- XSS protection via `htmlspecialchars()`
- Secure session configuration (httponly, secure, strict mode)
- AES (Fernet) encrypted log storage option
- Environment variable-driven secrets management

---

## 🏗️ Architecture

```
┌──────────────────────────────────────────────────────────────────────┐
│                     HONEYGUARD SYSTEM ARCHITECTURE                   │
├──────────────────────────────────────────────────────────────────────┤
│                                                                      │
│  ┌─────────────────── Python Agent (Local) ───────────────────┐     │
│  │                                                             │     │
│  │   main.py                                                   │     │
│  │     ├── file_generator.py ── Generate & Rotate Honeyfiles   │     │
│  │     ├── monitor.py ───────── Watchdog + Atime Watcher       │     │
│  │     ├── network_trap.py ──── Fake HTTP Server (:8080)       │     │
│  │     └── forensics.py ─────── Collect System Forensics       │     │
│  │                    │                                         │     │
│  │              alert_manager.py                                │     │
│  │           ┌────┬────┬────┬────┐                              │     │
│  │           │    │    │    │    │                               │     │
│  │          TG  Discord Slack SIEM  ──→ api_push.py             │     │
│  │                                        │                     │     │
│  └────────────────────────────────────────│─────────────────────┘     │
│                                           │                          │
│                                    HTTPS POST                        │
│                                    (async queue)                     │
│                                           │                          │
│  ┌──────────────── PHP Dashboard (Hosted) ┤────────────────────┐     │
│  │                                        ▼                    │     │
│  │   api/ingest.php  ←── Receives Alerts ── API Key Auth       │     │
│  │   api/stats.php   ←── Dashboard Stats                       │     │
│  │   api/canary.php  ←── Canary Token Callbacks                │     │
│  │                                                             │     │
│  │   dashboard.php   ←── Chart.js Analytics                    │     │
│  │   alerts.php      ←── Alert Table + Filters                 │     │
│  │   auth.php        ←── RBAC + Sessions + CSRF                │     │
│  │                                                             │     │
│  │                    ┌──────────┐                              │     │
│  │                    │  MySQL   │  6 Tables                    │     │
│  │                    │ Database │  (users, alerts, sessions,   │     │
│  │                    └──────────┘   api_keys, audit, honeyfiles│     │
│  └─────────────────────────────────────────────────────────────┘     │
│                                                                      │
└──────────────────────────────────────────────────────────────────────┘
```

---

## 📁 Project Structure

```
HoneyGuard/
├── main.py                      # 🚀 Entry point — starts all subsystems
├── setup.py                     # Package configuration
├── requirements.txt             # Python dependencies
├── database.sql                 # MySQL schema (6 tables)
├── DEPLOYMENT.md                # Step-by-step hosting guide
├── LICENSE                      # MIT License
│
├── config/
│   ├── settings.yaml            # Paths, rotation, remote dashboard config
│   ├── alerts.yaml              # Alert channel settings (TG, Discord, Slack)
│   └── secrets.json             # 🔒 Encryption keys (gitignored)
│
├── src/
│   ├── core/
│   │   ├── monitor.py           # Watchdog + atime-based file monitoring
│   │   ├── file_generator.py    # Honeyfile creation & rotation
│   │   ├── alert_manager.py     # Central alert dispatch hub
│   │   ├── api_push.py          # Async remote dashboard push (retry + queue)
│   │   ├── network_trap.py      # Fake HTTP admin portal trap
│   │   └── forensics.py         # System forensic data collection
│   │
│   ├── plugins/
│   │   ├── telegram_alert.py    # Telegram Bot API integration
│   │   ├── discord_alert.py     # Discord webhook integration
│   │   ├── slack_alert.py       # Slack webhook integration
│   │   ├── siem_webhook.py      # Generic SIEM/HTTP webhook
│   │   └── aws_s3_honeyfile.py  # AWS S3 honeyfile stub
│   │
│   ├── utils/
│   │   ├── logger.py            # Rich console + JSONL file logging
│   │   ├── encryption.py        # AES (Fernet) log encryption
│   │   └── geoip.py             # IP geolocation utility
│   │
│   ├── cli/
│   │   └── cli.py               # CLI interface (--gen, --rotate, --monitor)
│   │
│   └── web_ui/
│       └── app.py               # Flask + Socket.IO local dashboard
│
├── web/                         # 🌐 PHP SOC Dashboard (hosted)
│   ├── dashboard.php            # Main analytics view
│   ├── alerts.php               # Alert listing page
│   ├── login.php                # Authentication page
│   ├── register.php             # User registration
│   ├── settings.php             # API keys & password management
│   ├── auth.php                 # Auth system (bcrypt, RBAC, CSRF)
│   ├── db.php                   # PDO database singleton
│   ├── config.php               # 🔒 DB credentials (gitignored)
│   ├── config.example.php       # Template for config.php
│   ├── api/
│   │   ├── ingest.php           # Alert ingestion endpoint
│   │   ├── stats.php            # Dashboard statistics API
│   │   ├── alerts.php           # Paginated alerts API
│   │   ├── honeyfiles.php       # Honeyfile registry API
│   │   └── canary.php           # Canary token callback
│   └── assets/
│       ├── css/style.css
│       └── js/app.js, charts.js
│
├── honeyfiles/                  # 🍯 Deployed decoy files
├── logs/                        # 📋 Alert logs (JSONL format)
├── screenshot/                  # 📸 Dashboard screenshots
└── docs/                        # 📖 Documentation
```

---

## 🚀 Quick Start

### Prerequisites

- **Python 3.9+**
- **Git**
- (Optional) MySQL 8.0+ for the web dashboard

### 1️⃣ Clone the Repository

```bash
git clone https://github.com/Prasadsarkate/Honey_Guard_V2.git
cd Honey_Guard_V2
```

### 2️⃣ Set Up Virtual Environment

```bash
python3 -m venv .venv
source .venv/bin/activate     # Linux/macOS
# .venv\Scripts\activate      # Windows
pip install --upgrade pip
pip install -r requirements.txt
```

### 3️⃣ Configure Monitored Paths

Edit `config/settings.yaml`:
```yaml
honeyfiles:
  - passwords.txt
  - secret_keys.pem
  - bank_accounts.xlsx
  - db_admin_credentials.txt
  - admin_portal.html

paths:
  - ./honeyfiles/
  # Add your custom directories:
  # - /home/user/Documents/sensitive/
```

### 4️⃣ Start the Agent

```bash
python3 main.py
```

This will:
- ✅ Generate honeyfiles in configured directories
- ✅ Start the auto-rotation scheduler
- ✅ Launch the network trap (port 8080)
- ✅ Begin real-time file system monitoring

### 5️⃣ (Optional) Start Local Dashboard

```bash
python3 src/web_ui/app.py
```

Open [http://127.0.0.1:5000](http://127.0.0.1:5000) — set login credentials via environment variables:
```bash
export HG_ADMIN_EMAIL="your@email.com"
export HG_ADMIN_PASSWORD="your-secure-password"
export HG_SECRET_KEY="your-random-secret-key"
```

---

## ⚙️ Configuration

### Main Settings (`config/settings.yaml`)

| Setting | Description | Default |
|---|---|---|
| `honeyfiles` | List of decoy file names to generate | 5 files |
| `paths` | Directories to deploy honeyfiles and monitor | `./honeyfiles/` |
| `rotation.enabled` | Auto-rotate honeyfiles on schedule | `true` |
| `rotation.interval` | Rotation frequency: `hourly`, `daily`, `weekly` | `daily` |
| `rotation.keep_versions` | Number of old versions to retain | `3` |
| `logging.format` | Log format: `jsonl` or `text` | `jsonl` |
| `logging.encrypted` | Enable AES encryption for logs | `false` |
| `remote_dashboard.enabled` | Push alerts to hosted PHP dashboard | `false` |
| `remote_dashboard.url` | Remote ingest API URL | — |
| `remote_dashboard.api_key` | API key for authentication | — |

### Alert Channels (`config/alerts.yaml`)

```yaml
telegram:
  enabled: true
  bot_token: "YOUR_BOT_TOKEN"
  chat_id: "YOUR_CHAT_ID"

discord:
  enabled: true
  webhook_url: "https://discord.com/api/webhooks/..."

slack:
  enabled: true
  webhook_url: "https://hooks.slack.com/services/..."

webhook:
  enabled: false
  url: ""    # Splunk HEC, ELK, Wazuh, or any HTTP endpoint
```

---

## 🌐 Dashboard Deployment

The PHP SOC dashboard can be hosted on any PHP + MySQL hosting. See [DEPLOYMENT.md](DEPLOYMENT.md) for the full step-by-step guide.

### Quick Steps:

1. **Import Database** — Run `database.sql` in phpMyAdmin
2. **Upload Files** — Upload `web/` contents to your web root
3. **Configure** — Copy `web/config.example.php` → `web/config.php` and set your DB credentials
4. **Login** — Default: `admin@honeyguard.com` / `admin123` (**change immediately!**)
5. **Generate API Key** — In Settings, create an API key for the Python agent
6. **Connect Agent** — Run with `--push-url` and `--api-key` flags:

```bash
python3 main.py \
  --push-url https://your-domain.com/api/ingest.php \
  --api-key YOUR_API_KEY
```

---

## 🧪 CLI Usage

```bash
# Generate honeyfiles now
python3 -m src.cli.cli --gen

# Force one rotation cycle
python3 -m src.cli.cli --rotate

# Start monitoring (blocking)
python3 -m src.cli.cli --monitor

# Enable encrypted logging
python3 -m src.cli.cli --encrypt-logs --monitor
```

---

## 🔌 API Reference

### `POST /api/ingest.php` — Ingest Alerts

```bash
curl -X POST https://your-domain.com/api/ingest.php \
  -H "Content-Type: application/json" \
  -H "X-API-Key: YOUR_API_KEY" \
  -d '{
    "level": "ALERT",
    "action": "deleted",
    "file_name": "passwords.txt",
    "ip_address": "192.168.1.100",
    "message": "Honeyfile accessed by unauthorized user"
  }'
```

### `GET /api/stats.php` — Dashboard Statistics

| Parameter | Values | Description |
|---|---|---|
| `type` | `overview`, `timeline`, `top_files`, `top_ips`, `actions`, `levels` | Stat category |
| `date` | `YYYY-MM-DD` | Filter by specific date |
| `period` | `24h`, `7d`, `30d` | Timeline period |

### `GET /api/alerts.php` — Alert Listing

| Parameter | Description |
|---|---|
| `page` | Page number (default: 1) |
| `level` | Filter: `INFO`, `WARNING`, `ALERT`, `CRITICAL` |
| `search` | Full-text search |
| `date` | Filter by date |

---

## 🗄️ Database Schema

```sql
-- 6 Tables:
users           -- Admin accounts with bcrypt hashing & RBAC
alerts          -- All captured events from Python agent
user_sessions   -- Secure session management
api_keys        -- SHA-256 hashed API keys for agent auth
audit_log       -- Login/logout/admin action tracking
honeyfiles      -- Registry of active decoy files
```

---

## 🛠️ Tech Stack

| Component | Technology |
|---|---|
| **Monitoring Agent** | Python 3.9+ |
| **File Monitoring** | Watchdog + `os.stat()` polling |
| **Network Deception** | Raw socket HTTP server |
| **Logging** | Rich console + JSONL + optional AES |
| **Alert Channels** | Telegram, Discord, Slack, SIEM webhook |
| **Web Dashboard** | PHP 8.x + MySQL 8.0 |
| **Charts** | Chart.js 4.x |
| **Authentication** | bcrypt + session-based + API keys |
| **Scheduling** | `schedule` library + threading |
| **Encryption** | Fernet (AES-128-CBC) |

---

## 🗺️ Roadmap

- [x] Honeyfile generation & rotation
- [x] Real-time file system monitoring
- [x] Multi-channel alerting (Telegram, Discord, Slack)
- [x] Network trap (fake HTTP portal)
- [x] HTML canary tokens
- [x] Remote PHP SOC dashboard
- [x] RBAC & API key authentication
- [ ] SIEM integration (Splunk/ELK/Wazuh)
- [ ] Advanced ML anomaly detection
- [ ] Docker containerization
- [ ] Cloud provider hooks (AWS, Azure, GCP)
- [ ] Windows Event Log monitoring
- [ ] Email alert channel

---

## 🤝 Contributing

Contributions are welcome! Here's how:

1. **Fork** the repository
2. **Create** a feature branch (`git checkout -b feature/your-feature`)
3. **Commit** with clear messages (`git commit -m "Add: new feature description"`)
4. **Push** to your fork (`git push origin feature/your-feature`)
5. **Open** a Pull Request

---

## 📄 License

This project is licensed under the **MIT License** — see [LICENSE](LICENSE) for details.

---

## 👤 Author

**Prasad Sarkate**
- GitHub: [@Prasadsarkate](https://github.com/Prasadsarkate)

---

<div align="center">

⭐ **If this project helped you, please give it a star!** ⭐

<br/>

*Built with ❤️ for the cybersecurity community*

</div>
