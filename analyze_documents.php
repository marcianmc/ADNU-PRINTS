<?php

session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Please log in.']);
    exit;
}

require_once __DIR__ . '/config/document_analyzer.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new RuntimeException('Invalid request method.');
    }

    if (empty($_SESSION['csrf_token']) ||
        !hash_equals(
            $_SESSION['csrf_token'],
            $_POST['csrf_token'] ?? ''
        )) {
        throw new RuntimeException('Invalid request token.');
    }

    if (empty($_FILES['documents']['name']) ||
        !is_array($_FILES['documents']['name'])) {
        throw new RuntimeException('No documents received.');
    }

    $count = count($_FILES['documents']['name']);

    if ($count < 1 || $count > 5) {
        throw new RuntimeException('Upload between 1 and 5 documents.');
    }

    $documents = [];
    $totalPages = 0;

    for ($i = 0; $i < $count; $i++) {
        $file = [];

        foreach (['name', 'tmp_name', 'size', 'error', 'type'] as $key) {
            $file[$key] = $_FILES['documents'][$key][$i];
        }

        $document = analyzeDocument($file);
        $documents[] = $document;
        $totalPages += $document['pages'];
    }

    if ($totalPages > 1000) {
        throw new RuntimeException('Maximum total is 1000 pages.');
    }

    echo json_encode([
        'success' => true,
        'file_count' => $count,
        'total_pages' => $totalPages,
        'documents' => $documents
    ]);

} catch (Throwable $e) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'error' => $e instanceof RuntimeException
            ? $e->getMessage()
            : 'Document analysis failed.'
    ]);
}
