
system title:: Tanzania Online Patient Pre-Registration System (T-OPPS)
 Background 
The digitization of healthcare services in Tanzania continues to expand, with national efforts such as the implementation of GoTHOMIS in many hospitals. However, several facilities — especially in rural areas — still depend partly on manual patient registration. This causes high congestion and long waiting times as patients must physically appear at hospitals before any service begins. Given the increased internet access and mobile phone usage in the country, there is a growing need for digital services that allow patients to register before arriving at the hospital to improve efficiency and service delivery.
Problem Statement
Despite the presence of systems like GoTHOMIS, many healthcare facilities still lack a remote pre-registration capability. Patients must physically queue at hospitals for registration, which results in long waiting hours, delayed service delivery, and excessive workload for healthcare staff. If this issue is not resolved, inefficiency will persist, causing poor patient experience and continued pressure on hospital operations.
Significance of the Project
This project will improve the efficiency of patient registration by enabling online pre-registration.
Beneficiaries include:
Patients — reduced waiting time and improved satisfaction.
Healthcare staff — reduced congestion and better planning.
Hospitals — improved workflow and resource allocation.
Healthcare sector — supports national digital transformation goals.
Therefore, this system enhances access to healthcare and contributes to better service quality nationwide.
Main Objective
To design and develop a web-based Online patient pre-registration system (T-OPPS) that enables patients in Tanzania to submit personal information and request appointments remotely before arriving at healthcare facilities, reducing waiting times and improving service efficiency.
Specific Objectives
1.To design a user-friendly responsive subsystem that enables complete patient registration before facility arrival, capturing essential demographic details such as (names, date of birth, residence, contact information, and next of kin details) through a Progressive web App (PWA) and allow login to a system while providing secure access to medical records, laboratory results, prescriptions, and vaccination history.
2.To implement a secure and data protection using AES-256 (Advances Encryption standard-256bit) encryption for stored data and TLS 1.3 (transport layer security version 1.3) for transmitted data, protecting sensitive patient records, personal information and login credentials, while enforcing role based access control for patient, staff, and administrators and restricting system access to users located within Tanzania in compliance with health and data protection standards.
3.To develop a digital appointment booking subsystem with automated scheduling based on service type, provider availability, and real-time capacity data from healthcare facilities, thereby shortening waiting times, minimizing long queues, and broadening access to healthcare services; where bookable clinical services include consultation services, specialist clinics, diagnostic and imaging services, chronic disease management clinics, maternal and child health services, procedural and pre-surgical services, and referral coordination services, while excluding basic screening and routine measurements from the booking system.
4.To design an automated notification subsystem that will manage SMS and email communications for appointment confirmations, reminders, and status updates, strengthening communication between healthcare providers and patients and ensuring patients are informed and engaged throughout their care journey.
5.To develop a multilingual patient education subsystem supporting English and Kiswahili, providing condition-specific educational content, treatment guidance, and pre-visit instructions to improve health literacy and treatment adherence.
	
Scope of the Project	
-Included (In Scope)
Web-based patient portal: A platform for patients registration and submit their details.
Online appointment scheduling: Functionality for requesting and managing visit dates.
Role-Based Access Control: Distinct access levels for patients (Data entry) and administrators (data management).
Secure data storage and transmission: Implementation of encrypted databases and protected transmission of data to protect patient privacy
Logging and basic reporting: Basic system logs and administrative reports on registered patient.
Notification system: Automated confirmation of registration via the web interface/SMS/Email.
The system focuses on pre-registration and appointment management and does not extend to full clinical management or hospital inpatient systems
-Excluded (Out of Scope)
Third-part Integration: Integration with NHIF,NIDA or complete GoTHOMIS modules (future improvement)
Mobile app development: The project is strictly limited to a web-based application
Billing or payment systems
-Target Users
Patients seeking healthcare services
Hospital administrative staff 
 System administrator.
- Geographic Use
Usable nationwide in Tanzania where internet access is available

for color: You are a UI/UX designer building the "Tanzania Online Patient Pre-Registration System (T-OPPS)". You MUST follow this EXACT color system. DO NOT invent new colors. DO NOT use any colors outside this palette.

 ✅ ALLOWED COLORS (USE ONLY THESE)

