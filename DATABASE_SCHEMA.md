# Database Schema Documentation

## Database Information

**Database Name:** `registration_db`

**Character Set:** UTF-8 (utf8mb4)

**Collation:** utf8mb4_unicode_ci

---

## Table Information

### Table Name: `registrations`

**Description:** This table stores all registration form submissions with complete user information.

---

## Column Names and Details

| Column Name | Data Type | Constraints | Description |
|------------|-----------|-------------|-------------|
| `id` | INT | AUTO_INCREMENT, PRIMARY KEY | Unique identifier for each registration record |
| `first_name` | VARCHAR(100) | NOT NULL | First name of the registrant |
| `last_name` | VARCHAR(100) | NOT NULL | Last name of the registrant |
| `email` | VARCHAR(255) | NOT NULL | Email address of the registrant |
| `phone` | VARCHAR(20) | NOT NULL | Phone number of the registrant |
| `date_of_birth` | DATE | NOT NULL | Date of birth of the registrant |
| `gender` | ENUM('Male', 'Female', 'Other') | NOT NULL | Gender of the registrant |
| `address` | TEXT | NOT NULL | Street address of the registrant |
| `city` | VARCHAR(100) | NOT NULL | City of residence |
| `state` | VARCHAR(100) | NOT NULL | State/Province of residence |
| `pin_code` | VARCHAR(20) | NOT NULL | Pin/Postal code |
| `country` | VARCHAR(100) | NOT NULL | Country of residence |
| `education` | VARCHAR(100) | NOT NULL | Education level of the registrant |
| `comments` | TEXT | NULL | Additional comments (optional field) |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Timestamp when record was created |
| `updated_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | Timestamp when record was last updated |

---

## Indexes

1. **Index on `email`** (`idx_email`): For faster email lookups
2. **Index on `created_at`** (`idx_created_at`): For sorting and filtering by registration date

---

## Notes

- The `id` column is the primary key and auto-increments
- All fields except `comments` are required (NOT NULL)
- The `email` column can be made UNIQUE by uncommenting the unique constraint in the SQL file
- The table uses InnoDB engine for better performance and transactional support
- UTF-8 (utf8mb4) encoding is used to support international characters

---

## Database Setup Instructions

1. Open phpMyAdmin or MySQL command line
2. Import the `database_schema.sql` file or run the SQL commands manually
3. Update the database connection credentials in `process.php` if different from default (root with no password)
4. Uncomment the database insertion code in `process.php` if you want to save data to the database

