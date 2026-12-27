<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

require_once __DIR__ . '/env.inc.php';

if (!function_exists('handle_image_upload')) {
    /**
     * Validates and stores an uploaded JPEG or PNG image safely.
     *
     * @param array<string, mixed> $file
     * @return array{ok: bool, relative_path?: string, error?: string}
     */
    function handle_image_upload(array $file, string $uploadDir): array
    {
        $maxBytes = (int) (env('MAX_UPLOAD_BYTES', '2097152') ?? '2097152');
        if ($maxBytes <= 0) {
            $maxBytes = 2097152;
        }

        $errorCode = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($errorCode !== UPLOAD_ERR_OK) {
            $message = match ($errorCode) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'The uploaded file exceeds the maximum allowed size.',
                UPLOAD_ERR_NO_FILE => 'Please select an image file to upload.',
                default => 'File upload failed. Please try again.',
            };
            return ['ok' => false, 'error' => $message];
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');

        if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
            return ['ok' => false, 'error' => 'Invalid file upload request.'];
        }

        $actualSize = @filesize($tmpPath);
        if ($actualSize === false || $actualSize <= 0 || $actualSize > $maxBytes) {
            $maxMb = round($maxBytes / (1024 * 1024), 2);
            return ['ok' => false, 'error' => "Image must be smaller than {$maxMb} MB."];
        }

        $allowedMimeToExt = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
        ];

        if (!class_exists('finfo')) {
            error_log('PHP fileinfo extension is required for secure upload MIME verification.');
            return ['ok' => false, 'error' => 'File upload verification is currently unavailable.'];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $detectedMime = $finfo->file($tmpPath);
        if (!is_string($detectedMime) || !array_key_exists($detectedMime, $allowedMimeToExt)) {
            return ['ok' => false, 'error' => 'Only valid JPEG and PNG images are allowed.'];
        }

        $imageInfo = @getimagesize($tmpPath);
        if (
            $imageInfo === false
            || empty($imageInfo['mime'])
            || $imageInfo['mime'] !== $detectedMime
            || ($imageInfo[0] ?? 0) <= 0
            || ($imageInfo[1] ?? 0) <= 0
            || ($imageInfo[0] ?? 0) > 4096
            || ($imageInfo[1] ?? 0) > 4096
        ) {
            return ['ok' => false, 'error' => 'The uploaded file is not a valid image or exceeds dimension limits (4096x4096).'];
        }

        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            error_log('Unable to create upload directory: ' . $uploadDir);
            return ['ok' => false, 'error' => 'Upload storage is currently unavailable.'];
        }

        $resolvedDir = realpath($uploadDir);
        if ($resolvedDir === false || !is_writable($resolvedDir)) {
            error_log('Upload directory is not writable: ' . $uploadDir);
            return ['ok' => false, 'error' => 'Upload storage is currently unavailable.'];
        }

        $extension = $allowedMimeToExt[$detectedMime];
        $safeFilename = bin2hex(random_bytes(16)) . '.' . $extension;
        $destination = $resolvedDir . DIRECTORY_SEPARATOR . $safeFilename;

        if (!move_uploaded_file($tmpPath, $destination)) {
            error_log('Failed to move uploaded file to destination: ' . $destination);
            return ['ok' => false, 'error' => 'Failed to save the uploaded image.'];
        }

        @chmod($destination, 0644);

        return [
            'ok' => true,
            'relative_path' => 'Uploads/' . $safeFilename,
        ];
    }
}

if (!function_exists('remove_previous_upload')) {
    function remove_previous_upload(?string $storedPath, string $uploadDir): void
    {
        if ($storedPath === null || trim($storedPath) === '') {
            return;
        }

        $filename = basename(str_replace('\\', '/', trim($storedPath)));
        if (!preg_match('/^[a-zA-Z0-9._-]+\.(jpg|jpeg|png)$/i', $filename)) {
            return;
        }

        $resolvedDir = realpath($uploadDir);
        if ($resolvedDir === false) {
            return;
        }

        $candidate = realpath($resolvedDir . DIRECTORY_SEPARATOR . $filename);
        if ($candidate !== false && str_starts_with($candidate, $resolvedDir . DIRECTORY_SEPARATOR) && is_file($candidate)) {
            @unlink($candidate);
        }
    }
}
