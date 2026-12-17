# Citizen Complaint and Public Service Accountability System (CCPS Rwanda)

## XAMPP Setup Instructions
1. Extract `citizen-complaint-system/` into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Import `database/database.sql`.
5. Visit `http://localhost/citizen-complaint-system/`.

## Demonstration Accounts (All passwords: `Password@123`)
- **Admin:** `admin@ccps.gov.rw`
- **Officer (RTDA):** `officer.infra@ccps.gov.rw`
- **Officer (WASAC):** `officer.wasac@ccps.gov.rw`
- **Citizen:** `jean.k@example.rw`

## Public Tracking Test
Visit **Track Complaint** and enter: `CMP-2026-000001`


# PROJECT: Mobile Citizen Complaint and Public Service Accountability System

Act as a senior mobile application developer, Flutter engineer, PHP backend developer, database architect, UI/UX designer, and cybersecurity specialist.

I want you to develop a complete, professional, functional Android mobile application for my BTech capstone project.

## 1. PROJECT TITLE

Citizen Complaint and Public Service Accountability System.

IMPORTANT:
The original project concept includes blockchain technology, but I DO NOT want blockchain implemented in this version.

Develop the complete mobile application using conventional database technology. Blockchain may be considered for a future version.

## 2. PROJECT PURPOSE

The application should enable citizens in Rwanda to report problems related to public service delivery through their smartphones.

Citizens should be able to submit complaints, attach photographs, provide locations, track complaint progress, receive notifications, and communicate with responsible officers.

Government officers should be able to review complaints, investigate reported problems, update complaint statuses, and provide resolutions.

System administrators should manage users, government institutions, departments, complaint categories, officers, and system activities.

The main purpose is to improve transparency, accountability, communication, and efficiency in public service complaint management.

## 3. TECHNOLOGY STACK

### Mobile frontend
- Flutter.
- Dart.
- Material Design 3.
- Google Fonts.
- Font Awesome Flutter icons.
- Google Maps or OpenStreetMap integration where appropriate.
- Image Picker for evidence uploads.
- Geolocator for GPS coordinates.
- Flutter Secure Storage for sensitive local credentials.

### Backend
- PHP 8+.
- MySQL database.
- RESTful API.
- JSON responses.
- PHP PDO.
- Session/token-based secure API authentication.

### Development tools
- Android Studio.
- VS Code.
- XAMPP.
- phpMyAdmin.
- Git and GitHub.

IMPORTANT:
- Flutter must be used for the mobile application.
- PHP and MySQL must be used for backend services.
- Do not use blockchain.
- Do not use Solidity or smart contracts.
- Do not use Node.js as the backend.
- The application must communicate with PHP through REST APIs.

## 4. USER ROLES

The system must support three main roles.

### A. CITIZEN

Citizens should be able to:

1. Register an account.
2. Log in securely.
3. View a personalized dashboard.
4. Submit a new complaint.
5. Select a complaint category.
6. Enter complaint title and description.
7. Upload photographs and documents.
8. Capture GPS location.
9. Select the affected public institution.
10. Receive a unique complaint reference number.
11. Track submitted complaints.
12. View complaint history.
13. Receive notifications.
14. View officer responses.
15. Reopen complaints with an explanation when necessary.
16. Rate complaint handling.
17. Update their profile.
18. Change their password.
19. Log out securely.

### B. GOVERNMENT OFFICER

Officers should have a dedicated dashboard.

Features:

1. Secure officer login.
2. View assigned complaints.
3. Review complaint details.
4. View uploaded photographs and documents.
5. View complaint locations.
6. Accept or reject complaints with explanations.
7. Investigate complaints.
8. Update complaint statuses.
9. Write responses to citizens.
10. Upload resolution evidence.
11. Mark complaints as resolved.
12. View complaint history.
13. Monitor pending and overdue complaints.
14. Receive notifications about assignments.

Officers must only access complaints assigned to them or explicitly authorized for their department.

### C. SYSTEM ADMINISTRATOR

Administrators should be able to:

