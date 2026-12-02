<?php

namespace App\Services\Security;

use App\Models\SecurityAuditLog;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use RuntimeException;

class FileUploadSecurityService
{
    /**
     * Allowed image MIME types.
     *
     * @var list<string>
     */
    private const ALLOWED_MIME_TYPES = [
        'image/jpeg',
        'image/pjpeg',
        'image/png',
        'image/webp',
    ];

    /**
     * Strict allowed file extensions.
     *
     * @var list<string>
     */
    private const ALLOWED_EXTENSIONS = [
        'jpg',
        'jpeg',
        'png',
        'webp',
    ];

    /**
     * Dangerous shell, PHP backdoor, or script tokens to detect inside uploaded files.
     *
     * @var list<string>
     */
    private const BACKDOOR_SIGNATURES = [
        '<?php',
        '<?=',
        '<script',
        'eval(',
        'base64_decode(',
        'system(',
        'passthru(',
        'shell_exec(',
        'exec(',
        'popen(',
        'proc_open(',
        'assert(',
        'create_function(',
        '__halt_compiler',
        'phpinfo(',
    ];

    /**
     * Inspect uploaded image file for backdoors, double extensions, and MIME spoofing.
     *
     * @throws \RuntimeException
     */
    public function scanAndStore(UploadedFile $file, string $directory = 'products', ?Request $request = null): string
    {
        $originalName = $file->getClientOriginalName();
        $clientExtension = strtolower($file->getClientOriginalExtension());
        $realPath = $file->getRealPath();

        // 1. Double extension and dangerous extension check
        if (preg_match('/\.(php|phtml|phar|pht|exe|sh|pl|cgi|asp|aspx|jsp|svg)\./i', $originalName) ||
            ! in_array($clientExtension, self::ALLOWED_EXTENSIONS, true)) {
            SecurityAuditLog::record(
                $request?->user()?->id,
                'backdoor_upload_blocked',
                $request,
                [
                    'reason' => 'Forbidden or double extension detected',
                    'filename' => $originalName,
                ]
            );

            throw new RuntimeException('File ditolak: Format file berbahaya atau ekstensi ganda terdeteksi.');
        }

        // 2. Real MIME inspection
        $realMime = null;
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo) {
                $realMime = @finfo_file($finfo, $realPath) ?: null;
                finfo_close($finfo);
            }
        }

        if (! $realMime) {
            $realMime = $file->getMimeType();
        }

        if (! in_array($realMime, self::ALLOWED_MIME_TYPES, true)) {
            SecurityAuditLog::record(
                $request?->user()?->id,
                'mime_spoofing_blocked',
                $request,
                [
                    'detected_mime' => $realMime,
                    'original_filename' => $originalName,
                ]
            );

            throw new RuntimeException('File ditolak: Header MIME palsu atau tidak sesuai standar gambar resmi.');
        }

        // 3. Magic bytes validation
        $handle = fopen($realPath, 'rb');
        if (! $handle) {
            throw new RuntimeException('Gagal membuka file untuk inspeksi keamanan.');
        }

        $headerBytes = fread($handle, 16) ?: '';
        fclose($handle);

        $isValidHeader = false;
        // JPEG magic bytes: FF D8 FF
        if (str_starts_with($headerBytes, "\xFF\xD8\xFF")) {
            $isValidHeader = true;
        }
        // PNG magic bytes: 89 50 4E 47 0D 0A 1A 0A
        if (str_starts_with($headerBytes, "\x89\x50\x4E\x47\x0D\x0A\x1A\x0A")) {
            $isValidHeader = true;
        }
        // WEBP magic bytes: RIFF....WEBP
        if (str_starts_with($headerBytes, 'RIFF') && str_contains(substr($headerBytes, 8, 8), 'WEBP')) {
            $isValidHeader = true;
        }

        if (! $isValidHeader) {
            SecurityAuditLog::record(
                $request?->user()?->id,
                'invalid_magic_bytes_blocked',
                $request,
                ['filename' => $originalName]
            );

            throw new RuntimeException('File ditolak: Struktur biner gambar tidak valid atau rusak.');
        }

        // 4. Deep content scan for embedded PHP/Shell backdoor payloads
        $content = file_get_contents($realPath);
        if ($content === false) {
            throw new RuntimeException('Gagal membaca isi file untuk scanning keamanan.');
        }

        $contentLower = strtolower($content);
        foreach (self::BACKDOOR_SIGNATURES as $signature) {
            if (str_contains($contentLower, $signature)) {
                SecurityAuditLog::record(
                    $request?->user()?->id,
                    'backdoor_payload_detected',
                    $request,
                    [
                        'signature' => $signature,
                        'filename' => $originalName,
                    ]
                );

                throw new RuntimeException("File ditolak: Muatan berbahaya ({$signature}) terdeteksi di dalam file gambar!");
            }
        }

        // 5. Store file with safe, cryptographically unguessable randomized UUID name
        $safeExtension = match ($realMime) {
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => 'jpg',
        };

        $safeFilename = Str::uuid()->toString() . '.' . $safeExtension;

        return $file->storeAs($directory, $safeFilename, 'public');
    }
}
