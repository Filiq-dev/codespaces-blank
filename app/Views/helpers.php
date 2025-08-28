<?php
// app/Views/helpers.php
function renderTemplate($view, $data = []) {
    // Extract data to make variables available in template
    extract($data);

    // Start output buffering
    ob_start();

    // Include the specific view content
    $viewPath = __DIR__ . '/' . $view . '.php';
    if (file_exists($viewPath)) {
        include $viewPath;
    } else {
        echo "<div class='alert alert-error'>View not found: $view</div>";
    }

    // Get the content
    $content = ob_get_clean();

    // Debug: Add content length info
    $content = "<!-- Content length: " . strlen($content) . " -->" . $content;

    // Add content to data array
    $data['content'] = $content;

    // Extract data again to make content available
    extract($data);

    // Include the main template
    include __DIR__ . '/template.php';
}

function displayAlert($message, $type = 'success') {
    $class = $type === 'error' ? 'alert-error' : 'alert-success';
    return "<div class='alert $class'>$message</div>";
}
?>
