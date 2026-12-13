<?php
/*
 * HUDSON TECHNOLOGIES - THE BLACKOUT INCIDENT
 * Single-file story-driven CTF website.
 * Written for compatibility with older PHP 5 installations.
 *
 * CTF ONLY: Run this machine on an isolated host-only network.
 */

session_start();

$message = '';
$error = '';

$path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
if ($path == '') {
    $path = 'home';
}

$valid_routes = array(
    'home',
    'incident',
    'archive',
    'evidence',
    'internal/dispatch'
);

$page_title = 'Hudson Technologies';
if (!in_array($path, $valid_routes)) {
    header('HTTP/1.0 404 Not Found');
    $page_title = 'Record Not Found';
}


/* Challenge answers */
$employee_id_answer = 'SET_EMPLOYEE_ID_BEFORE_DEPLOYMENT';
$incident_date_answer = 'SET_INCIDENT_DATE_BEFORE_DEPLOYMENT';
$archive_password_answer = 'SET_ARCHIVE_PASSWORD_BEFORE_DEPLOYMENT';
$dispatch_password_answer = 'SET_DISPATCH_PASSWORD_BEFORE_DEPLOYMENT';

/*
 * Upload settings. The restricted case directory must be writable by Apache.
 * Keep this executable-PHP challenge confined to an isolated CTF network.
 */
$upload_dir = __DIR__ . '/casefiles_6c91/';
$upload_url = '/casefiles_6c91/';
$max_upload_size = 100000; // 100 KB

