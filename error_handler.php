<?php
function customErrorHandler($errno, $errstr, $errfile, $errline) {
    $errorType = match($errno) {
        E_ERROR => 'Fatal Error',
        E_WARNING => 'Warning',
        E_NOTICE => 'Notice',
        E_USER_ERROR => 'User Error',
        E_USER_WARNING => 'User Warning',
        E_USER_NOTICE => 'User Notice',
        default => 'Unknown Error'
    };
    
    $message = "[$errorType] $errstr in $errfile on line $errline";
    error_log($message);
    
    if (in_array($errno, [E_ERROR, E_USER_ERROR])) {
        http_response_code(500);
        echo "<h2>System Error</h2><p>We're sorry, but something went wrong.</p>";
        exit();
    }
}

set_error_handler("customErrorHandler");
register_shutdown_function(function() {
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_CORE_ERROR, E_COMPILE_ERROR, E_PARSE])) {
        error_log("Shutdown error: {$error['message']} in {$error['file']} on line {$error['line']}");
        http_response_code(500);
        echo "<h2>System Error</h2><p>We're sorry, but something went wrong.</p>";
    }
});