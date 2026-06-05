# VulnTrack - Vulnerability & Bug Bounty Tracking Platform

VulnTrack is a secure web-based bug bounty tracking platform designed for ethical hackers (users) to report vulnerabilities and system administrators to review, track, and manage them. The platform implements a gamified scoring system where hackers earn points based on the severity of verified reports, which are displayed on a global leaderboard.

---

## 🚀 Key Features

### 💻 Hacker Portal
* **Dashboard / Terminal Access:** Secure registration and login for users.
* **Bug Reporting Form:** Submit vulnerabilities with details (Title, Category, Severity, Description, and Proof of Concept file).
* **Proof of Concept (PoC) Uploads:** Supports uploading image, pdf, zip, and text formats up to 5MB with filename obfuscation for security.
* **My Reports Terminal:** View past submissions, check verification statuses, and delete pending reports.
* **Global Leaderboard:** Standings ranking ethical hackers by their verification points.

### 🛡️ Admin Dashboard
* **Full CRUD Management:** View and manage all reported vulnerabilities.
* **Verification Console:** Update vulnerability status (Pending, Verified, Resolved, Rejected) and automatically reward points.
* **User Management:** View all registered users, monitor accumulated points, and ban/delete accounts (uses cascade delete to purge linked data).
* **Communication Logs:** View and delete public contact queries.

### 🔐 Security Integrations
* **SQL Injection Protection:** Uses PDO prepared statements for all database interactions.
* **XSS Mitigation:** Sanitizes output data using `htmlspecialchars()`.
* **CSRF Protection:** Generates and verifies cryptographic session tokens for state-changing forms.
* **Password Security:** Uses `bcrypt` encryption via PHP's `password_hash()` for user passwords.

---

## 🛠️ Technology Stack
* **Frontend:** HTML5, CSS3, Tailwind CSS (CDN-based styling), Cyberpunk theme aesthetics.
* **Backend:** PHP (Native Session Handlers & PDO).
* **Database:** MySQL.

---

## 📦 How to Set Up & Run

### A. Local Setup (XAMPP/Localhost)
1. **Clone the Repository:**
   Download the project and move the `VulnTrack` directory into your local server root directory (e.g. `C:/xampp/htdocs/`).
2. **Start Services:**
   Open XAMPP Control Panel and start **Apache** and **MySQL**.
3. **Database Configuration:**
   * Go to `http://localhost/phpmyadmin/`.
   * Create a new database named `vulntrack`.
   * Click **Import** -> select `database.sql` -> click **Go**.
4. **Configure Project:**
   Open `config.php` and make sure the localhost credentials are active:
   ```php
   $host = 'localhost';
   $dbname = 'vulntrack';
   $username = 'root';
   $password = ''; // Keep empty for default XAMPP
   ```
5. **Run the App:**
   Open `http://localhost/VulnTrack/` in your browser.
   * **Default Admin Account:**
     * **Username:** `admin`
     * **Password:** `password`

---

### B. Deployment Setup (InfinityFree / Live Hosting)
If you deploy this to a live web hosting service like InfinityFree, you must change some configurations:

1. **Create Database on Hosting:**
   * Log into your hosting control panel and open **MySQL Databases**.
   * Create a database named `vulntrack` (it will get prefixed, e.g., `if0_XXXXXX_vulntrack`).
2. **Import Schema:**
   * Open phpMyAdmin on your hosting service.
   * Import the `database.sql` file.
3. **Modify `config.php`:**
   Open your `config.php` file, comment out the localhost settings, and enter your live hosting credentials:
   ```php
   $host = 'your_mysql_hostname';      // E.g. sql206.infinityfree.com
   $dbname = 'your_database_name';     // E.g. if0_XXXXXX_vulntrack
   $username = 'your_mysql_username';  // E.g. if0_XXXXXX
   $password = 'your_hosting_password';// Your account password
   ```
4. **Upload Files:**
   * Upload all files (excluding Git files) directly to the **`htdocs`** folder of your hosting directory.
   * Ensure the `uploads/` directory exists and has writable permissions (chmod `777`).

---

## 📁 File Structure
```text
VulnTrack/
├── admin/
│   ├── dashboard.php         # Admin statistics
│   ├── footer.php            # Admin layout footer
│   ├── header.php            # Admin navigation and CSS definitions
│   ├── manage_reports.php    # Update status & reward points
│   ├── manage_users.php      # User table and deletion
│   └── manage_messages.php   # Contact signals panel
├── uploads/                  # Dir for uploaded PoC files
├── about.php                 # Platform introduction & Rules of Engagement
├── config.php                # Database PDO configuration & helper functions
├── contact.php               # Secure communication form
├── database.sql              # Database schema script
├── footer.php                # Site footer
├── header.php                # Primary navigation header
├── index.php                 # Main homepage landing
├── leaderboard.php           # User point rankings
├── login.php                 # Hacker/Admin authentication
├── logout.php                # Ends session
├── register.php              # Request new hacker access profile
└── README.md                 # Project documentation
```