function h($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/* Reset the investigation */
if (isset($_POST['reset'])) {
    $_SESSION = array();
    session_destroy();
    header('Location: /');
    exit;
}

/* STAGE 1: Employee ID */
if ($path == 'home' && isset($_POST['employee_id'])) {
    if (trim($_POST['employee_id']) === $employee_id_answer) {
        $_SESSION['employee_unlocked'] = true;
        unset($_SESSION['incident_unlocked']);
        unset($_SESSION['archive_unlocked']);
        unset($_SESSION['dispatch_unlocked']);
        unset($_SESSION['upload_completed']);
        $message = 'Employee record located.';
    } else {
        $error = 'Employee record not found.';
    }
}

/* STAGE 2: Incident date */
if ($path == 'incident' && isset($_POST['incident_date'])) {
    if (!empty($_SESSION['employee_unlocked']) &&
        trim($_POST['incident_date']) === $incident_date_answer) {
        $_SESSION['incident_unlocked'] = true;
        unset($_SESSION['archive_unlocked']);
        unset($_SESSION['dispatch_unlocked']);
        unset($_SESSION['upload_completed']);
        $message = 'Incident report recovered.';
    } else {
        $error = 'Incorrect incident reference.';
    }
}

/* STAGE 3: Archive password */
if ($path == 'archive' && isset($_POST['archive_password'])) {
    if (!empty($_SESSION['incident_unlocked']) &&
        strtoupper(trim($_POST['archive_password'])) === $archive_password_answer) {
        $_SESSION['archive_unlocked'] = true;
        $message = 'Archived correspondence authenticated.';
    } else {
        $error = 'Incorrect archive password.';
    }
}

/* STAGE 4: Dispatch authentication - one password from WAV audio */
if ($path == 'internal/dispatch' && isset($_POST['dispatch_login'])) {
    $dispatch_password = isset($_POST['dispatch_password']) ? $_POST['dispatch_password'] : '';

    if (!empty($_SESSION['archive_unlocked']) &&
        $dispatch_password === $dispatch_password_answer) {
        $_SESSION['dispatch_unlocked'] = true;
        $message = 'Dispatch authentication successful.';
    } else {
        $error = 'Authentication failed. Check the audio password.';
    }
}

/* STAGE 5: Upload reverse.php after dispatch authentication */

/* STAGE 5: PROCESS EVIDENCE UPLOAD */

if ($path == 'internal/dispatch' &&
    isset($_POST['upload_file'])) {

    if (empty($_SESSION['dispatch_unlocked'])) {

        $error = 'Dispatch authentication required.';

    } elseif (!isset($_FILES['challenge_file']) ||
              $_FILES['challenge_file']['error'] != UPLOAD_ERR_OK) {

        $error = 'Upload failed. Please try again.';

    } else {

        $original_name = basename($_FILES['challenge_file']['name']);

        $extension = strtolower(
            pathinfo($original_name, PATHINFO_EXTENSION)
        );

        if ($extension != 'php') {

            $error = 'Only PHP files are accepted.';

        } elseif ($_FILES['challenge_file']['size'] > 100000) {

            $error = 'Maximum upload size is 100 KB.';

        } elseif (!is_uploaded_file($_FILES['challenge_file']['tmp_name'])) {

            $error = 'Invalid uploaded file.';

        } else {

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            $safe_name = preg_replace(
                '/[^a-zA-Z0-9._-]/',
                '_',
                $original_name
            );

            $stored_name = uniqid('evidence_') . '_' . $safe_name;

            $destination = $upload_dir . $stored_name;

            if (move_uploaded_file(
                $_FILES['challenge_file']['tmp_name'],
                $destination
            )) {

                chmod($destination, 0644);

                $_SESSION['upload_completed'] = true;
                $_SESSION['uploaded_filename'] = $original_name;
                $_SESSION['stored_filename'] = $stored_name;

                $message = 'Evidence uploaded successfully.';

            } else {

                $error = 'Server could not save the file.';

            }
        }
    }
}


/* Gate later routes */
$access_denied = false;

if ($path == 'incident' && empty($_SESSION['employee_unlocked'])) {
    $access_denied = true;
}
if ($path == 'archive' && empty($_SESSION['incident_unlocked'])) {
    $access_denied = true;
}
if ($path == 'evidence' && empty($_SESSION['archive_unlocked'])) {
    $access_denied = true;
}
if ($path == 'internal/dispatch' && empty($_SESSION['archive_unlocked'])) {
    $access_denied = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo h($page_title); ?> | Internal Archive</title>
<style>
* { box-sizing: border-box; }
body {
    margin: 0;
    padding: 42px 15px;
    background: #101820;
    color: #eeeeee;
    font-family: Arial, Helvetica, sans-serif;
    text-align: center;
}
.container {
    width: 660px;
    max-width: 96%;
    margin: 25px auto;
    padding: 30px;
    background: #1d2935;
    border: 1px solid #526477;
    border-radius: 6px;
    box-shadow: 0 8px 28px rgba(0,0,0,.22);
}
h1 { color: #ffffff; margin-top: 4px; }
h2 { color: #e0bd68; }
h3 { color: #d5b45c; }
p { line-height: 1.65; }
input[type="text"], input[type="password"], input[type="file"] {
    width: 84%;
    max-width: 440px;
    padding: 12px;
    margin: 12px 0;
    border: 1px solid #8293a5;
    border-radius: 3px;
    background: #f4f4f4;
    color: #101820;
    font-size: 15px;
}
button {
    padding: 12px 22px;
    margin: 8px 4px;
    background: #c49b42;
    color: #101820;
    border: 0;
    border-radius: 3px;
    cursor: pointer;
    font-weight: bold;
    font-size: 15px;
}
button:hover { background: #e0bd68; }
hr { border: 0; border-top: 1px solid #526477; margin: 25px 0; }
.evidence, .email {
    background: #101820;
    padding: 18px;
    margin: 18px 0;
    border: 1px solid #526477;
    text-align: left;
    overflow-wrap: anywhere;
    line-height: 1.8;
}
.evidence h2 { text-align: center; font-family: monospace; }
.message { color: #75dc9b; font-weight: bold; }
.error { color: #ff9b8f; font-weight: bold; }
.hint { color: #aebdca; font-size: 13px; }
a { color: #e0bd68; }
.footer { margin-top: 30px; color: #8494a4; font-size: 12px; line-height: 1.6; }
.small { color: #aebdca; font-size: 13px; }
label { display: block; margin-top: 10px; color: #e0bd68; }
</style>
</head>
<body>
<div class="container">
<h1>HUDSON TECHNOLOGIES</h1>
<h3>INTERNAL CORPORATE ARCHIVE</h3>
<hr>

<?php if (!in_array($path, $valid_routes)): ?>

    <h2>Record Not Found</h2>
    <p>The requested archive record does not exist.</p>

<?php elseif ($access_denied): ?>

    <h2>ACCESS RESTRICTED</h2>
    <p>Your current investigation credentials do not authorize this record.</p>
    <p class="small">Return to the records already available to your investigation.</p>

<?php elseif ($path == 'home'): ?>

    <?php if (empty($_SESSION['employee_unlocked'])): ?>
        <!-- STAGE 1: EMPLOYEE VERIFICATION -->
        <h2>Employee Verification</h2>
        <p>Access to archived employee records is restricted.</p>
        <form method="POST" action="/">
            <input type="text" name="employee_id"
                   placeholder="Enter Employee ID" required>
            <br><button type="submit">Search Records</button>
        </form>
    <?php else: ?>
        <h2>Employee Record Found</h2>
        <p><strong>Name:</strong> Daniel Morgan</p>
        <p><strong>Employee ID:</strong> H-1742</p>
        <p><strong>Department:</strong> Network Operations</p>
        <p><strong>Last activity:</strong> 17 October 2015</p>
        <p><strong>Status:</strong> MISSING</p>
        <hr>
        <h3>INVESTIGATION NOTE</h3>
        <p>Daniel's final activity was recorded on the night of the BLACKOUT incident.</p>
    <?php endif; ?>

<?php elseif ($path == 'incident'): ?>

    <?php if (empty($_SESSION['incident_unlocked'])): ?>
        <h2>BLACKOUT INCIDENT ARCHIVE</h2>
        <p>Enter the date of Daniel Morgan's last recorded activity.</p>
        <form method="POST" action="/incident/">
            <input type="text" name="incident_date"
                   placeholder="DDMMYYYY" required>
            <br><button type="submit">Access Report</button>
        </form>
    <?php else: ?>
        <h2>BLACKOUT INCIDENT REPORT</h2>
        <p><strong>Incident Date:</strong> 17 October 2015</p>
        <p>The investigation revealed suspicious activity before Daniel Morgan disappeared.</p>
        <hr>
        <h3>CLASSIFIED EVIDENCE ARCHIVE</h3>
        <p>Two fragments were recovered from separate records.</p>
        <div class="evidence">
            <h3>RECOVERED RECORD A</h3>
            <h2>NTMgNDgg</h2>
        </div>
        <div class="evidence">
            <h3>RECOVERED RECORD B</h3>
            <h2>NDEgNDQgNEYgNTc=</h2>
        </div>
        <!--
        INVESTIGATOR SOURCE NOTE:
        DOUBLE ENCODED
        -->
        <h3>INVESTIGATOR'S NOTE</h3>
        <hr>
        <p>The recovered key belongs to the archived correspondence</p>
    <?php endif; ?>

<?php elseif ($path == 'archive'): ?>

    <?php if (empty($_SESSION['archive_unlocked'])): ?>
        <h2>ARCHIVE AUTHENTICATION</h2>
        <p>This correspondence was sealed by Sarah Mitchell.</p>
        <form method="POST" action="/archive/">
            <input type="password" name="archive_password"
                   placeholder="Enter archive password" required>
            <br><button type="submit">Unlock Archive</button>
        </form>
    <?php else: ?>
        <h2>ARCHIVED CORRESPONDENCE</h2>
        <p><strong>Mailbox:</strong> Sarah Mitchell</p>
        <p><strong>Classification:</strong> CONFIDENTIAL</p>
        <p><strong>Date:</strong> 19 October 2015</p>
        <hr>
        <div class="email">
            <strong>From:</strong> Sarah Mitchell<br>
            <strong>To:</strong> Daniel Morgan<br>
            <strong>Subject:</strong> The Blackout Evidence
            <hr>
            <p>Daniel,</p>
            <p>If you are reading this, the company has probably already erased the official incident records.</p>
            <p>I recovered two pieces of evidence before the archive was locked.</p>
            <p>The first is an old photograph from the night of the incident.</p>
            <p>The second is a recording from the network room.</p>
            <p>— Sarah Mitchell</p>
        </div>
    <?php endif; ?>

<?php elseif ($path == 'evidence'): ?>

<h2>DIGITAL EVIDENCE ARCHIVE</h2>

<p><strong>Evidence reference:</strong> BLACKOUT-17</p>
<p><strong>Classification:</strong> RESTRICTED</p>
<p><strong>Status:</strong> Archived</p>

<hr>

<p>Two recovered attachments are registered in this archive.</p>

<div class="evidence">

    <h3>FILE 01: PHOTOGRAPH</h3>

    <img src="/assets/photograph.jpg"
         alt="Recovered photograph"
         width="500">

    <p>
        <a href="/assets/photograph.jpg" download>
            Download photograph.jpg
        </a>
    </p>

    <hr>

    <h3>FILE 02: AUDIO RECORDING</h3>

    <audio controls>
        <source src="/assets/recording.wav" type="audio/wav">
    </audio>

    <p>
        <a href="/assets/recording.wav" download>
            Download recording.wav
        </a>
    </p>

    <p class="small">Attachment integrity: UNVERIFIED</p>

</div>

<p class="small">
Some records were never intended to be viewed directly.
</p>

<?php elseif ($path == 'internal/dispatch'): ?>
<!--
SARAH'S PRIVATE STORAGE NOTE:

Recovered evidence is stored in:
casefiles_6c91

Check the case storage records carefully.
-->
    <h2>HUDSON INTERNAL DISPATCH</h2>
    <p><strong>Terminal:</strong> DISPATCH-04</p>
    <p><strong>Access:</strong> RESTRICTED</p>

    <?php if (empty($_SESSION['dispatch_unlocked'])): ?>

        <h3>Dispatch Authentication</h3>

        <form method="POST" action="/internal/dispatch/">
            <label>Access Password</label>
            <input type="password" name="dispatch_password"
                   placeholder="Enter access password" required>

            <br><button type="submit" name="dispatch_login" value="1">
                Authenticate
            </button>
        </form>

    <?php elseif (empty($_SESSION['upload_completed'])): ?>

        <h3>Evidence Upload Portal</h3>
        <p class="message">Dispatch authentication successful.</p>
        <p>Upload the designated challenge file: <strong>reverse.php</strong></p>

        <form method="POST" action="/internal/dispatch/"
              enctype="multipart/form-data">
            <input type="file" name="challenge_file"
                   accept=".php" required>
            <br>
            <button type="submit" name="upload_file" value="1">
                Upload Evidence
            </button>
        </form>

        <p class="hint">Maximum file size: 100 KB.</p>

    <?php else: ?>
    <h3>Upload Result</h3>

    <p class="message">
        Evidence transfer completed successfully.
    </p>

    <p>
        <strong>File:</strong>
        <?php
        echo htmlspecialchars(
            $_SESSION['uploaded_filename'],
            ENT_QUOTES,
            'UTF-8'
        );
        ?>
    </p>

    <p><strong>Status:</strong> Received</p>

    <p>
        <strong>Evidence status:</strong>
        Stored in restricted case storage.
    </p>

    <hr>

    <div class="email">
        <strong>Sarah's final note</strong>

        <p>
            The dispatch records are only the beginning.
            Daniel left another trace on the system.
        </p>

        <p>BLACKOUT evidence reference: HUDSON-1742</p>
    </div>

    <?php endif; ?>

<?php endif; ?>

<?php if ($message != ''): ?>
    <p class="message"><?php echo h($message); ?></p>
<?php endif; ?>

<?php if ($error != ''): ?>
    <p class="error"><?php echo h($error); ?></p>
<?php endif; ?>

<hr>
<form method="POST" action="/">
    <button type="submit" name="reset" value="1">Reset Investigation</button>
</form>

<div class="footer">
    HUDSON TECHNOLOGIES<br>
    INTERNAL ARCHIVE<br>
    BLACKOUT INCIDENT — 17 OCTOBER 2015
</div>
</div>
</body>
</html>

