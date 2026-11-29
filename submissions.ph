
<?php

require_once "functions.php";

$error = "";

try {

    $submissions = getSubmissions();

} catch (RuntimeException $exception) {

    $submissions = [];
    $error = "Unable to load submissions.";
}

$totalFiles = count($submissions);

$totalSize = 0;

foreach ($submissions as $submission) {
    $totalSize += (int) $submission["size"];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Submitted Assignments</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container wide">

    <header>

        <span class="tag">WEB DEVELOPMENT II</span>

        <h1>Submitted Assignments</h1>

        <p>Student Assignment Management</p>

    </header>

    <nav>

        <a href="index.php">
            Submit Assignment
        </a>

        <a href="submissions.php" class="active">
            View Submissions
        </a>

    </nav>

    <main>

        <?php if ($error !== ""): ?>

            <div class="error-box">
                <?= e($error) ?>
            </div>

        <?php endif; ?>

        <div class="stats">

            <div class="stat-card">

                <p>Total Submissions</p>

                <h2><?= $totalFiles ?></h2>

            </div>

            <div class="stat-card">

                <p>Total File Size</p>

                <h2><?= e(formatBytes($totalSize)) ?></h2>

            </div>

            <div class="stat-card">

                <p>Allowed File Type</p>

                <h2>PDF</h2>

            </div>

        </div>

        <h2>Assignment Records</h2>

        <p class="description">
            View all submitted student assignments.
        </p>

        <?php if (empty($submissions)): ?>

            <div class="empty-state">

                <h3>No submissions found</h3>

                <p>Submitted assignments will appear here.</p>

                <a href="index.php" class="button">
                    Submit an Assignment
                </a>

            </div>

        <?php else: ?>

            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>
                            <th>#</th>
                            <th>Student ID</th>
                            <th>Student Name</th>
                            <th>Subject</th>
                            <th>Original File</th>
                            <th>Stored Filename</th>
                            <th>Size</th>
                            <th>Submitted At</th>
                            <th>Status</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach (
                            $submissions as $index => $item
                        ): ?>

                            <?php

                            $storedName = $item["stored_name"];

                            $validName = preg_match(
                                '/\A[a-f0-9]{32}\.pdf\z/',
                                $storedName
                            );

                            $exists = $validName &&
                                is_file(
                                    UPLOAD_DIR . "/" . $storedName
                                );

                            ?>

                            <tr>

                                <td><?= $index + 1 ?></td>

                                <td>
                                    <?= e($item["student_id"]) ?>
                                </td>

                                <td>
                                    <?= e($item["name"]) ?>
                                </td>

                                <td>
                                    <?= e($item["subject"]) ?>
                                </td>

                                <td>
                                    <?= e($item["original_name"]) ?>
                                </td>

                                <td class="filename">
                                    <?= e($storedName) ?>
                                </td>

                                <td>
                                    <?= e(formatBytes($item["size"])) ?>
                                </td>

                                <td>
                                    <?= e($item["submitted_at"]) ?>
                                </td>

                                <td>

                                    <?php if ($exists): ?>

                                        <span class="status">
                                            Submitted
                                        </span>

                                    <?php else: ?>

                                        <span class="missing">
                                            Missing
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </main>

    <footer>

        Web Development II | Lecture 04 | PHP Mini Project

    </footer>

</div>

</body>

</html>
