# AGENTS.md
# PORTAL PERPUSTAKAAN CENDEKIA

## 1. PROJECT IDENTITY

Project Name: Portal Perpustakaan Cendekia

Student Name: Sazkia Aprilia Azzahra

Student ID: C030325101

Project Number: 22

Study Program: D3 Teknik Informatika

Special Module: Book Catalog and Book Requests

## 2. PROJECT OBJECTIVE

Develop a modern, responsive academic library portal that provides institutional information, a searchable book catalog, and an online book request service.

The website must include public pages and a secure administration dashboard.

## 3. SOURCE OF REQUIREMENTS

Before implementing any feature, read:

- docs/PRD.md
- docs/prompt-desain.md
- Exported Google Stitch designs inside design/

The PRD is the primary reference for all features and business requirements.

Do not remove or change required features without a clear reason.

## 4. REQUIRED TECHNOLOGY STACK

Use the following technologies:

- Laravel 13
- Blade Template Engine
- Tailwind CSS
- Alpine.js
- MySQL for local development
- PostgreSQL through Supabase for production
- Supabase Storage for persistent image storage
- Vercel for deployment
- Git and GitHub for version control

Do not replace the required stack with another framework.

## 5. DESIGN SYSTEM

The visual identity must follow a Modern Academic Library concept.

### Color Palette

- Deep Emerald: #064E3B
- Forest Green: #047857
- Warm Gold: #C9A66B
- Ivory: #FAF8F3
- White: #FFFFFF
- Dark Slate: #1E293B

### Typography

- Heading: Playfair Display
- Body: Plus Jakarta Sans

### Design Principles

- Formal and professional appearance.
- Clean and consistent layouts.
- Clear visual hierarchy.
- Readable typography.
- Accessible navigation.
- Consistent spacing.
- Subtle shadows and borders.
- Responsive design.

Required screen widths:

- Mobile: 360px
- Desktop: 1366px

## 6. PUBLIC WEBSITE FEATURES

Implement the following pages:

1. Homepage
2. Institution Profile
3. Director Welcome Message
4. Vision and Mission
5. Study Programs
6. Facilities
7. News List
8. News Details
9. Announcements
10. Book Catalog
11. Book Details
12. Book Request Form
13. Contact Page

The homepage must include:

- Hero section.
- Welcome message.
- Library statistics.
- Featured books.
- Latest news.
- Latest announcements.
- Vision and mission.
- Study programs.
- Facilities.
- Footer.

## 7. ADMINISTRATION FEATURES

Create a secure admin dashboard with:

- Login and logout.
- Dashboard statistics.
- Institution profile management.
- Director message management.
- Vision and mission management.
- Study program CRUD.
- Facility CRUD.
- News CRUD.
- Announcement CRUD.
- Book catalog CRUD.
- Book request management.

Protect every admin route using Laravel authentication and authorization.

Public visitors must never be able to access administrative actions.

## 8. SPECIAL MODULE: BOOK CATALOG

Use the books database table.

Required fields:

- id
- title
- slug
- author
- publisher
- publication_year
- isbn
- category
- description
- cover_image
- stock
- created_at
- updated_at

Required functionality:

- Display all books.
- Search by title.
- Search by author.
- Filter by category.
- Show book details.
- Display book availability based on stock.
- Paginate book listings.
- Allow administrators to create, edit, view, and delete books.

Availability rules:

- Stock greater than zero: Available.
- Stock equal to zero: Unavailable.

## 9. SPECIAL MODULE: BOOK REQUESTS

Use the book_requests database table.

Required fields:

- id
- requester_name
- email
- student_id
- book_title
- author
- publisher
- reason
- status
- admin_notes
- created_at
- updated_at

Business rules:

- Public visitors can submit requests without logging in.
- All form fields must be validated.
- New requests must automatically receive pending status.
- Only administrators may update request statuses.
- Available statuses: pending, approved, rejected.
- Administrators may add notes.
- Protect against unauthorized updates and deletions.

## 10. DATABASE RULES

Create database migrations and seeders.

Required tables:

- users
- institution_profiles
- director_messages
- vision_missions
- study_programs
- facilities
- news
- announcements
- books
- book_requests

Use Eloquent ORM and Laravel relationships where appropriate.

Ensure compatibility between local MySQL and production PostgreSQL.

Use migrations rather than manually creating production tables.

## 11. FRONTEND RULES

- Use Laravel Blade.
- Use Tailwind CSS for styling.
- Use Alpine.js for interactive components.
- Create reusable Blade layouts and components.
- Use semantic HTML.
- Keep code clean and maintainable.
- Avoid unnecessary dependencies.
- Follow the Google Stitch design references.

## 12. SECURITY RULES

- Hash administrator passwords.
- Validate all incoming data.
- Use CSRF protection.
- Protect admin routes.
- Prevent unauthorized data modification.
- Validate image uploads.
- Do not expose database credentials.
- Do not expose API keys.
- Never commit .env files.
- Keep private Supabase credentials on the server.

## 13. DEVELOPMENT WORKFLOW

Follow this implementation sequence:

1. Analyze the PRD.
2. Analyze exported Stitch designs.
3. Review the existing workspace.
4. Plan application architecture.
5. Build public frontend.
6. Build admin frontend.
7. Create migrations and seeders.
8. Implement authentication.
9. Implement public features.
10. Implement CRUD operations.
11. Implement book catalog.
12. Implement book requests.
13. Test functionality.
14. Prepare production environment.
15. Deploy the application.

Before changing existing code, inspect its current implementation.

Do not overwrite working features without checking dependencies.

## 14. TESTING REQUIREMENTS

Verify:

- Public homepage.
- Navigation links.
- Book catalog.
- Book search.
- Category filters.
- Book details.
- Book request submission.
- Admin login.
- Admin logout.
- CRUD operations.
- Request status updates.
- Form validation.
- Responsive mobile layout.
- Responsive desktop layout.
- Database connection.

Report actual test results. Never claim a feature works without testing it.

## 15. DEFINITION OF DONE

The project is complete when all PRD requirements are implemented, tested, documented, and deployed.

The final website must be accessible publicly through Vercel, while administrative functionality remains protected.