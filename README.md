
# Student Assignment Submission System

## Web Development II - Lecture 04 Mini Project

A PHP-based application for submitting and managing
student assignments using file handling and secure
file-upload techniques.

## Project Description

This project allows students to submit PDF assignments
by providing their student ID, full name, and subject.

The system validates uploaded files, generates random
server-side filenames, stores PDF documents in a
controlled directory, and records submission metadata
in a log file.

## Features

- Student assignment submission form
- POST request handling
- Multipart file upload
- Required-field validation
- PDF-only file uploads
- Maximum file size of 2 MB
- Upload error validation
- Extension validation
- Server-side MIME type validation
- Random server-side filenames
- Controlled file storage
- Submission metadata logging
- Submission listing page
- File size formatting
- Safe HTML output
- CSRF token validation
- Responsive user interface

## Technologies Used

- PHP 8
- HTML5
- CSS3
- XAMPP
- Apache
- PHP File Handling
- JSON Lines

## Project Structure

    student-assignment-submission/
        index.php
        functions.php
        submissions.php
        style.css
        README.md

## Storage Structure

Storage is automatically created outside htdocs:

    student-assignment-storage/
        assignments/
        submissions.log

## How to Run

1. Install XAMPP.
2. Copy the project folder directly into htdocs.
3. Start Apache.
4. Ensure the PHP Fileinfo extension is enabled.
5. Ensure PHP can create the storage directory.
6. Open:

   http://localhost/student-assignment-submission/

## Learning Objectives

- Understanding PHP file handling
- Working with uploaded files
- Validating file uploads
- Generating safe filenames
- Writing and reading log files
- Organizing code into reusable functions
- Understanding file-upload security

## Course Information

Course: Web Development II

Lecture: 04

Topic: File Handling & File Uploads in PHP

Instructor: Assistant Professor Roheed Khaliqyar

## Limitations

This is a local educational project.

Authentication, authorization, malware scanning,
and production-level storage management are not
implemented.

Use fictional student information for testing.

## Author

Developed as an academic mini project.