1. Manage citizens.
2. Register and manage officers.
3. Manage institutions.
4. Manage departments.
5. Manage complaint categories.
6. Assign officers to departments.
7. Monitor all complaints.
8. View complaint statistics.
9. Monitor overdue complaints.
10. Generate reports.
11. View system activity logs.
12. Manage user permissions.

The administrator interface may be implemented as a responsive PHP web dashboard accessible through a browser. Citizens and officers must have mobile application interfaces.

## 5. MOBILE APPLICATION SCREENS

Develop the following screens.

### Authentication
- Splash screen.
- Welcome screen.
- Login screen.
- Citizen registration screen.
- Forgot password screen.

### Citizen screens
- Citizen dashboard.
- Submit complaint.
- Complaint categories.
- Evidence upload.
- Location selection.
- My complaints.
- Complaint details.
- Complaint tracking timeline.
- Notifications.
- Profile.
- Settings.
- Feedback and rating.

### Officer screens
- Officer dashboard.
- Assigned complaints.
- Complaint details.
- Investigation form.
- Update complaint status.
- Submit response.
- Upload resolution evidence.
- Officer profile.
- Notifications.

## 6. CITIZEN DASHBOARD

Create a modern dashboard displaying:

- Total complaints.
- Pending complaints.
- Complaints under investigation.
- Resolved complaints.

Include:
- Welcome message.
- User profile image or initials.
- Quick Submit Complaint button.
- Recent complaints.
- Complaint status indicators.
- Notification icon.
- Bottom navigation bar.

## 7. COMPLAINT SUBMISSION

Create a professional complaint submission form.

Fields:

- Complaint title.
- Complaint category.
- Description.
- Institution.
- Location.
- GPS coordinates.
- Photograph or document attachment.

The user should be able to:
- Capture photographs using the camera.
- Select images from the gallery.
- Automatically capture their current location.
- Review their complaint before submitting.

Generate unique complaint references in this format:

CMP-2026-000001

The year should be dynamic.

After submission, display a confirmation screen containing the reference number.

## 8. COMPLAINT CATEGORIES

Include:

- Infrastructure and Roads.
- Water Supply.
- Electricity Services.
- Healthcare Services.
- Education Services.
- Local Administration.
- Environmental Management.
- Corruption and Misconduct.
- Public Transportation.
- Other Public Services.

Administrators must be able to manage categories.

## 9. COMPLAINT STATUS MANAGEMENT

Use these statuses:

- Submitted.
- Under Review.
- Assigned.
- Under Investigation.
- Resolved.
- Closed.
- Rejected.
- Reopened.
- Escalated.

Every status update must be saved with:
- Previous status.
- New status.
- Officer ID.
- Date and time.
- Explanation.

Citizens should see the entire complaint timeline.

Do not overwrite or delete previous complaint history.

## 10. OFFICER DASHBOARD

Create a modern mobile dashboard displaying:

- Assigned complaints.
- Pending complaints.
- Under investigation.
- Resolved complaints.
- Overdue complaints.

Include a complaint list with search and filtering.

Officers should be able to open each complaint and:
- Read its description.
- View evidence.
- View location.
- Record investigation findings.
- Update status.
- Respond to citizens.
- Upload resolution evidence.

## 11. ADMINISTRATION WEB DASHBOARD

Create a separate responsive PHP web dashboard for administrators.

Include:

- Overview statistics.
- Citizens management.
- Officers management.
- Institutions management.
- Departments management.
- Complaint categories management.
- Complaints monitoring.
- Department performance.
- Complaint analytics.
- Reports.
- Audit logs.

Use Chart.js for data visualization.

## 12. BACKEND AND DATABASE

Create a MySQL database named:

citizen_complaint_system

Create these tables:

1. users
2. institutions
3. departments
4. categories
5. complaints
6. complaint_evidence
7. complaint_assignments
8. complaint_updates
9. notifications
10. feedback
11. audit_logs

Use proper relationships, foreign keys, indexes, and constraints.

Create secure PHP REST API endpoints for:

- Registration.
- Login.
- Logout.
- User profile.
- Complaint submission.
- Complaint listing.
- Complaint details.
- Complaint tracking.
- Evidence uploads.
- Complaint assignment.
- Complaint status updates.
- Notifications.
- Feedback.
- Reports.

All APIs must validate requests and return consistent JSON responses.

