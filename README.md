# BookBazaar

An online bookstore where customers can browse, search and buy eBooks, paperbacks and hardcovers. An admin panel manages books, users, orders and inventory.

## Features
Customer side: browse by category, search, book details with ratings, format selection, shopping cart, checkout with a shipping address only for physical books, eBook download popup, login and registration.
Admin panel: dashboard with order and revenue statistics, management of books, users, orders, inventory, contact messages and enquiries, and a soft delete feature that lets admins restore deleted items.

## Technologies
HTML, CSS, JavaScript, PHP, Bootstrap, MySQL, XAMPP

## How to run locally
1. Install XAMPP and start Apache and MySQL.
2. Copy this project folder into C:\xampp\htdocs
3. Open http://localhost/phpmyadmin, create a database named bookbazaar, and import the file in the database folder.
4. Check the database settings in db.php and change them if needed.
5. Open http://localhost/bookbazaar in a browser. The admin panel is in the admin folder.

## Notes
Book cover and carousel images are not included in this repository, so image spots will appear empty. The payment step is a simulated flow, so no real transactions happen. Admin login details are not included.
