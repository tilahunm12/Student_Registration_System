# 🎓 Student Registration Management System (SRMS)

**Enterprise-grade university student management platform built with Laravel & React**

## 🌟 Project Overview

The Student Registration Management System (SRMS) is a comprehensive, production-ready platform designed for modern universities. It streamlines student enrollment, course registration, academic tracking, and administrative operations through an intelligent, role-based interface.

This system demonstrates enterprise software architecture, real-time features, AI integration, and modern web technologies.

## 🚀 Key Features

### 👤 Authentication & Authorization
- **JWT/Sanctum-based authentication** with secure token management
- **Role-Based Access Control (RBAC)** for Admin, Instructor, Student, Registrar roles
- **Session management** with token refresh and logout
- **Email verification** and secure password hashing
- **Multi-device login** support

### 📚 Student Registration
- Complete student enrollment workflow
- Document verification system
- Approval/rejection workflow for registrars
- Automated email notifications
- Registration history and tracking

### 📖 Course Management
- Course catalog with detailed course information
- Course offering management by semester
- Timetable conflict detection
- Capacity management
- Prerequisite validation

### 🎯 GPA & Academic Tracking
- Real-time GPA calculation
- Transcript generation (PDF export)
- Grade management workflow
- Academic standing analysis
- Graduation eligibility checking

### 🤖 AI & Predictions
- **GPA Prediction** using machine learning
- **At-risk student detection** based on academic performance
- **Graduation eligibility prediction**
- **Performance trend analysis**

### 📊 Analytics Dashboard
- Real-time enrollment statistics
- Course performance analytics
- Student demographic analysis
- Attendance pattern tracking
- Grade distribution visualization
- Export to PDF/Excel

### ✅ Attendance System
- **QR Code-based attendance** verification
- Session management
- Real-time attendance tracking
- Attendance reports and analytics
- Mobile QR scanning support

### 🔔 Notification System
- Real-time notifications
- Email notifications
- User-specific alerts
- Notification history
- Notification preferences management

### 🌐 Internationalization
- **English & Amharic** language support
- Dynamic language switching
- Translation-ready architecture
- Locale-aware date/time formatting

### 🎨 User Interface
- **Dark mode** support with persistent preferences
- **Responsive design** for mobile, tablet, desktop
- **Smooth animations** and transitions
- **Accessible components** with ARIA labels
- **Loading states** and skeleton screens
- **Empty states** with helpful guidance

### 📱 Progressive Web App (PWA)
- Offline functionality
- Service worker support
- Installable on devices
- Push notifications support
- Responsive PWA manifest

### 💬 AI Chatbot
- Real-time chatbot assistance
- Multi-language responses
- Context-aware answers
- Integration with backend services

### 🛡️ Security
- **XSS Protection** and input sanitization
- **CSRF Token** validation
- **SQL Injection** prevention via prepared statements
- **Secure headers** (CSP, X-Frame-Options, etc.)
- **Rate limiting** on API endpoints
- **Audit logging** for sensitive operations
- **Encrypted sensitive data**

## 🏗️ Architecture

### Backend Stack
- **Framework**: Laravel 11
- **Authentication**: Laravel Sanctum
- **Database**: PostgreSQL
- **Caching**: Redis
- **Job Queue**: Redis Queue
- **API**: RESTful JSON API
- **Validation**: Form Request validation
- **Authorization**: Policy-based authorization

### Frontend Stack
- **Framework**: React 18
- **Router**: React Router v6
- **Styling**: Tailwind CSS
- **State Management**: React Hooks & Context API
- **HTTP Client**: Axios with interceptors
- **Charts**: Chart.js with React wrapper
- **Animations**: Framer Motion
- **Build Tool**: Vite
- **UI Components**: Lucide Icons

### Database Schema
- **Normalized relational design** with proper indexing
- **Users table** with role associations
- **Students table** with program tracking
- **Courses, CourseOfferings** for academic structure
- **Registrations, CourseRegistrations** for student tracking
- **Grades** for academic performance
- **Attendance** with QR session tracking
- **Notifications** for system communications
- **AuditLogs** for compliance and security

## 📋 User Roles

| Role | Capabilities |
|------|-------------|
| **Admin** | System configuration, user management, analytics, health monitoring |
| **Registrar** | Student registration approval, grade management, academic records |
| **Instructor** | Grade entry, attendance, course management, student communication |
| **Student** | Registration, course selection, transcript access, attendance |

## 🔄 Workflows

### Student Registration Workflow
1. Student submits registration with documents
2. System validates information
3. Registrar reviews and approves/rejects
4. Student receives notification
5. Approved students can register for courses

### Course Registration Workflow
1. Student views available courses for semester
2. System checks prerequisites and conflicts
3. Student registers for courses
4. System confirms registration
5. Timetable is generated

### Grade Management Workflow
1. Instructor enters grades
2. System calculates GPA
3. Registrar reviews and approves
4. Approved grades are locked
5. Transcripts are generated

## 🔌 API Endpoints

### Authentication
```
POST   /api/auth/register          - Register new user
POST   /api/auth/login             - Login and get token
POST   /api/auth/logout            - Logout
GET    /api/auth/me                - Get current user
```

