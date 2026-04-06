# FOCUS Kenya - Sales Management System

![Laravel](https://img.shields.io/badge/Laravel-11.50.0-red.svg)
![PHP](https://img.shields.io/badge/PHP-8.5.3-blue.svg)
![MySQL](https://img.shields.io/badge/MySQL-8.0.45-orange.svg)
![License](https://img.shields.io/badge/License-MIT-green.svg)

##  Overview

**FOCUS Kenya** is a comprehensive sales management system designed for selling TATUA merchandise (t-shirts, hoodies, caps, mugs) and Bookstalls (Christian books, Bibles, devotionals) across 135+ Kenyan campuses.

## Key Features

### 7 User Roles
| Role | Description |
|------|-------------|
|  **Student** | Self-registration, student prices, partial payments |
|  **Associate** | Self-registration, associate prices, 100% payment |
|  **STEM** | Approves 50% deliveries, manages pickups |
|  **CMF** | Same as STEM |
|  **TATUA Staff** | Manages TATUA merchandise stock |
|  **Bookstalls Staff** | Manages Bookstalls stock |
|  **Admin** | Full system access |

###  Core Features
-  **One Global Stock** across both locations
-  **Lipa Mdogo Mdogo** (Partial Payments with 50% Rule)
-  **M-Pesa Integration** (STK Push)
-  **Real-time Stock Updates**
-  **Product Image Upload** with Auto-resize**
-  **Email & Database Notifications**
-  **Excel/PDF Reports Export**
-  **135+ Campuses** across 7 Regions

## Tech Stack

| Component | Technology | Version |
|-----------|------------|---------|
| Backend Framework | Laravel | 11.50.0 |
| PHP | PHP | 8.5.3 |
| Database | MySQL | 8.0.45 |
| Roles/Permissions | Spatie Permission | 6.25.0 |
| Payment Gateway | M-Pesa API | 1.0.8 |
| Image Processing | Intervention Image | 3.11.7 |
| Reporting | Laravel Excel, DOMPDF | 3.1.68 |
| Frontend | Tailwind CSS / Bootstrap 5 | - |

## Database Schema
13 Tables
├── regions
├── campuses (135+ records)
├── users
├── campus_assignments
├── product_categories
├── products
├── product_prices
├── product_stock
├── orders
├── order_items
├── payments
├── stock_movements
└── low_stock_alerts


##  Installation

```bash
# Clone the repository
git clone https://github.com/Merciedanu/focus_ke.git

# Navigate to project
cd focus_ke

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env file
# DB_DATABASE=focus_kenya
# DB_USERNAME=root
# DB_PASSWORD=

# Run migrations
php artisan migrate

# Run seeders
php artisan db:seed

# Create storage link
php artisan storage:link

# Start development server
php artisan serve

 Test Credentials
Role	Email	Password
Admin	admin@focuskenya.com	password123
Student	student@focuskenya.com	password123
Associate	associate@focuskenya.com	password123
STEM	stem@focuskenya.com	password123
CMF	cmf@focuskenya.com	password123
TATUA Staff	tatua@focuskenya.com	password123
Bookstalls Staff	bookstalls@focuskenya.com	password123
Project Structure
text



focus_ke/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   ├── Student/
│   │   │   ├── Associate/
│   │   │   ├── Stem/
│   │   │   ├── Cmf/
│   │   │   ├── TatuaStaff/
│   │   │   └── BookstallsStaff/
│   │   └── Middleware/
│   ├── Models/
│   └── Helpers/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── resources/
│   └── views/
├── routes/
├── public/
└── storage/


 Business Rules
Two Physical Locations: TATUA (merchandise) and Bookstalls (books)

One Global Stock: Each product has ONE stock number across both locations

Student Payments: Partial payments allowed anytime

50% Rule: Students receive items only after paying 50% + STEM/CMF approval

Associate Payments: 100% payment required before delivery

Real-time Updates: Stock changes reflect instantly for all users

Campuses by Region
Region	Number of Campuses
Nairobi	30
Central	25
Rift Valley	35
Western	20
Eastern	18
Coast	15
Nyanza	18
Total	159+
Contributing
Contributions are welcome! Please feel free to submit a Pull Request.

License
This project is licensed under the MIT License.

Contact
Email: info@focuskenya.org

Website: https://focuskenya.org

GitHub: Merciedanu/focus_ke

Built for FOCUS Kenya

text

### Step 7: Create LICENSE File

**LICENSE** (MIT License)
```markdown
MIT License

Copyright (c) 2026 FOCUS Kenya

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
