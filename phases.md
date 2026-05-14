note: one very step security must be ensured, ( AES-256 Encryption | Encrypt sensitive fields (medical records) using Laravel encryption |
and | TLS 1.3 | Force HTTPS, HSTS headers |)
---

 Phase 1: Core Foundation  — MUST HAVE

| Priority | Module | Pages/Components | Key Features |
|----------|--------|------------------|--------------|
| **P0** | Authentication | Login, Register, Forgot Password, Reset Password | Email/phone login, role-based redirects |
| **P0** | User Management | Profile, Edit Profile, Change Password | Patient registration, next of kin fields |
| **P0** | Dashboard | Role-based dashboard (Patient/Staff/Admin) | Stats, quick actions, notifications summary |
| **P0** | Layout System | App layout, Navbar, Sidebar, Footer | Bootstrap 5 responsive |

**Deliverable:** Users can register, log in, and see role-specific dashboard.

---

 Phase 2: Patient Pre-Registration — CORE FEATURE

| Priority | Module | Pages/Components | Key Features |
|----------|--------|------------------|--------------|
| **P0** | Pre-Registration Form | Multi-step form (wizard) | Personal info, next of kin, medical history |
| **P0** | Form Validation | Client-side + Server-side | Required fields, phone/email format, age validation |

| **P1** | Pre-Reg List (Admin) | DataTable with filters | Search by name, date, facility, status |


**Deliverable:** Patients submit pre-registration; admin views submissions.

---

 Phase 3: Appointment Booking System 

| Priority | Module | Pages/Components | Key Features |
|----------|--------|------------------|--------------|
| **P0** | Appointment Request | Calendar picker, service selection | Date/time picker, specialty, facility |
| **P0** | Real-time Availability | Slot display | Show available slots based on facility capacity |
| **P1** | Appointment Management | My Appointments (Patient), All Appointments (Staff) | Cancel, reschedule, confirm |
| **P1** | Appointment Status | Status badges | Pending, Confirmed, Completed, Cancelled |
| **P2** | Waiting Time Estimator | Live calculation | Based on queue length and appointment type |

**Deliverable:** Patients book appointments; staff manage scheduling.

---

 Phase 4: Patient Portal & Medical Records 

| Priority | Module | Pages/Components | Key Features |
|----------|--------|------------------|--------------|
| **P0** | Medical Records View | Lab results, prescriptions, vaccination history | Read-only view of patient data |
| **P0** | Secure Login to Records | 2FA or PIN after main login | Extra layer for sensitive data |
| **P1** | Lab Results Upload (Staff) | File upload form | PDF/Image upload, encryption |
| **P1** | Prescription Management | CRUD for prescriptions | Medication name, dosage, instructions |
| **P2** | Vaccination Card | Digital vaccine record | Printable, shareable format |

**Deliverable:** Patients view their medical data; staff upload records.

---

Phase 5: Notification Subsystem 

| Priority | Module | Pages/Components | Key Features |
|----------|--------|------------------|--------------|
| **P0** | SMS Integration | Africa's Talking / Twilio API | Appointment reminders, confirmations |
| **P0** | Email Notifications | Laravel Mail | Pre-reg confirmation, reminders |
| **P1** | Notification History | Log table | View all sent notifications |
| **P1** | Reminder Scheduler | Cron job | Auto-send 24h before appointment |
| **P2** | Customizable Templates | Admin editable | SMS/Email message templates |

**Deliverable:** Automated SMS/email reminders for appointments.

---

Phase 6: Multilingual Support

| Priority | Module | Pages/Components | Key Features |
|----------|--------|------------------|--------------|
| **P0** | Language Switcher | Navbar dropdown | English / Kiswahili |
| **P0** | Translation Files | Laravel localization | All UI text in lang files |
| **P1** | Dynamic Content Translation | Database with locale | Educational content in both languages |
| **P2** | RTL Support | If needed for Arabic/Swahili script | Bootstrap RTL |

**Deliverable:** Full system in English and Kiswahili.

---

Phase 7: Patient Education Subsystem 

| Priority | Module | Pages/Components | Key Features |
|----------|--------|------------------|--------------|
| **P0** | Education Library | Article cards with categories | Diabetes, Hypertension, Maternity, Nutrition |
| **P0** | Content Management (Admin) | CRUD for articles | Title, body, images, language version |
| **P1** | Personalized Recommendations | Based on patient conditions | Show relevant articles on dashboard |
| **P2** | Video Embeds | YouTube/Vimeo integration | Educational videos in Kiswahili |

**Deliverable:** Patients access health education content.



Phase 8: Security & Compliance  — PARALLEL

| Priority | Module | Implementation |
|----------|--------|----------------|
| **P0** | AES-256 Encryption | Encrypt sensitive fields (medical records) using Laravel encryption |
| **P0** | TLS 1.3 | Force HTTPS, HSTS headers |
| **P0** | Role-Based Access Control (RBAC) | Gates/Policies for Patient, Staff, Admin |
| **P1** | Geo-Fencing (Tanzania only) | Middleware to check IP against Tanzania ranges |
| **P1** | Audit Logs | Log all access to medical records |
| **P2** | 2FA for Staff | Google Authenticator integration |

Deliverable: System passes basic security audit.



 Phase 9: Admin Panel 

| Priority | Module | Pages/Components |
|----------|--------|------------------|
| **P0** | User Management | List, edit, suspend, assign roles |
| **P0** | Facility Management | CRUD for healthcare facilities |
| **P0** | Service/Specialty Management | CRUD for appointment types |
| **P1** | Reports & Analytics | Charts: registrations, appointments, demographics |
| **P1** | System Settings | Configurable: SMS API keys, email settings, queue limits |
| **P2** | Backup Management | Database export |

**Deliverable:** Full admin control over system.



 Phase 10: PWA & Mobile Optimization 

| Priority | Module | Implementation |
|----------|--------|----------------|
| **P0** | Responsive Design | Bootstrap 5 ensures mobile-first |
| **P1** | Service Worker | Offline caching for static assets |
| P1 | Manifest.json | Install to home screen |
| P2 | Push Notifications | Web push for appointment reminders |

Deliverable: System works offline and installs as PWA.

 Suggested Database Tables (Core)


users
├── id, name, email, phone, password, role, is_active, last_login
├── patients (extends users)
│   └── dob, gender, region, next_of_kin_name, next_of_kin_phone
├── staff (extends users)
│   └── facility_id, staff_id, position

facilities
├── id, name, region, address, capacity, contact

appointments
├── id, patient_id, facility_id, service_type, preferred_date, status, queue_number

medical_records
├── id, patient_id, record_type (lab/prescription/vaccine), data (encrypted), uploaded_by

notifications
├── id, user_id, type (sms/email), subject, message, sent_at

educational_contents
├── id, title, body, category, language, image, video_url

audit_logs
├── id, user_id, action, ip_address, created_at
```
