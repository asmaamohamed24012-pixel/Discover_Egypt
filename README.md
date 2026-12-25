# Discover Egypt — Dynamic Tourism Website

Grade 3 Programming Project: Dynamic website using PHP + MySQL + Bootstrap

## Project Description
A luxury tourism website about Egypt that displays destinations from a database, with an admin panel to manage categories and posts.

## File Structure

```
egypt-tourism/
├── index.php              ← Homepage (displays posts)
├── post.php               ← Post details page
├── database.sql           ← Database + sample data
├── assets/
│   └── style.css          ← Custom luxury styling
├── includes/
│   ├── db.php             ← Database connection (PDO)
│   ├── header.php         ← Header + navigation
│   └── footer.php         ← Footer
└── admin/
    ├── index.php          ← Admin dashboard
    ├── categories.php     ← List & delete categories
    ├── add_category.php   ← Add new category
    ├── posts.php          ← List & delete posts
    └── add_post.php       ← Add new post
```

## How to Run (XAMPP)

1. Start **Apache** and **MySQL** from XAMPP Control Panel.
2. Open `http://localhost/phpmyadmin`
3. Import the file `database.sql`
4. Copy the `egypt-tourism` folder to:
   - Windows: `C:\xampp\htdocs\`
5. Open the website:
   - Public site: `http://localhost/egypt-tourism/`
   - Admin panel: `http://localhost/egypt-tourism/admin/`

## Important Notes

- Default MySQL password in XAMPP is empty. If you changed it, edit `includes/db.php`.
- The admin panel has **no login protection** (as required for the basic project). Do not publish it online without protection.
- Fully responsive design using Bootstrap 5 + luxury color scheme (navy + gold + cream).

## Requirements Covered
- ✅ Homepage that displays posts from the database
- ✅ Post details page
- ✅ At least 2 categories + 4 sample posts (we have 3 + 5)
- ✅ Admin section to add and display categories
- ✅ Form to add new posts
- ✅ Page to display and delete posts
- ✅ MySQL database with two related tables
- ✅ Responsive design with Bootstrap

Good luck with the project!
