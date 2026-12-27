<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/configSessions.inc.php';
send_security_headers(true);
require_once __DIR__ . '/includes/dbh.inc.php';
require_once __DIR__ . '/includes/submitprofile_model.inc.php';
require_once __DIR__ . '/includes/submitprofile_view.inc.php';
require_once __DIR__ . '/includes/submitprofileUsername_view.inc.php';
require_once __DIR__ . '/includes/submitprofileUsername_model.inc.php';
require_once __DIR__ . '/includes/updatepassword_view.inc.php';

$actor = require_role($pdo, ['admin', 'editor', 'user'], 'index.php');
$profileId = $actor['id'];
$currentRole = $actor['role'];

try {
    $stmt = $pdo->prepare(
        'SELECT username, profile_name, email, role, bio, profile_photo, created_at '
        . 'FROM site_users WHERE id = :id LIMIT 1'
    );
    $stmt->bindValue(':id', $profileId, PDO::PARAM_INT);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Profile page query failed: ' . $e->getMessage());
    http_response_code(500);
    exit('Unable to load profile details right now.');
}

if (!is_array($user)) {
    destroy_current_session();
    redirect_to('index.php');
}

$bioRole = (string) ($user['role'] ?? '');
$email = (string) ($user['email'] ?? '');
$createdAt = (string) ($user['created_at'] ?? '');
$displayName = (string) (($user['profile_name'] ?? '') !== '' ? $user['profile_name'] : ($user['username'] ?? ''));
$currentBio = (string) ($user['bio'] ?? '');
$profileImageUrl = safe_upload_url(isset($user['profile_photo']) ? (string) $user['profile_photo'] : null);

$uploadErrors = $_SESSION['upload_errors'] ?? [];
$uploadSuccess = $_SESSION['upload_success'] ?? null;
unset($_SESSION['upload_errors'], $_SESSION['upload_success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | Collaborator Users Portal</title>
    <link rel="stylesheet" href="<?= e(app_url('style.css')) ?>">
</head>
<body>
    <?php include __DIR__ . '/templates/header.php'; ?>
    <main>
        <section class="profile-page-section">
            <div class="container">
                <div class="profile-page-wrapper">
                    <div class="profile-section">
                        <div class="profile-photo">
                            <?php if ($profileImageUrl !== null): ?>
                                <img src="<?= e($profileImageUrl) ?>" alt="User profile photo" class="profile-img-dynamic">
                            <?php else: ?>
                                <span class="profile-photo-placeholder" aria-label="No profile photo uploaded">No Photo</span>
                            <?php endif; ?>
                        </div>
                        <div class="profile-upload-btn">
                            <form id="uploadForm" action="<?= e(app_url('forms/uplodeimg.inc.php')) ?>" method="post" enctype="multipart/form-data">
                                <?= csrf_field() ?>
                                <input id="fileInput" type="file" name="profileImage" accept="image/jpeg,image/png" class="sr-only">
                                <label for="fileInput" class="circle-upload" title="Edit Profile Image" aria-label="Edit Profile Image">
                                    <span class="icon" aria-hidden="true">&#9998;</span>
                                </label>
                            </form>
                        </div>
                        <?php if (is_array($uploadErrors)): ?>
                            <?php foreach ($uploadErrors as $error): ?>
                                <p class="signup-errors" role="alert"><?= e((string) $error) ?></p>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <?php if (is_string($uploadSuccess) && $uploadSuccess !== ''): ?>
                            <p class="signup-succesfull" role="status"><?= e($uploadSuccess) ?></p>
                        <?php endif; ?>
                        <div class="username">
                            <?php display_bioUsername($displayName); ?>
                        </div>
                        <div class="profile-section-realtime-bio">
                            <?php display_bio($currentBio); ?>
                        </div>
                    </div>

                    <div class="profile-bio-section">
                        <div class="profile-bio-section-tabs">
                            <div class="profile-section-overview-tab">
                                <p>Overview</p>
                            </div>
                        </div>
                        <div class="profile-section-tab-content">
                            <div class="profile-section-overview">
                                <div class="profile-section-main-overview">
                                    <div class="profile-username">
                                        <h2>Display Name</h2>
                                        <form action="<?= e(app_url('includes/submitprofileUsername.inc.php')) ?>" method="post">
                                            <?= csrf_field() ?>
                                            <label for="profile-name" class="sr-only">Display Name</label>
                                            <input
                                                type="text"
                                                id="profile-name"
                                                name="bioUsername"
                                                placeholder="Update display name"
                                                required
                                                minlength="2"
                                                maxlength="50"
                                                value="<?= e($displayName) ?>"
                                            >
                                            <button type="submit">Update Name</button>
                                        </form>
                                        <?php submitProfileUsername_errors(); ?>
                                    </div>

                                    <div class="profile-bio-form">
                                        <h2>Bio</h2>
                                        <form action="<?= e(app_url('includes/submitprofile.inc.php')) ?>" method="post">
                                            <?= csrf_field() ?>
                                            <label for="profile-bio" class="sr-only">Bio</label>
                                            <textarea
                                                id="profile-bio"
                                                name="bio"
                                                placeholder="Write a short bio"
                                                rows="5"
                                                cols="50"
                                                maxlength="235"
                                                required
                                            ><?= e($currentBio) ?></textarea>
                                            <button type="submit">Update Bio</button>
                                        </form>
                                        <?php submitProfile_errors(); ?>
                                    </div>

                                    <div class="user-role">
                                        <h3>Role:</h3>
                                        <p><?= e($bioRole) ?></p>
                                    </div>

                                    <div class="profile-creation-date">
                                        <h3>Created At:</h3>
                                        <p><?= e($createdAt) ?></p>
                                    </div>

                                    <div class="user-email">
                                        <h3>Email:</h3>
                                        <p><?= e($email) ?></p>
                                    </div>

                                    <div class="profile-username">
                                        <h2>Update Password</h2>
                                        <form action="<?= e(app_url('includes/updatepassword.inc.php')) ?>" method="post">
                                            <?= csrf_field() ?>
                                            <label for="current-password" class="sr-only">Current Password</label>
                                            <input
                                                type="password"
                                                id="current-password"
                                                name="currentpassword"
                                                placeholder="Current Password"
                                                required
                                                autocomplete="current-password"
                                            >
                                            <label for="new-password" class="sr-only">New Password</label>
                                            <input
                                                type="password"
                                                id="new-password"
                                                name="updatePassword"
                                                placeholder="New Password (min. 8 characters)"
                                                required
                                                minlength="8"
                                                maxlength="72"
                                                autocomplete="new-password"
                                            >
                                            <button type="submit">Update Password</button>
                                        </form>
                                        <?php display_password_errors(); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php include __DIR__ . '/templates/footer.php'; ?>
    <script src="<?= e(app_url('submitprofile.js')) ?>"></script>
</body>
</html>
