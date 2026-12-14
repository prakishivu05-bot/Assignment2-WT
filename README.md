# Tech Club — Online Registration Form

A web application for **Tech Club Membership Registration** built with **HTML5, CSS3, JavaScript, jQuery, and PHP**, packaged with **Docker (PHP 8.3 + Apache)** for local execution and cloud deployment.

## Technologies Used

- **HTML5**: Semantic form structure (`fieldset`, `legend`, `label`, `dl`) and accessible result summary.
- **CSS3**: Clean light-theme design with professional blue accents, responsive grid layout, entrance animations, hover/focus states, and print/PDF styling.
- **JavaScript**: Subtle scroll-reveal (`IntersectionObserver`), live character counter, and USN uppercase formatting.
- **jQuery (`3.7.1`)**: Real-time field validation, form submission checks, animated error feedback, and smooth Edit/Summary view transitions.
- **PHP (`8.3`)**: Server-side `POST` processing, validation, input preservation on error, XSS-safe output escaping (`htmlspecialchars`), and formatted member profile rendering.
- **Docker**: `php:8.3-apache` container serving the application on port `80`.

## Project Structure

```text
.
├── .github/
│   └── workflows/
│       └── docker-publish.yml # CI/CD build, test, and GHCR publish workflow
├── assets/
│   └── jquery-3.7.1.min.js   # Local jQuery library
├── index.php                 # HTML structure + PHP validation & result view
├── style.css                 # Responsive light-theme & print styles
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

## GitHub Actions CI/CD & GHCR

This repository includes an automated workflow in `.github/workflows/docker-publish.yml` that builds, tests, and publishes the Docker image to **GitHub Container Registry (GHCR)**.

- **Image Name**: `ghcr.io/prakishivu05-bot/assignment2-wt`
- **Container Port**: `80` (Apache + PHP 8.3)
- **Triggers**:
  - Push to `main`: builds, tests, and publishes `latest` and `sha-<commit>` tags.
  - Version tags (`v*.*.*`): builds, tests, and publishes semver tags (`1.0.0`, `1.0`) and `sha-<commit>`.
  - Pull requests to `main`: builds and runs all automated tests without publishing.
- **Automated Tests**: Starts a disposable container on port `8080`, verifies `HTTP 200` on `index.php`, `style.css`, `main.js`, and `assets/jquery-3.7.1.min.js`, verifies live PHP execution, and submits both valid and invalid test registrations before allowing GHCR publishing.

### Pull and Run from GHCR

```bash
docker pull ghcr.io/prakishivu05-bot/assignment2-wt:latest
docker run -d --name assignment2-wt -p 8080:80 ghcr.io/prakishivu05-bot/assignment2-wt:latest
```

Open **http://localhost:8080** in your browser.

### Checking Workflow Execution

1. Open the repository on GitHub: `https://github.com/prakishivu05-bot/Assignment2-WT/actions`
2. Select the **Build, Test, and Publish Docker Image** workflow to inspect build logs, test results, and published package tags.

## Cloud Deployment

This repository includes a production-ready `Dockerfile` exposing port `80` with Apache + PHP 8.3. It can be deployed directly to any Docker-compatible cloud platform (such as **Render**, **Railway**, **Fly.io**, or **Google Cloud Run**).