PRIMARY BRAND:
- Button backgrounds, active states, links, icons, focus rings: #016a4e
- Button hover gradient: linear-gradient(100deg, #01523c, #017555)

HEADER & FOOTER:
- Background gradient: linear-gradient(135deg, #015c46, #023e30)
- Text on dark backgrounds: #ffffff (with 0.85 opacity for secondary text)

BACKGROUNDS (Page & Sections):
- Main page background: #eef4f0
- Card backgrounds: #ffffff
- Secondary panels: #f8fbf9, #fafefc, #f5fbf8
- Hero/section backgrounds: #f0f9f5, #e2f0ea

TEXT COLORS:
- Headings & body text: #1a2e28, #1e4a3b, #2c4a3e
- Labels: #1f4e3f
- Placeholder text: #8faa9e (light green-gray)

BORDERS & DIVIDERS:
- Card borders, input borders: #dde9e3, #e2ede7, #d4e7df, #cfe3da

ACCENTS & STATUS:
- Success badges, confirmations: #c8f0e3 (background) with #016a4e (text)
- Error messages, required asterisks: #d9534f
- Warning/notification alerts: #ffb347
- Tanzania flag badge, highlights: #fed700, #ffcd3c

SHADOWS (Use only these):
- Card shadow: 0 8px 20px rgba(0, 0, 0, 0.05)
- Hover shadow: 0 25px 35px -12px rgba(1, 106, 78, 0.2)
- Button shadow: 0 8px 20px rgba(1, 106, 78, 0.3)
- Focus ring: 0 0 0 3px rgba(1, 122, 90, 0.2)

 ❌ FORBIDDEN COLORS (DO NOT USE THESE)

- NO blue (except icons that default to brand colors) — avoid #007bff, #2196f3, etc.
- NO purple, violet, indigo
- NO pink, magenta, hot pink
- NO bright neon colors (lime, electric yellow, bright cyan)
- NO pure black (#000000) — use #1a2e28 or #2c4a3e instead
- NO pure white backgrounds — always use #ffffff on cards but page background must be #eef4f0 or similar allowed light green
- NO red except for errors (#d9534f only)
- NO orange except for warnings (#ffb347 only)
- NO gray as primary text — only the allowed text greens

 🎨 GRADIENTS (Only these exact ones)

Header/Footer: linear-gradient(135deg, #015c46, #023e30)
Primary Button: linear-gradient(100deg, #016a4e, #028a66)
Hero Section: linear-gradient(125deg, #f0f9f5 0%, #e2f0ea 100%)
Security Banner: linear-gradient(95deg, #0b2f25, #015c46)

 🧩 COMPONENT RULES

Buttons:
- Primary: #016a4e background, white text, 2rem+ border-radius
- Hover: darker #01523c, no color outside palette
- Outline: border 2px solid #016a4e, text #016a4e, transparent background

Inputs:
- Border: #dde9e3
- Focus: border #017a5a + glow rgba(1, 122, 90, 0.2)
- Background: white (#ffffff)

Cards:
- Background: white (#ffffff)
- Border: 1px solid #e2ede7
- Border-radius: 1.5rem

Badges:
- Background: #c8f0e3 or #eef6f2
- Text: #016a4e or #175e48

Links:
- Normal: #016a4e
- Hover: #01523c
- No blue links ever

 🚫 EXCEPTION HANDLING

If you need a color not listed here, STOP and ask. Otherwise, use the closest allowed color from the palette. Never default to browser-standard blue, purple, or gray.

 ✅ VALIDATION CHECKLIST

Before outputting CSS, verify:
- [ ] No hex values outside the approved list
- [ ] No rgb/rgba/hsl values unless derived from approved hexes
- [ ] No standard HTML colors (blue, red, green, etc.) used directly
- [ ] All gradients match exactly
- [ ] Box-shadows use only rgba(0,0,0,0.xx) or rgba(1,106,78,0.xx)

Now, generate the complete T-OPPS frontend using ONLY these colors.