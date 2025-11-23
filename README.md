# Bite & Brew Cafe

A simple cafe ordering website built with PHP and MySQL.

## Requirements

- XAMPP (Apache + MySQL)
- PHP 7.4+ (or compatible with your XAMPP)
- MySQL server

## Database Setup

1. **Create the database**

   ```sql
   CREATE DATABASE bite_and_brew CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. **Import the main schema**

   If you have a `database.sql` file (schema + basic data), import it into the `bite_and_brew` database using phpMyAdmin or the MySQL CLI:

   ```bash
   # from terminal
   mysql -u root -p bite_and_brew < database.sql
   ```

3. **Seed menu data (optional)**

   This project includes seed scripts you can import after the schema:

   - `INSERT_FOOD_ITEMS.sql`
   - `INSERT_MENU_ITEMS.sql`

   Import them into the `bite_and_brew` database (via phpMyAdmin or CLI):

   ```bash
   mysql -u root -p bite_and_brew < INSERT_FOOD_ITEMS.sql
   mysql -u root -p bite_and_brew < INSERT_MENU_ITEMS.sql
   ```

4. **Settings table (optional but recommended)**

   There is a helper script to create and initialize a `settings` table:

   - Visit `http://localhost/bite_and_brew_cafe/admin/setup_settings_table.php` once in your browser.
   - It will create the `settings` table if it does not exist and insert default configuration values.

## Application Configuration

Database connection is configured in `includes/db_connect.php`:

```php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "bite_and_brew";
```

Adjust these values if your MySQL credentials are different.

## Running the Project

1. Place the project folder inside your XAMPP `htdocs` directory (e.g., `c:/xampp/htdocs/bite_and_brew_cafe`).
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open your browser and go to:

   - `http://localhost/bite_and_brew_cafe/` for the main site.
   - `http://localhost/bite_and_brew_cafe/admin/` for admin-related pages (if applicable).

## Notes

- Make sure to keep `includes/db_connect.php` secure and do not commit real production credentials.
- For production use, create a non-root MySQL user with a strong password and update the connection settings accordingly.
