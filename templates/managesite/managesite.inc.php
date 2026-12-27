<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/configSessions.inc.php';
send_security_headers(true);
require_once dirname(__DIR__, 2) . '/includes/dbh.inc.php';
require_once dirname(__DIR__, 2) . '/forms/userportal_logo_view.inc.php';
require_once dirname(__DIR__, 2) . '/includes/updatetitle_view.inc.php';
require_once dirname(__DIR__, 2) . '/includes/updatesitebio_view.inc.php';

$actor = require_role($pdo, ['admin']);
$profileId = $actor['id'];
$currentRole = $actor['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Website | Collaborator Users Portal</title>
    <link rel="stylesheet" href="<?= e(app_url('style.css')) ?>">
</head>
<body>
    <?php include_once dirname(__DIR__) . '/header.php'; ?>
    <main>
        <section class="profile-page-section">
            <div class="container">
                <div class="profile-page-wrapper">
                    <div class="profile-section">
                        <div class="profile-photo">
                            <?php display_site_logo($pdo, $profileId); ?>
                        </div>
                        <div class="profile-upload-btn">
                            <form id="uploadForm" action="<?= e(app_url('forms/userportal_logo.inc.php')) ?>" method="post" enctype="multipart/form-data">
                                <?= csrf_field() ?>
                                <input id="fileInput" type="file" name="profileImage" accept="image/jpeg,image/png" class="sr-only">
                                <label for="fileInput" class="circle-upload" title="Edit Website Logo" aria-label="Edit Website Logo">
                                    <span class="icon" aria-hidden="true">&#9998;</span>
                                </label>
                            </form>
                        </div>
                        <?php display_logo_upload_feedback(); ?>
                    </div>

                    <div class="profile-bio-section">
                        <div class="profile-bio-section-tabs">
                            <div class="profile-section-overview-tab">
                                <p>Website Settings</p>
                            </div>
                        </div>
                        <div class="profile-section-tab-content">
                            <div class="profile-section-overview">
                                <div class="profile-section-main-overview">
                                    <div class="profile-username">
                                        <h2>Site Title</h2>
                                        <form action="<?= e(app_url('includes/updatetitle.inc.php')) ?>" method="post">
                                            <?= csrf_field() ?>
                                            <label for="site-title" class="sr-only">Site Title</label>
                                            <input
                                                type="text"
                                                id="site-title"
                                                name="sitetitle"
                                                placeholder="Update site title"
                                                required
                                                maxlength="150"
                                            >
                                            <button type="submit">Update Site Title</button>
                                        </form>
                                        <?php
                                        sitetitle_errors();
                                        title_added_successfully();
                                        ?>
                                    </div>

                                    <div class="profile-bio-form">
                                        <h2>Website Bio</h2>
                                        <form action="<?= e(app_url('includes/updatesitebio.inc.php')) ?>" method="post">
                                            <?= csrf_field() ?>
                                            <label for="site-bio" class="sr-only">Website Bio</label>
                                            <textarea
                                                id="site-bio"
                                                name="site_bio"
                                                placeholder="Website description"
                                                rows="5"
                                                cols="50"
                                                maxlength="300"
                                                required
                                            ></textarea>
                                            <button type="submit">Update Website Bio</button>
                                        </form>
                                        <?php
                                        sitebio_errors();
                                        bio_added_successfully();
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php include_once dirname(__DIR__) . '/footer.php'; ?>
    <script src="<?= e(app_url('submitprofile.js')) ?>"></script>
</body>
</html>
