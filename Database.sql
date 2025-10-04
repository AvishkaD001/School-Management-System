-- Active: 1739550101869@@127.0.0.1@3306@
CREATE DATABASE SchoolManagement;

USE SchoolManagement;

CREATE TABLE teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    dob DATE NOT NULL,
    email VARCHAR(255) NOT NULL,
    mobile_number VARCHAR(15) NOT NULL,
    gender VARCHAR(20) NOT NULL,
    nic VARCHAR(50) NOT NULL,
    address VARCHAR(255) NOT NULL,
    city VARCHAR(100) NOT NULL,
    subject VARCHAR(100) NOT NULL,
    class VARCHAR(100) NOT NULL,
    registration_id VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);



CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    dob DATE NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    mobile_number VARCHAR(20) NOT NULL,
    gender ENUM('Male', 'Female', 'Others') NOT NULL,
    parent_name VARCHAR(255) NOT NULL,
    parent_id VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    grade VARCHAR(50) NOT NULL,
    registration_id VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);


CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE smarks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_registration_id VARCHAR(50) NOT NULL,
    Student_name VARCHAR(100) NOT NULL,
    maths INT ,
    science INT ,
    information_technology INT,
    buddhism INT,
    english INT 
);

CREATE TABLE announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Object VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);




CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(255) NOT NULL,
    event_date DATE NOT NULL,
    event_time_start TIME NOT NULL,
    event_time_end TIME NOT NULL,
    event_venue VARCHAR(255) NOT NULL,
    event_description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE timetable (
    id INT AUTO_INCREMENT PRIMARY KEY,
    day VARCHAR(20) NOT NULL,
    date DATE NOT NULL,
    subject VARCHAR(100) NOT NULL,
    time_from TIME NOT NULL,
    time_to TIME NOT NULL,
    teacher_name VARCHAR(100) NOT NULL,
    grade VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);



CREATE TABLE exam_results (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL,
    student_name VARCHAR(100) NOT NULL,
    semester ENUM('Semester 1', 'Semester 2', 'Semester 3') NOT NULL,
    subject1 ENUM('submitted', 'not-submitted', 'absent') NOT NULL,
    subject2 ENUM('submitted', 'not-submitted', 'absent') NOT NULL,
    subject3 ENUM('submitted', 'not-submitted', 'absent') NOT NULL,
    subject4 ENUM('submitted', 'not-submitted', 'absent') NOT NULL,
    subject5 ENUM('submitted', 'not-submitted', 'absent') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE extra_class_schedule (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    day VARCHAR(10) NOT NULL,
    teacher_name VARCHAR(255) NOT NULL,
    time_from TIME NOT NULL,
    time_to TIME NOT NULL,
    subject VARCHAR(255) NOT NULL,
    grade VARCHAR(50) NOT NULL,
    venue VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE studentmessages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL,
    student_grade VARCHAR(10) NOT NULL,
    name VARCHAR(100) NOT NULL,
    purpose VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE teachermessages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id VARCHAR(50) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    subject VARCHAR(100) NOT NULL,
    class VARCHAR(50) NOT NULL,
     purpose VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE studentreplies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    message_id INT NOT NULL,  
    student_id VARCHAR(50) NOT NULL,
    name VARCHAR(100) NOT NULL,
    reply_message TEXT NOT NULL, 
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, 
    FOREIGN KEY (message_id) REFERENCES studentmessages(id) ON DELETE CASCADE
);



CREATE TABLE teacherreplies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    message_id INT NOT NULL,  
    teacher_id VARCHAR(50) NOT NULL,  
    name VARCHAR(100) NOT NULL,  
    reply_message TEXT NOT NULL, 
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,  
    FOREIGN KEY (message_id) REFERENCES teachermessages(id) 
);



CREATE TABLE Sport_schedule (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    day VARCHAR(10) NOT NULL,
    teacher_name VARCHAR(255) NOT NULL,
    time_from TIME NOT NULL,
    time_to TIME NOT NULL,
    Sport VARCHAR(255) NOT NULL,
    venue VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


CREATE TABLE allmessages (
    id INT AUTO_INCREMENT PRIMARY KEY,
     your_id VARCHAR(255) NOT NULL,
    user_id VARCHAR(255) NOT NULL,
    object VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);




