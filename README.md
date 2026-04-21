# Fruds - Tracking Application

A PHP-based tracking application built with MVC architecture.

## Setup Instructions

1. **Clone the repository:**
   ```bash
   git clone <repository-url>
   cd fruds
   ```

2. **Install dependencies:**
   ```bash
   composer install
   ```

3. **Environment Configuration:**
   - Copy `.env.example` to `.env`
   - Update the database settings in `.env` to match your environment:
     ```
     DB_HOST=your_db_host
     DB_PORT=your_db_port
     DB_NAME=your_db_name
     DB_USER=your_db_user
     DB_PASS=your_db_password
     ```

4. **Database Setup:**
   - Create a MySQL database with the name specified in `DB_NAME`
   - Run the seeder to populate initial data:
     ```bash
     php db_seed.php
     ```

5. **Web Server Configuration:**
   - Point your web server (e.g., Apache) document root to the `public/` directory
   - Ensure `mod_rewrite` is enabled for URL rewriting

6. **Access the Application:**
   - Open your browser and navigate to the application URL
   - Default login credentials (if applicable) can be found in the seeder or documentation

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Composer

## License

MIT