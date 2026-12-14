<?php

function campusLogo($prefix = '', $type = 'sidebar') {

    $directory = __DIR__ . '/../assets/branding/';

    $type = $type === 'auth' ? 'auth' : 'sidebar';

    $filename = $type . '-logo.png';

    if (is_file($directory . $filename)) {
        return $prefix . 'assets/branding/' .
            $filename . '?v=' .
            filemtime($directory . $filename);
    }

    foreach (['png', 'jpg', 'webp'] as $ext) {
        $legacy = 'campus-logo.' . $ext;

        if (is_file($directory . $legacy)) {
            return $prefix . 'assets/branding/' .
                $legacy . '?v=' .
                filemtime($directory . $legacy);
        }
    }

    return $prefix . 'assets/images/ateneo-logo.png';
}