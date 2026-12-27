<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}
?>
<footer>
    <div class="container">
        <div class="footer-wrapper">
            <p class="footer-text">Collaborator Users Portal</p>
        </div>
    </div>
</footer>
<script src="<?= e(app_url('searchform.js')) ?>"></script>
