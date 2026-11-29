
<?php

date_default_timezone_set("Asia/Kabul");

define(
    "STORAGE_DIR",
    dirname(__DIR__, 2) . "/student-assignment-storage"
);

define("UPLOAD_DIR", STORAGE_DIR . "/assignments");
define("LOG_FILE", STORAGE_DIR . "/submissions.log");
define("MAX_FILE_SIZE", 2 * 1024 * 1024);

function initializeStorage() {
    if (!is_dir(UPLOAD_DIR)) {
        if (!mkdir(UPLOAD_DIR, 0750, true)
            && !is_dir(UPLOAD_DIR)) {
            throw new RuntimeException(
                "Unable to create storage directory."
            );
        }
    }
}


function e($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        "UTF-8"
    );
}


function input($key) {
    $value = $_POST[$key] ?? "";

    return is_string($value)
        ? trim($value)
        : "";
}


function validateUpload($file) {

    $errors = [];

    if (!is_array($file)
        || !isset($file["error"])
        || !is_int($file["error"])) {

        return ["Please select a PDF file."];
    }


    if ($file["error"] !== UPLOAD_ERR_OK) {

        switch ($file["error"]) {

            case UPLOAD_ERR_NO_FILE:
                $errors[] = "Please select a file.";
                break;

            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                $errors[] = "The file is too large.";
                break;

            case UPLOAD_ERR_PARTIAL:
                $errors[] = "File was partially uploaded.";
                break;

            default:
                $errors[] = "File upload failed.";
        }

        return $errors;
    }

    if (!isset($file["tmp_name"], $file["name"])
        || !is_string($file["tmp_name"])
        || !is_string($file["name"])
        || !is_uploaded_file($file["tmp_name"])) {

        return ["Invalid uploaded file."];
    }

    // Validate actual file size
    $size = filesize($file["tmp_name"]);

    if ($size === false || $size <= 0) {
        $errors[] = "The file is empty or unreadable.";
    } elseif ($size > MAX_FILE_SIZE) {
        $errors[] = "Maximum file size is 2 MB.";
    }

    // Validate extension
    $extension = strtolower(
        pathinfo($file["name"], PATHINFO_EXTENSION)
    );

    if ($extension !== "pdf") {
        $errors[] = "Only PDF files are allowed.";
    }

    // Validate actual MIME type
    $finfo = new finfo(FILEINFO_MIME_TYPE);

    $mimeType = $finfo->file($file["tmp_name"]);

    if ($mimeType !== "application/pdf") {
        $errors[] = "The selected file is not a valid PDF type.";
    }

    return $errors;
}

// Generate a random server-side filename
function generateFileName($extension) {

    if ($extension !== "pdf") {
        throw new InvalidArgumentException(
            "Unsupported extension."
        );
    }

    do {
        $name = bin2hex(random_bytes(16))
              . "." . $extension;

    } while (file_exists(UPLOAD_DIR . "/" . $name));

    return $name;
}


function saveUpload($file, $destination) {

    return move_uploaded_file(
        $file["tmp_name"],
        $destination
    );
}


function logSubmission($student, $storedName) {

    $record = [
        "student_id" => $student["student_id"],
        "name" => $student["name"],
        "subject" => $student["subject"],
        "original_name" => $student["original_name"],
        "stored_name" => $storedName,
        "size" => $student["size"],
        "submitted_at" => date("Y-m-d H:i:s")
    ];

    $line = json_encode(
        $record,
        JSON_UNESCAPED_UNICODE |
        JSON_INVALID_UTF8_SUBSTITUTE
    );

    if ($line === false) {
        return false;
    }

    $line .= PHP_EOL;

    return file_put_contents(
        LOG_FILE,
        $line,
        FILE_APPEND | LOCK_EX
    ) === strlen($line);
}


function formatBytes($bytes) {

    if ($bytes >= 1024 * 1024) {
        return round($bytes / (1024 * 1024), 2)
             . " MB";
    }

    if ($bytes >= 1024) {
        return round($bytes / 1024, 2)
             . " KB";
    }

    return $bytes . " Bytes";
}


function getSubmissions() {

    if (!file_exists(LOG_FILE)) {
        return [];
    }

    $handle = fopen(LOG_FILE, "r");

    if ($handle === false) {
        throw new RuntimeException("Unable to read log.");
    }

    if (!flock($handle, LOCK_SH)) {
        fclose($handle);
        throw new RuntimeException("Unable to lock log.");
    }

    $submissions = [];

    while (($line = fgets($handle)) !== false) {

        $record = json_decode($line, true);

        if (is_array($record)) {
            $submissions[] = $record;
        }
    }

    flock($handle, LOCK_UN);
    fclose($handle);

    return array_reverse($submissions);
}
