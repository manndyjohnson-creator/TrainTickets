# Train Tickets Booking PHP

A simple PHP web application for train ticket reservations. The project provides pages for browsing train routes, booking tickets, and viewing terms & privacy policies.

## Features
- List of available trains (NY to Boston, NY to Washington DC)
- Booking form with basic validation
- Static pages: About, Contact, Terms, Privacy
- Responsive layout using vanilla CSS

## Local Development
1. Install PHP (>=7.4) on your machine.
2. Run the built‑in server:
   ```bash
   cd "$(pwd)"
   php -S localhost:8085 -t .
   ```
3. Open `http://localhost:8085` in a browser.

## Deployment
The repository includes a GitHub Actions workflow that lints PHP files on every push.

## Contributing
Feel free to open issues or submit pull requests. Follow the conventional commit style.
