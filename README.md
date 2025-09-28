# QR Feedback System

A modern, responsive web application for creating and managing QR code-based feedback forms. This system allows administrators to create custom feedback sessions with various question types and generate QR codes for easy access.

## Features

### Admin Features
- **User Authentication**: Secure login/register system for administrators
- **Session Management**: Create, edit, and delete feedback sessions
- **Custom Questions**: Support for multiple question types:
  - Text input
  - Long text (textarea)
  - Rating (1-5 stars)
- **QR Code Generation**: Automatic QR code generation for each session
- **Feedback Analysis**: Comprehensive feedback viewing with:
  - Response statistics
  - Rating charts and analytics
  - Text response summaries
  - Individual response details
- **Data Export**: CSV export functionality for feedback data
- **Responsive Design**: Modern, mobile-friendly interface

### User Features
- **QR Code Access**: Scan QR code to access feedback form
- **Dynamic Forms**: Forms adapt to session questions
- **Interactive Rating**: Star-based rating system
- **Form Validation**: Client and server-side validation
- **Mobile Optimized**: Responsive design for all devices

## System Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- Modern web browser

## Installation

1. **Database Setup**
   ```sql
   CREATE DATABASE qr_feedback_system;
   ```

2. **Configure Database**
   - Edit `config/database.php`
   - Update database credentials:
     ```php
     $host = 'localhost';
     $dbname = 'qr_feedback_system';
     $username = 'your_username';
     $password = 'your_password';
     ```

3. **File Structure**
   ```
   qr/
   ├── config/
   │   └── database.php
   ├── includes/
   │   └── functions.php
   ├── index.php
   ├── dashboard.php
   ├── create_session.php
   ├── feedback_form.php
   ├── submit_feedback.php
   ├── view_feedback.php
   ├── logout.php
   ├── delete_session.php
   └── README.md
   ```

4. **Web Server Configuration**
   - Place files in your web server directory
   - Ensure PHP has write permissions
   - Configure URL rewriting if needed

## Usage

### For Administrators

1. **Registration/Login**
   - Visit the application URL
   - Register a new admin account or login
   - Access the admin dashboard

2. **Creating Sessions**
   - Click "Create New Session" on dashboard
   - Enter session title and description
   - Add custom questions with types:
     - Text: Short text input
     - Long Text: Multi-line text area
     - Rating: 1-5 star rating
   - Mark questions as required if needed
   - Save to generate QR code

3. **Managing Sessions**
   - View all sessions on dashboard
   - Access QR codes for sharing
   - Edit existing sessions
   - Delete sessions when no longer needed

4. **Viewing Feedback**
   - Click "View" on any session
   - See comprehensive feedback analysis:
     - Response statistics
     - Rating charts
     - Text response summaries
     - Individual responses table
   - Export data as CSV

### For Users

1. **Accessing Forms**
   - Scan QR code with mobile device
   - Or visit direct URL: `feedback_form.php?session_id=XYZ`

2. **Submitting Feedback**
   - Fill out all required questions
   - Use star ratings for rating questions
   - Submit form to save responses

## Security Features

- **Password Hashing**: Secure password storage using PHP's password_hash()
- **SQL Injection Protection**: Prepared statements for all database queries
- **XSS Protection**: Input sanitization and output escaping
- **Session Management**: Secure session handling
- **Access Control**: Admin-only access to sensitive pages

## Technical Details

### Database Schema

**admins**
- id (Primary Key)
- username (Unique)
- password (Hashed)
- created_at

**sessions**
- id (Primary Key)
- title
- description
- questions (JSON)
- qr_code (URL)
- admin_id (Foreign Key)
- created_at

**feedback**
- id (Primary Key)
- session_id (Foreign Key)
- answers (JSON)
- submitted_at

### QR Code Generation

The system uses Google Charts API for QR code generation:
```
https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=URL
```

### Question Types

1. **Text**: Single-line text input
2. **Textarea**: Multi-line text input
3. **Rating**: Interactive 1-5 star rating system

## Customization

### Styling
- Bootstrap 5.1.3 for responsive design
- Font Awesome 6.0.0 for icons
- Custom CSS for enhanced UI
- Gradient backgrounds and modern card design

### Adding Question Types
To add new question types:

1. Update `create_session.php` form
2. Modify `feedback_form.php` rendering
3. Update `submit_feedback.php` processing
4. Enhance `view_feedback.php` analysis

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Verify database credentials in `config/database.php`
   - Ensure MySQL service is running
   - Check database exists

2. **QR Code Not Generating**
   - Verify internet connection (Google Charts API)
   - Check URL generation in `create_session.php`

3. **Form Not Submitting**
   - Check PHP error logs
   - Verify database permissions
   - Ensure all required fields are filled

4. **Session Issues**
   - Clear browser cookies
   - Check PHP session configuration
   - Verify file permissions

## Support

For technical support or feature requests, please contact the development team.

## License

This project is open source and available under the MIT License. 