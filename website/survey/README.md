# Standalone AtelierDesk Survey Module

A completely independent, standalone survey and product feedback system for AtelierDesk.

---

## 📁 File Structure

```
survey/
├── db/
│   └── survey.sqlite            # Dedicated SQLite Database (auto-created)
├── manage/                      # Full Admin Management Portal
│   ├── dashboard.php            # Analytics Dashboard & KPI Metrics
│   ├── export.php               # Responses CSV Exporter
│   ├── header.php               # Shared Admin Navigation
│   ├── login.php                # Admin Login Page
│   ├── logout.php               # Session Logout Handler
│   ├── responses.php            # Submissions List & Inspector
│   └── settings.php             # Admin Password & System Info
├── db_helper.php                # PDO Database Connection & Analytics Logic
├── index.php                    # Public 7-Section Interactive Survey Form
├── submit.php                   # AJAX & POST Form Processor
└── README.md                    # Module Documentation
```

---

## 🔑 Default Admin Credentials

- **Login URL**: `/survey/manage/login.php`
- **Username**: `admin`
- **Password**: `123456789`

*(Password can be updated at any time in `/survey/manage/settings.php`)*

---

## 🌟 Survey Sections Covered

1. **Section 1: About Your Business** (Name, Country, Staff Count, Business Category)
2. **Section 2: Current Workflow** (Order management tools, Biggest challenge, Time-consuming tasks, Measurement loss history, Delivery tracking history, Payment methods)
3. **Section 3: Feature Validation & Ratings** (AtelierDesk feature showcase, 1–5 star ratings across 8 core modules, Exciting / Unnecessary / Missing features)
4. **Section 4: Ease of Use & Design** (App UX ratings, Confusing screens, Difficult elements)
5. **Section 5: Willingness to Use** (Adoption likelihood, Reasons if no, Switch triggers)
6. **Section 6: Pricing Validation** (Reasonable monthly price band selection, Value justification)
7. **Section 7: Early Access & Beta Testing** (Opt-in status, Email, Phone/WhatsApp, 20-min interview consent)
