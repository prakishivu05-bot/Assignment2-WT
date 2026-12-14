# Tech Club — Online Registration Form

A web application for **Tech Club Membership Registration** built with **HTML5, CSS3, JavaScript, jQuery, and PHP**, packaged with **Docker (PHP 8.3 + Apache)** for local execution and cloud deployment.

## Technologies Used

- **HTML5**: Semantic form structure (`fieldset`, `legend`, `label`, `dl`) and accessible result summary.
- **CSS3**: Navy, electric-blue, and violet theme, responsive grid layout, entrance animations, hover/focus states, and mouse-spotlight styling.
- **JavaScript**: Subtle mouse-movement spotlight effect (`--mouse-x` / `--mouse-y`), live character counter, and USN uppercase formatting.
- **jQuery (`3.7.1`)**: Real-time field validation, form submission checks, animated error feedback, and smooth Edit/Summary view transitions.
- **PHP (`8.3`)**: Server-side `POST` processing, validation, input preservation on error, XSS-safe output escaping (`htmlspecialchars`), and formatted member profile rendering.
- **Docker**: `php:8.3-apache` container serving the application on port `80`.

## Project Structure

```text
.
├── assets/
│   └── jquery-3.7.1.min.js   # Local jQuery library
├── index.php                 # HTML structure + PHP validation & result view
├── style.css                 # Responsive dark navy/blue/violet styles
├── main.js                   # Vanilla JS effects + jQuery validation/interactions
├── Dockerfile                # PHP 8.3 + Apache container image
├── docker-compose.yml        # Local container orchestration (port 8080 -> 80)
├── .dockerignore             # Excludes non-runtime files from image
└── README.md                 # Setup and deployment instructions
```

## Running with Docker (Recommended)

### Option 1: Docker Compose

```bash
docker compose up --build -d
```

Open **http://localhost:8080** in your browser.

To stop the container:

```bash
docker compose down
```

### Option 2: Docker CLI

```bash
docker build -t tech-club-form .
docker run -d --name tech-club-form -p 8080:80 tech-club-form
```

Open **http://localhost:8080** in your browser.

## Running Locally with PHP (Without Docker)

If PHP 8.1+ is installed locally:

```bash
php -S localhost:8080
```

Open **http://localhost:8080** in your browser.

## Cloud Deployment

This repository includes a production-ready `Dockerfile` exposing port `80` with Apache + PHP 8.3. It can be deployed directly to any Docker-compatible cloud platform (such as **Render**, **Railway**, **Fly.io**, or **Google Cloud Run**).
