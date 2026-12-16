# Project history summary (sanitised)

This summary replaces the raw academic material, which stays out of Git under `historical/`.

## 2018 original development

- Course: DDWC3723 Software Development, Universiti Teknologi Malaysia (UTM), Diploma programme.
- Team: Group 12, Section 39. The owner reports the role of Project Leader and Lead Developer.
- Period: July-October 2018, Agile/Scrum in three sprints.
- Deliverables included a Software Development Plan, Software Requirement Specification, Software and Database Design, Product Backlogs (four dated versions), a User Manual and sprint submissions.

## 2018 application

- Procedural PHP with a MySQLi wrapper (`dB.php`), MariaDB/MySQL backend, HTML/CSS/JavaScript front end.
- Six tables: `track_courier`, `track_dispatch`, `track_office`, `track_officer`, `track_shipment`, `track_user`.
- Parcel tracking for the public, plus staff, courier and customer modules.
- The submitted archive is `ONLINE PARCEL TRACKER.rar` (sha256 starts `83215ec3...`, preserved under `historical/archives/`).

## 2026 restoration

- Consolidated the scattered workspace; kept the original 2018 procedural structure.
- PHP 8 compatibility, prepared statements, hashed passwords, CSRF protection, escaped output.
- Removed historical credentials and the authentication bypass.
- Synthetic demonstration data replaces the real records in the original dumps.

No historical commits or authorship were fabricated; the repository history begins with the owner's own first commit.
