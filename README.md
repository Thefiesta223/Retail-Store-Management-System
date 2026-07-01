# Retail-Store-Management-System

# Business Management System

A role-based Business Management System developed using PHP, MySQL, HTML, CSS, and JavaScript. This application allows organizations to manage customers, inventory, deliveries, and user accounts through a centralized web interface.

## Overview

This project was developed as a full-stack web application prototype to demonstrate database-driven business operations. The system provides separate access levels for different employee roles and supports complete CRUD (Create, Read, Update, Delete) functionality across multiple modules.

The application runs in a local development environment using XAMPP/WAMP and MySQL.

## Features

### User Authentication

* User login system
* User registration
* Role-based access control
* Separate dashboards for different user roles

### Customer Management

* Add new customers
* View customer records
* Update customer information
* Delete customer records

### Inventory Management

* Add new items
* View available inventory
* Update item details
* Remove items from inventory

### Delivery Management

* Create delivery records
* View delivery information
* Delete delivery records
* Track delivery-related data

### User Management

* View registered users
* Update user information
* Delete user accounts
* Manage system access

## User Roles

The system supports multiple user roles:

* Owner
* Manager
* Staff
* Cashier

Each role is provided with appropriate access to system functionality.

## Technologies Used

### Frontend

* HTML5
* CSS3
* JavaScript

### Backend

* PHP

### Database

* MySQL
* phpMyAdmin

### Development Environment

* XAMPP / WAMP

## Database Setup

1. Install XAMPP or WAMP.
2. Start Apache and MySQL services.
3. Open phpMyAdmin.
4. Create a new database.
5. Import the provided SQL file into the database.
6. Update database credentials in the configuration file if necessary.
7. Place the project folder inside the web server directory:

   * XAMPP: `htdocs`
   * WAMP: `www`
8. Open the application through your browser.

## Project Structure

```text
├── Login & Registration
├── Customer Management
│   ├── Add Customer
│   ├── View Customer
│   ├── Update Customer
│   └── Delete Customer
├── Inventory Management
│   ├── Add Item
│   ├── View Item
│   ├── Update Item
│   └── Delete Item
├── Delivery Management
│   ├── Add Delivery
│   ├── View Delivery
│   └── Delete Delivery
├── User Management
│   ├── View User
│   ├── Update User
│   └── Delete User
└── Database Configuration
```

## Learning Outcomes

This project demonstrates:

* Full-stack web development
* Database design and management
* CRUD operations
* User authentication and authorization
* Role-based system design
* PHP and MySQL integration
* Frontend and backend interaction

## Future Improvements

* Responsive mobile-friendly interface
* Advanced reporting and analytics
* Search and filtering functionality
* Password encryption enhancements
* Email notifications
* Cloud deployment support
* Audit logs and activity tracking

## Author

Developed as an academic software development project to demonstrate practical web application development using PHP and MySQL.
