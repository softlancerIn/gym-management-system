# Zym - Premium Gym Management System

![Gym App Logo](https://raw.githubusercontent.com/softlancerIn/gym-management-system/main/public/assets/images/admin_login_bg.png)

**Zym** is a high-performance, modern Gym Management System built with Laravel 11. It features a stunning, cinematic glassmorphic interface designed for high-end fitness centers that prioritize both aesthetics and functional efficiency.

## 🚀 Key Features

### 💎 Cinematic Admin Dashboard
- **Real-time Analytics**: Monitor daily revenue, active vs. expired members, and today's attendance at a glance.
- **Glassmorphic UI**: A futuristic design language using semi-transparent surfaces and vibrant accents.
- **Recent activity**: Quick view of latest payments and member check-ins.

### 👥 Member Management
- **Manual & Self-Admission**: admins can add members manually, or members can register themselves via a public QR code.
- **Profile Management**: Complete tracking of member details, profile photos, and subscription history.
- **Subscription Engine**: Manage multiple membership plans with automated expiry tracking.

### ⌚ Attendance & Access Control
- **Punch-In Only Policy**: Optimized for gyms with physical exit buttons; simplifies tracking to entry timestamps only.
- **Daily Attendance Hub**: A dedicated dashboard to monitor real-time gym occupancy.
- **Manual Overrides**: Admins can manually log entries if the automated system is bypassed.

### 🔔 Advanced Notification System
- **Template Engine**: Pre-built templates for Birthdays, Expiry Alerts, and Motivation.
- **Dynamic Personalization**: Support for tokens like `{name}`, `{plan}`, and `{expiry_date}`.
- **Condition Targeting**: Broadcast messages to specific groups (e.g., members expiring in 3 days, today's birthdays).
- **In-App & Push (FCM)**: Notifications delivered to the member's personalized inbox.

### 📜 Financials
- **Payment Tracking**: Full history of all transactions with search and filter capabilities.
- **Revenue Insights**: Daily and lifetime revenue metrics.

## 🛠️ Technology Stack
- **Framework**: [Laravel 11](https://laravel.com)
- **Database**: MySQL
- **Frontend**: Vanilla JS, Glassmorphic CSS, FontAwesome 6
- **QR Engine**: SimpleSoftwareIO QR Code
- **Icons**: Lucide & FontAwesome

## 📦 Installation

1. **Clone the repository**:
   ```bash
   git clone https://github.com/softlancerIn/gym-management-system.git
   cd gym-management-system
   ```

2. **Install dependencies**:
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Environment Setup**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database Migration & Seeding**:
   ```bash
   php artisan migrate --seed
   # Optionally run scalability seeders for testing
   php artisan db:seed --class=ScalabilitySeeder
   ```

5. **Start the server**:
   ```bash
   php artisan serve
   ```

## 🔗 Project Links
- **GitHub Repository**: [softlancerIn/gym-management-system](https://github.com/softlancerIn/gym-management-system.git)

---
Developed with ❤️ by the **Zym Team**.
