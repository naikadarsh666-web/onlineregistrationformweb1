ONLINE STUDENT REGISTRATION WEB APPLICATION
============================================

Technology:
- HTML5 for form structure and controls
- CSS3 for responsive layout and styling
- JavaScript for client-side validation
- jQuery for form events and interaction
- PHP for server-side validation and successful submission display

Files:
- index.php  : Registration form
- submit.php : Receives POST data, validates it and displays a styled result page
- style.css  : Styles for form and success page
- script.js  : JavaScript/jQuery validation and submit confirmation

Run locally:
1. Install XAMPP or another PHP-enabled local server.
2. Copy the online_registration_app folder into XAMPP's htdocs directory.
3. Start Apache in the XAMPP Control Panel.
4. Open http://localhost/online_registration_app/ in a browser.
5. Fill the form and click Submit Application. PHP will display the submitted details.

Cloud hosting:
This project requires a host that supports PHP. GitHub Pages does NOT run PHP.
Suitable beginner options include InfinityFree or another PHP web hosting provider.
General deployment steps:
1. Create an account with a PHP-enabled hosting provider.
2. Create/activate a website hosting space and note its FTP/file manager access.
3. Upload index.php, submit.php, style.css and script.js to the website's public web root (often htdocs).
4. Open the assigned domain/URL and test the form with sample data.
5. Verify successful submission shows the formatted confirmation page.

Security / assignment note:
The app validates fields in the browser and again in PHP, and uses htmlspecialchars to escape user-submitted text before displaying it. It displays submitted data but does not store it in a database or email it.
