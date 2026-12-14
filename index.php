<?php
declare(strict_types=1);

$club = 'Tech Club';
$semesters = range(1, 8);
$genders = ['Female', 'Male', 'Non-binary', 'Prefer not to say'];
$departments = [
    'Computer Science (CSE)',
    'Information Science (ISE)',
    'AI & Machine Learning',
    'Electronics & Comm. (ECE)',
    'Mechanical / Civil',
    'Other',
];
$years = ['1st Year', '2nd Year', '3rd Year', '4th Year'];
$interests = ['Web Development', 'AI/ML', 'Cybersecurity', 'App Development'];
$levels = ['Beginner', 'Intermediate', 'Advanced'];
$availabilities = ['Weekdays (After Classes)', 'Weekends', 'Flexible (Both)'];

/**
 * Escape output safely for HTML context to prevent XSS.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$formData = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'dob' => '',
    'gender' => '',
    'college' => '',
    'department' => '',
    'year' => '',
    'usn' => '',
    'semester' => '',
    'interests' => [],
    'experience' => '',
    'skills' => '',
    'past_experience' => '',
    'github' => '',
    'availability' => '',
    'reason' => '',
];

$errors = [];
$isSubmitted = $_SERVER['REQUEST_METHOD'] === 'POST';
$isValid = false;
$applicationId = '';
$submittedAt = '';

if ($isSubmitted) {
    $formData['name'] = trim((string) ($_POST['name'] ?? ''));
    $formData['email'] = trim((string) ($_POST['email'] ?? ''));
    $formData['phone'] = trim((string) ($_POST['phone'] ?? ''));
    $formData['dob'] = trim((string) ($_POST['dob'] ?? ''));
    $formData['gender'] = trim((string) ($_POST['gender'] ?? ''));
    $formData['college'] = trim((string) ($_POST['college'] ?? ''));
    $formData['department'] = trim((string) ($_POST['department'] ?? ''));
    $formData['year'] = trim((string) ($_POST['year'] ?? ''));
    $formData['usn'] = strtoupper(trim((string) ($_POST['usn'] ?? '')));
    $formData['semester'] = trim((string) ($_POST['semester'] ?? ''));
    $formData['experience'] = trim((string) ($_POST['experience'] ?? ''));
    $formData['skills'] = trim((string) ($_POST['skills'] ?? ''));
    $formData['past_experience'] = trim((string) ($_POST['past_experience'] ?? ''));
    $formData['github'] = trim((string) ($_POST['github'] ?? ''));
    $formData['availability'] = trim((string) ($_POST['availability'] ?? ''));
    $formData['reason'] = trim((string) ($_POST['reason'] ?? ''));

    $rawInterests = $_POST['interests'] ?? [];
    if (is_array($rawInterests)) {
        $formData['interests'] = array_values(
            array_filter(
                array_map(static fn($item): string => trim((string) $item), $rawInterests),
                static fn(string $item): bool => in_array($item, $interests, true)
            )
        );
    }

    // Server-side validation
    if ($formData['name'] === '' || strlen($formData['name']) < 2) {
        $errors['name'] = 'Please enter your full name (at least 2 characters).';
    }

    if ($formData['email'] === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }

    if ($formData['phone'] === '') {
        $errors['phone'] = 'Please enter your phone number.';
    } elseif (!preg_match('/^[0-9+()\-\s]{7,20}$/', $formData['phone'])) {
        $errors['phone'] = 'Enter a valid phone number (7–20 digits/symbols).';
    }

    if ($formData['dob'] !== '') {
        $dobDate = DateTime::createFromFormat('Y-m-d', $formData['dob']);
        $dobValid = $dobDate && $dobDate->format('Y-m-d') === $formData['dob'] && $dobDate < new DateTime('today');
        if (!$dobValid) {
            $errors['dob'] = 'Enter a valid past date of birth.';
        }
    }

    if ($formData['gender'] !== '' && !in_array($formData['gender'], $genders, true)) {
        $errors['gender'] = 'Please select a valid option.';
    }

    if ($formData['college'] === '') {
        $errors['college'] = 'Please enter your college name.';
    }

    if ($formData['department'] === '' || !in_array($formData['department'], $departments, true)) {
        $errors['department'] = 'Select your department.';
    }

    if ($formData['year'] === '' || !in_array($formData['year'], $years, true)) {
        $errors['year'] = 'Select your year of study.';
    }

    if ($formData['usn'] === '') {
        $errors['usn'] = 'Please enter your USN / Student ID.';
    }

    if ($formData['semester'] === '' || !in_array((int) $formData['semester'], $semesters, true)) {
        $errors['semester'] = 'Choose your current semester (1–8).';
    }

    if (empty($formData['interests'])) {
        $errors['interests'] = 'Choose at least one area of interest.';
    }

    if ($formData['experience'] === '' || !in_array($formData['experience'], $levels, true)) {
        $errors['experience'] = 'Choose your programming experience level.';
    }

    if ($formData['skills'] === '' || strlen($formData['skills']) < 2) {
        $errors['skills'] = 'List at least one technical skill (e.g., Python, HTML, Git).';
    }

    if (strlen($formData['past_experience']) > 300) {
        $errors['past_experience'] = 'Keep previous experience under 300 characters.';
    }

    if ($formData['github'] !== '') {
        $isValidUrl = filter_var($formData['github'], FILTER_VALIDATE_URL) !== false;
        $scheme = strtolower((string) parse_url($formData['github'], PHP_URL_SCHEME));
        if (!$isValidUrl || !in_array($scheme, ['http', 'https'], true)) {
            $errors['github'] = 'Enter a valid URL starting with http:// or https://.';
        }
    }

    if ($formData['availability'] === '' || !in_array($formData['availability'], $availabilities, true)) {
        $errors['availability'] = 'Select your availability for club activities.';
    }

    if ($formData['reason'] === '' || strlen($formData['reason']) < 10) {
        $errors['reason'] = 'Tell us why you want to join (at least 10 characters).';
    } elseif (strlen($formData['reason']) > 500) {
        $errors['reason'] = 'Motivation statement must be 500 characters or fewer.';
    }

    if (empty($errors)) {
        $isValid = true;
        $applicationId = 'TC-' . strtoupper(substr(md5($formData['usn'] . $formData['email'] . microtime()), 0, 6));
        $submittedAt = date('d M Y, h:i A');
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($club) ?> — Online Registration</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <div class="header-inner">
      <a class="brand" href="index.php">
        <span class="brand-mark" aria-hidden="true">TC</span>
        <span><?= e($club) ?></span>
      </a>
      <span class="tag">Membership Portal</span>
    </div>
  </header>

  <main>
    <section class="card<?= $isValid ? ' hidden' : '' ?>" id="form-card">
      <div class="card-intro">
        <p class="eyebrow"><?= e($club) ?> Application</p>
        <h1>Join the <?= e($club) ?></h1>
        <p class="muted">Complete the registration form below to apply for membership. Fields marked <span class="req">*</span> are required.</p>
        <div class="intro-meta">
          <span><span class="meta-dot" aria-hidden="true"></span>Open to All Semesters (1–8)</span>
          <span><span class="meta-dot" aria-hidden="true"></span>Instant Application Summary</span>
        </div>
      </div>

      <div class="notice notice-error<?= empty($errors) ? ' hidden' : '' ?>" id="form-notice" role="alert">
        Please review and fix the highlighted fields before submitting.
      </div>

      <form id="registration-form" method="POST" action="index.php" novalidate>
        <fieldset class="form-section reveal">
          <div class="section-head">
            <span class="section-num">01</span>
            <legend class="section-title">Personal Information</legend>
          </div>
          <div class="grid">
            <div class="field full">
              <label for="name">Full Name <span class="req">*</span></label>
              <input
                id="name"
                name="name"
                type="text"
                placeholder="e.g., Aarav Sharma"
                value="<?= e($formData['name']) ?>"
                class="<?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                required
              >
              <small class="error" data-error="name"><?= e($errors['name'] ?? '') ?></small>
            </div>
            <div class="field">
              <label for="email">Email Address <span class="req">*</span></label>
              <input
                id="email"
                name="email"
                type="email"
                placeholder="e.g., aarav@college.edu"
                value="<?= e($formData['email']) ?>"
                class="<?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                required
              >
              <small class="error" data-error="email"><?= e($errors['email'] ?? '') ?></small>
            </div>
            <div class="field">
              <label for="phone">Phone Number <span class="req">*</span></label>
              <input
                id="phone"
                name="phone"
                type="tel"
                placeholder="e.g., +91 98765 43210"
                value="<?= e($formData['phone']) ?>"
                class="<?= isset($errors['phone']) ? 'is-invalid' : '' ?>"
                required
              >
              <small class="error" data-error="phone"><?= e($errors['phone'] ?? '') ?></small>
            </div>
            <div class="field">
              <label for="dob">Date of Birth <span class="optional-tag">(Optional)</span></label>
              <input
                id="dob"
                name="dob"
                type="date"
                max="<?= date('Y-m-d', strtotime('-1 day')) ?>"
                value="<?= e($formData['dob']) ?>"
                class="<?= isset($errors['dob']) ? 'is-invalid' : '' ?>"
              >
              <small class="error" data-error="dob"><?= e($errors['dob'] ?? '') ?></small>
            </div>
            <div class="field">
              <label for="gender">Gender <span class="optional-tag">(Optional)</span></label>
              <select
                id="gender"
                name="gender"
                class="<?= isset($errors['gender']) ? 'is-invalid' : '' ?>"
              >
                <option value="">Prefer not to specify</option>
                <?php foreach ($genders as $g) : ?>
                <option value="<?= e($g) ?>"<?= ($g === $formData['gender']) ? ' selected' : '' ?>>
                  <?= e($g) ?>
                </option>
                <?php endforeach; ?>
              </select>
              <small class="error" data-error="gender"><?= e($errors['gender'] ?? '') ?></small>
            </div>
          </div>
        </fieldset>

        <fieldset class="form-section reveal">
          <div class="section-head">
            <span class="section-num">02</span>
            <legend class="section-title">Academic Information</legend>
          </div>
          <div class="grid">
            <div class="field full">
              <label for="college">College Name <span class="req">*</span></label>
              <input
                id="college"
                name="college"
                type="text"
                placeholder="e.g., RV Institute of Technology"
                value="<?= e($formData['college']) ?>"
                class="<?= isset($errors['college']) ? 'is-invalid' : '' ?>"
                required
              >
              <small class="error" data-error="college"><?= e($errors['college'] ?? '') ?></small>
            </div>
            <div class="field">
              <label for="department">Department <span class="req">*</span></label>
              <select
                id="department"
                name="department"
                class="<?= isset($errors['department']) ? 'is-invalid' : '' ?>"
                required
              >
                <option value="">Select department</option>
                <?php foreach ($departments as $dept) : ?>
                <option value="<?= e($dept) ?>"<?= ($dept === $formData['department']) ? ' selected' : '' ?>>
                  <?= e($dept) ?>
                </option>
                <?php endforeach; ?>
              </select>
              <small class="error" data-error="department"><?= e($errors['department'] ?? '') ?></small>
            </div>
            <div class="field">
              <label for="year">Year of Study <span class="req">*</span></label>
              <select
                id="year"
                name="year"
                class="<?= isset($errors['year']) ? 'is-invalid' : '' ?>"
                required
              >
                <option value="">Select year</option>
                <?php foreach ($years as $yr) : ?>
                <option value="<?= e($yr) ?>"<?= ($yr === $formData['year']) ? ' selected' : '' ?>>
                  <?= e($yr) ?>
                </option>
                <?php endforeach; ?>
              </select>
              <small class="error" data-error="year"><?= e($errors['year'] ?? '') ?></small>
            </div>
            <div class="field">
              <label for="usn">USN / Student ID <span class="req">*</span></label>
              <input
                id="usn"
                name="usn"
                type="text"
                placeholder="e.g., 1RV23CS042"
                value="<?= e($formData['usn']) ?>"
                class="<?= isset($errors['usn']) ? 'is-invalid' : '' ?>"
                required
              >
              <small class="error" data-error="usn"><?= e($errors['usn'] ?? '') ?></small>
            </div>
            <div class="field">
              <label for="semester">Current Semester <span class="req">*</span></label>
              <select
                id="semester"
                name="semester"
                class="<?= isset($errors['semester']) ? 'is-invalid' : '' ?>"
                required
              >
                <option value="">Select semester</option>
                <?php foreach ($semesters as $sem) : ?>
                <option value="<?= $sem ?>"<?= ((string) $sem === $formData['semester']) ? ' selected' : '' ?>>
                  Semester <?= $sem ?>
                </option>
                <?php endforeach; ?>
              </select>
              <small class="error" data-error="semester"><?= e($errors['semester'] ?? '') ?></small>
            </div>
          </div>
        </fieldset>

        <fieldset class="form-section reveal">
          <div class="section-head">
            <span class="section-num">03</span>
            <legend class="section-title">Technical Profile</legend>
          </div>
          <div class="field">
            <span class="label">Areas of Interest <span class="req">*</span></span>
            <div class="options">
              <?php foreach ($interests as $interest) : ?>
              <label class="option">
                <input
                  type="checkbox"
                  name="interests[]"
                  value="<?= e($interest) ?>"
                  <?= in_array($interest, $formData['interests'], true) ? 'checked' : '' ?>
                >
                <span><?= e($interest) ?></span>
              </label>
              <?php endforeach; ?>
            </div>
            <small class="error" data-error="interests"><?= e($errors['interests'] ?? '') ?></small>
          </div>

          <div class="field">
            <span class="label">Programming Experience <span class="req">*</span></span>
            <div class="options">
              <?php foreach ($levels as $level) : ?>
              <label class="option">
                <input
                  type="radio"
                  name="experience"
                  value="<?= e($level) ?>"
                  <?= ($formData['experience'] === $level) ? 'checked' : '' ?>
                >
                <span><?= e($level) ?></span>
              </label>
              <?php endforeach; ?>
            </div>
            <small class="error" data-error="experience"><?= e($errors['experience'] ?? '') ?></small>
          </div>

          <div class="field">
            <label for="skills">Technical Skills <span class="req">*</span></label>
            <input
              id="skills"
              name="skills"
              type="text"
              placeholder="e.g., Python, HTML/CSS, JavaScript, Git"
              value="<?= e($formData['skills']) ?>"
              class="<?= isset($errors['skills']) ? 'is-invalid' : '' ?>"
              required
            >
            <small class="error" data-error="skills"><?= e($errors['skills'] ?? '') ?></small>
          </div>

          <div class="field">
            <label for="past_experience">Previous Club or Project Experience <span class="optional-tag">(Optional)</span></label>
            <textarea
              id="past_experience"
              name="past_experience"
              rows="2"
              maxlength="300"
              placeholder="Briefly mention any hackathons, coding clubs, or personal projects..."
              class="compact-textarea<?= isset($errors['past_experience']) ? ' is-invalid' : '' ?>"
            ><?= e($formData['past_experience']) ?></textarea>
            <small class="error" data-error="past_experience"><?= e($errors['past_experience'] ?? '') ?></small>
          </div>

          <div class="field">
            <label for="github">GitHub Profile <span class="optional-tag">(Optional)</span></label>
            <input
              id="github"
              name="github"
              type="url"
              placeholder="https://github.com/username"
              value="<?= e($formData['github']) ?>"
              class="<?= isset($errors['github']) ? 'is-invalid' : '' ?>"
            >
            <small class="error" data-error="github"><?= e($errors['github'] ?? '') ?></small>
          </div>
        </fieldset>

        <fieldset class="form-section reveal">
          <div class="section-head">
            <span class="section-num">04</span>
            <legend class="section-title">Availability &amp; Motivation</legend>
          </div>
          <div class="field">
            <span class="label">Availability for Club Activities <span class="req">*</span></span>
            <div class="options">
              <?php foreach ($availabilities as $avail) : ?>
              <label class="option">
                <input
                  type="radio"
                  name="availability"
                  value="<?= e($avail) ?>"
                  <?= ($formData['availability'] === $avail) ? 'checked' : '' ?>
                >
                <span><?= e($avail) ?></span>
              </label>
              <?php endforeach; ?>
            </div>
            <small class="error" data-error="availability"><?= e($errors['availability'] ?? '') ?></small>
          </div>

          <div class="field">
            <label for="reason">Why do you want to join the club? <span class="req">*</span></label>
            <textarea
              id="reason"
              name="reason"
              maxlength="500"
              placeholder="Share what excites you about technology and what you hope to build or learn..."
              class="<?= isset($errors['reason']) ? 'is-invalid' : '' ?>"
              required
            ><?= e($formData['reason']) ?></textarea>
            <div class="field-meta">
              <small class="error" data-error="reason"><?= e($errors['reason'] ?? '') ?></small>
              <span class="char-count" id="reason-count">0 / 500 characters (min 10)</span>
            </div>
          </div>
        </fieldset>

        <div class="actions">
          <button class="button" type="submit" id="submit-button">
            <span class="button-label">Submit Application</span>
            <span class="button-arrow" aria-hidden="true">&rarr;</span>
          </button>
          <button class="button button-secondary" type="reset">Reset Form</button>
          <button class="button button-secondary hidden" type="button" id="cancel-button">Back to Summary</button>
        </div>
      </form>
    </section>

    <?php if ($isValid) : ?>
    <section class="card" id="profile-card" aria-live="polite">
      <div class="notice notice-success" role="status">
        <span><strong>Success!</strong> Your <?= e($club) ?> application has been processed and recorded.</span>
        <span>Submitted: <?= e($submittedAt) ?></span>
      </div>

      <div class="profile-head">
        <div>
          <p class="eyebrow"><?= e($club) ?> Member Profile</p>
          <h1><?= e($formData['name']) ?></h1>
          <p class="muted"><?= e($formData['department']) ?> &middot; <?= e($formData['year']) ?> (Semester <?= e($formData['semester']) ?>)</p>
        </div>
        <div class="status-group">
          <span class="status">Registered</span>
          <span class="app-id">ID: <?= e($applicationId) ?></span>
        </div>
      </div>

      <div class="profile-grid">
        <section class="profile-section">
          <h2>Personal Details</h2>
          <dl>
            <dt>Full Name</dt><dd><?= e($formData['name']) ?></dd>
            <dt>Email</dt><dd><?= e($formData['email']) ?></dd>
            <dt>Phone</dt><dd><?= e($formData['phone']) ?></dd>
            <dt>Date of Birth</dt><dd><?= $formData['dob'] !== '' ? e($formData['dob']) : '<span class="muted">Not provided</span>' ?></dd>
            <dt>Gender</dt><dd><?= $formData['gender'] !== '' ? e($formData['gender']) : '<span class="muted">Not specified</span>' ?></dd>
          </dl>
        </section>

        <section class="profile-section">
          <h2>Academic Details</h2>
          <dl>
            <dt>College</dt><dd><?= e($formData['college']) ?></dd>
            <dt>Department</dt><dd><?= e($formData['department']) ?></dd>
            <dt>Year / Sem</dt><dd><?= e($formData['year']) ?> &middot; Semester <?= e($formData['semester']) ?></dd>
            <dt>USN / ID</dt><dd><?= e($formData['usn']) ?></dd>
          </dl>
        </section>

        <section class="profile-section">
          <h2>Technical Profile</h2>
          <dl>
            <dt>Interests</dt>
            <dd>
              <div class="chip-list">
                <?php foreach ($formData['interests'] as $item) : ?>
                <span class="chip"><?= e($item) ?></span>
                <?php endforeach; ?>
              </div>
            </dd>
            <dt>Experience</dt><dd><?= e($formData['experience']) ?></dd>
            <dt>Skills</dt><dd><?= e($formData['skills']) ?></dd>
            <dt>Past Projects</dt><dd class="p-reason"><?= $formData['past_experience'] !== '' ? e($formData['past_experience']) : '<span class="muted">None listed</span>' ?></dd>
            <dt>GitHub</dt>
            <dd>
              <?php if ($formData['github'] !== '') : ?>
                <a href="<?= e($formData['github']) ?>" target="_blank" rel="noopener noreferrer"><?= e($formData['github']) ?></a>
              <?php else : ?>
                <span class="muted">Not provided</span>
              <?php endif; ?>
            </dd>
          </dl>
        </section>

        <section class="profile-section">
          <h2>Availability &amp; Statement</h2>
          <dl>
            <dt>Availability</dt><dd><?= e($formData['availability']) ?></dd>
            <dt>Why join</dt><dd class="p-reason"><?= e($formData['reason']) ?></dd>
            <dt>Status</dt><dd><span class="status">Registered</span></dd>
          </dl>
        </section>
      </div>

      <div class="actions no-print">
        <button class="button" type="button" id="print-button">Print Application</button>
        <button class="button button-secondary" type="button" id="pdf-button">Save as PDF</button>
        <button class="button button-secondary" type="button" id="edit-button">Edit Details</button>
        <a class="button button-secondary" href="index.php">New Registration</a>
      </div>
    </section>
    <?php endif; ?>

    <footer class="site-footer">
      <?= e($club) ?> &middot; Student Membership Registration Portal
    </footer>
  </main>

  <script src="assets/jquery-3.7.1.min.js"></script>
  <script src="main.js"></script>
</body>
</html>