### Student Registration
```
POST   /api/admin/student-registration           - Create registration
GET    /api/admin/student-registration/pending   - View pending
PUT    /api/admin/student-registration/{id}/approve - Approve
PUT    /api/admin/student-registration/{id}/reject  - Reject
```

### Course Registration
```
GET    /api/course-offerings/current           - Available courses
POST   /api/course-registration/register       - Register for course
POST   /api/course-registration/drop           - Drop course
GET    /api/course-registration/my-courses     - Student's courses
GET    /api/course-registration/my-timetable   - Student's timetable
```

### Grades & Transcripts
```
POST   /api/grades/store                    - Create grade
PUT    /api/grades/{id}                     - Update grade
POST   /api/grades/{id}/submit              - Submit grades
POST   /api/grades/{id}/approve             - Approve grades
GET    /api/student/results                 - Student grades
GET    /api/student/transcript              - Student transcript
GET    /api/student/gpa                     - Student GPA
GET    /api/student/transcript/pdf          - Download PDF
```

### Analytics
```
GET    /api/admin/analytics                          - Dashboard data
GET    /api/admin/analytics/export                   - Export analytics
GET    /api/admin/at-risk-students                   - At-risk analysis
GET    /api/admin/students/{id}/gpa-prediction      - GPA prediction
GET    /api/admin/students/{id}/graduation-eligibility - Graduation check
```

### QR Attendance
```
POST   /api/qr-attendance/session/start     - Start attendance session
POST   /api/qr-attendance/mark              - Mark attendance
GET    /api/qr-attendance/sessions          - View sessions
GET    /api/qr-attendance/report/{id}       - Attendance report
```

### Health & System
```
GET    /api/health/status                   - System health check
GET    /api/health/active-users             - Active users count
```

## 📦 Installation & Setup

### Prerequisites
- PHP 8.2+
- Composer
- Node.js 18+
- npm or yarn
- PostgreSQL 12+
- Git

### Backend Setup

```bash
cd srms-backend

# Install PHP dependencies
composer install

# Create environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Create database and run migrations
php artisan migrate --seed

# Seed demo data (optional)
php artisan db:seed --class=Database\\Seeders\\DemoDataSeeder

# Start development server
php artisan serve
```

### Frontend Setup

```bash
cd srms-frontend

# Install Node dependencies
npm install

# Create environment file (if needed)
cp .env.example .env.local

# Start development server
npm run dev

# Build for production
npm run build
```

## 🎮 Demo Credentials

After seeding demo data:

```
Admin Account:
Email: admin@demo.edu
Password: Admin@1234

Instructor Account:
Email: instructor@demo.edu
Password: Instructor@1234

Student Account:
Email: student@demo.edu
Password: Student@1234
```

## 🧪 Running Tests

```bash
# Backend tests
php artisan test

# Frontend tests
npm run test
```

## 🚀 Deployment

### Production Checklist
- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Set `APP_ENV=production` in `.env`
- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache`
- [ ] Build frontend with `npm run build`
- [ ] Configure database backups
- [ ] Set up SSL certificates
- [ ] Configure email service
- [ ] Set up monitoring and logging
- [ ] Run security audit

### Deployment Platforms
- **Shared Hosting**: PHP with MySQL/PostgreSQL
- **VPS**: DigitalOcean, Linode, AWS EC2
- **PaaS**: Laravel Forge, Railway, Render
- **Frontend**: Vercel, Netlify

## 📊 System Requirements

### Minimum
- CPU: 2 cores
- RAM: 2GB
- Storage: 10GB
- Database: PostgreSQL 12+

### Recommended
- CPU: 4+ cores
- RAM: 8GB+
- Storage: 50GB+
- Database: PostgreSQL 14+
- Redis: For caching and queues

## 🔐 Security Features

- ✅ JWT/Sanctum authentication
- ✅ Role-based authorization
- ✅ CSRF protection
- ✅ XSS prevention
- ✅ SQL injection prevention
- ✅ Secure password hashing (bcrypt)
- ✅ Rate limiting
- ✅ Audit logging
- ✅ Secure headers
- ✅ Input validation & sanitization

## 🐛 Troubleshooting

### Common Issues

**Problem: "Connection refused" when accessing API**
- Check backend is running: `php artisan serve`
- Verify CORS settings in `.env`
- Check firewall settings

**Problem: CORS errors**
- Configure `APP_URL` in `.env`
- Check `config/cors.php` settings

**Problem: Database errors**
- Verify database credentials
- Run migrations: `php artisan migrate`
- Check database is running

**Problem: File uploads not working**
- Verify storage permissions: `php artisan storage:link`
- Check upload path configuration
- Verify file size limits

## 📚 Documentation

- **API Docs**: Visit `/api-documentation` after starting app
- **Architecture**: See `ARCHITECTURE.md`
- **Contributing**: See `CONTRIBUTING.md`
- **License**: See `LICENSE`

## 🤝 Contributing

We welcome contributions! Please:
1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## 📞 Support & Contact

For issues and questions:
- Create an issue on GitHub
- Check existing documentation
- Review API documentation page

## 📄 License

This project is licensed under the MIT License - see LICENSE file for details.

## 🙏 Acknowledgments

- Built with Laravel & React
- Icons by Lucide React
- Styling with Tailwind CSS
- Charts by Chart.js

---

**Version**: 1.0.0  
**Last Updated**: January 2026  
**Status**: Production Ready ✅
