# Online Registration Form

A web application that accepts registration details, validates them and displays them in a formatted, printable table.

## Technologies
HTML5, CSS3, JavaScript, jQuery, PHP 8, Docker

## Features
- Fields: name, email, mobile number, date of birth, gender, course, address
- Validation in the browser (jQuery) and on the server (PHP)
- User input is escaped before display
- Success page with a Print button
- Responsive layout

## Files
| File | Purpose |
|------|---------|
| `index.php` | Form, server validation and success page |
| `style.css` | Styling and print layout |
| `script.js` | Browser validation and Print button |
| `jquery.min.js` | jQuery library |
| `Dockerfile` | Deployment on Render |

## Run locally
With PHP installed, run this in the project folder:

    php -S localhost:8000

Then open http://localhost:8000

## Deploy on Render
1. Upload all files to a GitHub repository.
2. On render.com choose **New > Web Service** and select the repository.
3. Set Language to **Docker** and instance type to **Free**, then deploy.

Live link: _add your link here_

## Limitation
Submitted data is displayed only; it is not saved to a database.

## Author
Arjun
