<?php include 'auth_check.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Management - Tests</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="main-container">
        <?php include 'sidebar.php'; ?>
        <div class="main-content">
            <header><h2>Tests Management</h2></header>
            <main class="page-content">
                <div class="form-panel">
                    <h3>Manage Test</h3>
                    <form id="testForm">
                        <input type="hidden" id="testId" name="id">
                        <label for="testName">Test Name</label>
                        <input type="text" id="testName" name="test_name" required>
                        <div class="form-buttons">
                            <button type="submit" id="saveBtn">SAVE</button>
                            <button type="button" id="clearBtn">CLEAR</button>
                        </div>
                    </form>
                </div>
                <div class="table-panel">
                    <div class="table-controls">
                        <input type="text" id="searchInput" placeholder="Search Tests...">
                    </div>
                    <table id="testsTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Test Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>
    <script src="assets/js/tests.js"></script>
</body>
</html>
