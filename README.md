###########Villas Rental Web App############

Overview:
This project is a dynamic PHP-based web application for villa rentals.
Users can sign up, log in, browse available villas, upload and manage their own villas, and customize the interface with light/dark mode preferences stored in cookies.

Features:
1. Home Page (index.php):
The landing page that visitors see first.
A toggle button (top-left) lets users switch between color themes (light/dark).
The preference is saved via cookies for 30 days.

2. User Registration (Sign In):
Accessed through a pop-up form in the navigation menu.
Includes JavaScript validation:
Username: minimum 8 characters, Latin letters only.
Password: minimum 10 characters, must include at least one uppercase letter and one number.
Checks whether the username and email are already in use.
Requires email verification via a validation code sent to the user.

4. Login & Dynamic Menu:
Login through the user icon (top-right).
On successful login:
The menu dynamically changes → Home is replaced with My Page, and Logout is added.
The user icon shows the currently logged-in account.

4. Available Villas:
Accessible to all users (guests and logged-in).
Displays a list of villas with essential details.
Clicking on a villa image opens a new tab with more photos and detailed information.

5. My Page (for registered users only):
Displays user details and their uploaded villas.
Features include:
Add new images (validated with JavaScript).
Delete existing images.
Edit or delete villas.
A button Add Property at the bottom opens a form for uploading a new villa.

Technologies:
PHP – server-side logic.
JavaScript – validation & interactivity.
HTML / CSS – structure & styling.
Cookies – user theme preferences (30-day storage).
