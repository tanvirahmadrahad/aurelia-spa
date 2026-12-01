<div align="center">

# 🌿 AURA — Luxury Spa & Wellness Sanctuary

**An oasis of pure tranquility dedicated to holistic mental, physical, and cellular rejuvenation — built with Laravel 12 and Tailwind CSS v4 in 100% English.**

[![PHP Version](https://img.shields.io/badge/PHP-8.2%20%7C%208.3%20%7C%208.5-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Laravel Framework](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-v4.0-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![Vite Bundler](https://img.shields.io/badge/Vite-8.x-646CFF?style=for-the-badge&logo=vite&logoColor=white)](https://vitejs.dev)
[![PHPUnit Tests](https://img.shields.io/badge/Tests-18%20Passed%20(63%20assertions)-38ef7d?style=for-the-badge&logo=githubactions&logoColor=white)](https://phpunit.de)
[![License](https://img.shields.io/badge/License-MIT-e2ff38?style=for-the-badge&logo=open-source-initiative&logoColor=black)](LICENSE)

<br>

<p align="center">
  <a href="#-key-features">Key Features</a> •
  <a href="#-tech-stack">Tech Stack</a> •
  <a href="#-quick-start">Quick Start</a> •
  <a href="#-route-directory">Route Directory</a> •
  <a href="#-testing">Testing</a>
</p>

</div>

---

## 🌟 Overview

**AURA Luxury Spa & Wellness Sanctuary** is an elite digital platform for luxury wellness and holistic rejuvenation. Featuring internationally certified master therapists, online multi-step ritual reservations, instant digital appointment passes with simulated optical barcodes, self-service tracking, an interactive diagnostic wellness quiz, and a dedicated Front Desk Reception portal for concierge operations.

---

## ⚡ Key Features

### 🌿 1. Multi-Step Interactive Ritual Reservation
* **Treatment Catalog**: 12+ signature rituals across 5 categories (Swedish massage, hot stone therapy, 24K gold hydra-glow facials, Himalayan pink salt scrubs, couples retreats).
* **Master Therapists**: Profiles showcasing years of experience, holistic specialties, and certifications.
* **Date & Slot Selection**: 8 convenient daily appointment slots from 9:30 AM to 8:00 PM.
* **Aromatherapy & Pressure Customization**: Guests select personalized organic essential oils (Lavender, Eucalyptus, Sandalwood, Moroccan Rose, Lemongrass) and massage pressure intensity.
* **Real-time Cost Estimator**: Live dynamic sidebar updating durations, fees, and selections instantly.

### 🎫 2. Digital Appointment Pass & Barcode
* Generates an appointment pass with a unique reference code (e.g. `AURA-2026-9814`).
* Simulated optical scan barcode for expedited front desk check-in.
* One-click print-to-PDF functionality for mobile or paper records.

### 🔍 3. Self-Service Guest Booking Tracker (`/booking-lookup`)
* Look up appointment status (Pending, Confirmed, Completed, Cancelled) anytime using reference code or phone number.
* Easy self-service cancellation option with real-time status update.

### 🖥️ 4. Front Desk Concierge Management (`/reception`)
* **KPI Dashboard**: Real-time counters for Today's Bookings, Pending Reviews, Completed Sessions, and Gross Volume.
* **Filter Controls**: Instant filtering by status, practitioner, and date.
* **Instant Status Updates**: One-click approval, confirmation note logging, and completion marks.

### ✨ 5. Diagnostic Wellness Quiz ("Find Your Ritual")
* AJAX recommendation engine analyzing stress levels, physical goals, and ambience preferences to recommend tailored rituals.

### 💎 6. Sanctuary Memberships & Wellness Clubs
* **Silver Serenity**: BDT 4,999 / month (2 monthly rituals, complimentary sauna).
* **Golden Radiance**: BDT 8,999 / month (4 signature rituals, private Onsen lounge access).
* **Platinum Nirvana**: BDT 14,999 / month (Unlimited weekly therapies, VIP suite, priority booking).

---

## 🛠️ Tech Stack

* **Backend**: Laravel 12.x / PHP 8.5
* **Frontend UI**: Tailwind CSS v4.0, Vite 8.x, Blade Templates
* **Database**: SQLite (Zero configuration, high performance)
* **Testing**: PHPUnit Feature & Unit Test Suite (18 tests, 63 assertions)
* **Code Styling**: Laravel Pint

---

## 🚀 Quick Start

### 1. Install Dependencies:
```bash
composer install
npm install
```

### 2. Database Migration & English Seed Data:
```bash
php artisan migrate:fresh --seed
```

### 3. Build Frontend Assets:
```bash
npm run build
```

### 4. Launch Local Development Server:
```bash
php artisan serve
```
Open your browser and visit: **http://127.0.0.1:8000**

---

## 🗺️ Route Directory

| Method | URI | Route Name | Description |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | `home` | AURA Spa Homepage, Hero Banner, & Wellness Showcase |
| `POST` | `/recommend` | `recommend` | Interactive Wellness Quiz Recommendation API |
| `GET` | `/services` | `services.index` | Complete Treatment Rituals Catalog with Category Filters |
| `GET` | `/services/{slug}` | `services.show` | Individual Ritual Details, Benefits, and Aromatherapy Pairings |
| `GET` | `/booking` | `booking.index` | 5-Step Appointment Booking Wizard |
| `POST` | `/booking` | `booking.store` | Booking Submission & Digital Pass Generator |
| `GET` | `/booking/confirmation/{reference}` | `booking.confirmation` | Digital Appointment Pass & Barcode Slip |
| `GET` | `/booking-lookup` | `booking.lookup` | Self-Service Reservation Lookup by Code / Phone |
| `POST` | `/booking/{reference}/cancel` | `booking.cancel` | Guest Appointment Cancellation |
| `GET` | `/reception` | `reception.index` | Front Desk & Concierge Operations Dashboard |
| `POST` | `/reception/booking/{booking}/status` | `reception.status` | Update Booking Status & Concierge Notes |
| `POST` | `/inquiry` | `inquiry.store` | Contact Inquiries & Gift Voucher Requests |

---

## 🧪 Automated Testing

Run the automated PHPUnit suite:
```bash
php artisan test --compact
```
**Results:**
```
✓ Tests: 18 Passed (63 assertions)
✓ Execution Time: ~1.2s
```

---

<div align="center">
  <sub>AURA Luxury Spa & Wellness Sanctuary • All Rights Reserved © 2026</sub>
</div>
