<?php

function analyzeDocument(array $file): array
{
    if ($file['error'] !== UPLOAD_ERR_OK ||
        !is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('Invalid document upload.');
    }

    if ($file['size'] <= 0 ||
        $file['size'] > 10 * 1024 * 1024) {
        throw new RuntimeException('Maximum file size is 10 MB.');
    }

    $name = basename(str_replace('\\', '/', $file['name']));
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

    $mime = (new finfo(FILEINFO_MIME_TYPE))
        ->file($file['tmp_name']);

    $allowed = [
        'pdf' => 'application/pdf',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png'
    ];

    if (!isset($allowed[$ext]) || $allowed[$ext] !== $mime) {
        throw new RuntimeException(
            'Only valid PDF, JPG, JPEG and PNG files are supported.'
        );
    }

    if ($ext === 'pdf') {
        require_once __DIR__ . '/../vendor/autoload.php';

        try {
            $parser = new \Smalot\PdfParser\Parser();
            $pdf = $parser->parseFile($file['tmp_name']);
            $pages = count($pdf->getPages());
        } catch (Throwable $e) {
            throw new RuntimeException(
                'Unable to read PDF pages. Check if the file is damaged or protected.'
            );
        }
    } else {
        if (@getimagesize($file['tmp_name']) === false) {
            throw new RuntimeException('Invalid image.');
        }

        $pages = 1;
    }

    if ($pages < 1 || $pages > 1000) {
        throw new RuntimeException('Invalid or unsupported page count.');
    }

    return [
        'filename' => $name,
        'extension' => $ext,
        'pages' => $pages,
        'size' => $file['size']
    ];
}