Generate a complete database.sql file.

## 13. NOTIFICATION SYSTEM

Implement notifications for:

Citizens:
- Complaint successfully submitted.
- Complaint reviewed.
- Complaint assigned.
- Investigation started.
- Officer response received.
- Complaint resolved.
- Complaint rejected.
- Complaint reopened.

Officers:
- New complaint assignment.
- Complaint escalation.
- Important administrative notifications.

Use Firebase Cloud Messaging for push notifications if feasible. Also implement database-based in-app notifications.

## 14. UI/UX DESIGN

Create a premium, professional government-service mobile application.

Design inspiration:
- Modern digital government platforms.
- Professional banking applications.
- Enterprise mobile management systems.

Color palette:
- Primary: Deep navy blue (#102A43).
- Secondary: White (#FFFFFF).
- Accent: Green (#16A34A).
- Background: Light grey (#F5F7FA).

Design requirements:
- Material Design 3.
- Modern cards.
- Clean typography.
- Rounded corners.
- Professional icons.
- Smooth navigation.
- Consistent spacing.
- Loading indicators.
- Empty states.
- Error handling.
- Success notifications.
- Responsive layouts.

The application must look like a real production mobile application, not a basic student prototype.

Support English initially and structure the application so Kinyarwanda can be added later.

## 15. SECURITY

Implement:

- Secure password hashing.
- Token-based API authentication.
- Role-based authorization.
- Secure file uploads.
- Input validation.
- SQL injection protection.
- XSS protection on the administration dashboard.
- CSRF protection where applicable.
- Secure API communication using HTTPS in production.
- Secure storage of authentication tokens.
- Protection against unauthorized complaint access.
- Audit logging.

Protect citizens' personal information and comply with relevant Rwandan data protection requirements.

## 16. PROJECT STRUCTURE

Organize the project into two main folders:

citizen-complaint-system/
│
├── mobile_app/
│   ├── lib/
│   │   ├── main.dart
│   │   ├── models/
│   │   ├── screens/
│   │   │   ├── auth/
│   │   │   ├── citizen/
│   │   │   └── officer/
│   │   ├── widgets/
│   │   ├── services/
│   │   ├── providers/
│   │   ├── utils/
│   │   └── config/
│   └── pubspec.yaml
│
├── backend/
│   ├── config/
│   ├── api/
│   ├── controllers/
│   ├── models/
│   ├── middleware/
│   ├── uploads/
│   └── database/
│       └── database.sql
│
└── admin_dashboard/
    ├── admin/
    ├── assets/
    ├── includes/
    └── index.php

You may improve the structure when necessary.

## 17. DEVELOPMENT PROCESS

Build the project in the following phases:

Phase 1: Project architecture and database design.

Phase 2: PHP backend and REST API development.

Phase 3: Flutter authentication and registration.

Phase 4: Citizen mobile dashboard.

Phase 5: Complaint submission and evidence uploads.

Phase 6: Complaint tracking and notifications.

Phase 7: Officer mobile dashboard.

Phase 8: PHP administrator dashboard.

Phase 9: Integration and testing.

Phase 10: Generate the Android APK and final documentation.

Do not skip phases.

## 18. IMPORTANT DEVELOPMENT RULES

- Build a real working application, not just UI designs.
- Connect all major screens to the backend.
- Use real MySQL database records.
- Do not use hardcoded dashboard statistics.
- Do not create fake buttons.
- Do not leave important features as placeholders.
- Test each module before moving to the next.
- Maintain consistent code architecture.
- Explain where every file belongs.
- Provide complete code rather than incomplete snippets.
- Ensure that the Android application can connect to the PHP backend running on XAMPP.
- Explain Android emulator networking configuration. For example, use 10.0.2.2 to access the host computer's localhost from the standard Android emulator.
- Provide instructions for building the APK.

## FINAL EXPECTATION

Deliver a fully functional Android citizen complaint management application with a PHP/MySQL backend and a separate administrator web dashboard.

The application must be suitable for a BTech final-year capstone demonstration in Rwanda.

Start by creating the architecture, database schema, API structure, and Flutter project structure. Then implement the actual application step by step.

Do not implement blockchain in this version.
