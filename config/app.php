<?php
// App-level constants and settings
define('APP_NAME', 'Algiers University Attendance');
define('BASE_URL', '/attendance/public'); // update if your root differs
define('UPLOAD_MAX_SIZE', 10 * 1024 * 1024); // 10MB
define('TIMEZONE', 'Africa/Algiers');

date_default_timezone_set(TIMEZONE);

// Role constants
const ROLE_ADMIN = 'admin';
const ROLE_PROFESSOR = 'professor';
const ROLE_STUDENT = 'student';

// Attendance statuses
const ATT_PRESENT = 'present';
const ATT_ABSENT = 'absent';
const ATT_LATE = 'late';
