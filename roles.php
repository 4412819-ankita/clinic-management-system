<?php include 'auth_check.php'; ?>
<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Management - Roles</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="main-container">
        <?php include 'sidebar.php'; ?>
        <div class="main-content">
            <header>
                <h2>Roles Management</h2>
            </header>
            <div class="page-content">
                <div class="form-container" style="width: 350px;">
                    <h3>Role Details</h3>
                    <form id="roleForm">
                        <input type="hidden" id="roleId" name="id">
                        <div class="form-group">
                            <label for="role_name">Role Name</label>
                            <input type="text" id="role_name" name="role_name" required>
                        </div>
                    </form>
                </div>
                <div class="data-container">
                    <div class="controls">
                        <button id="addBtn"><i class="fas fa-plus"></i> ADD</button>
                        <button id="saveBtn"><i class="fas fa-save"></i> SAVE</button>
                        <button id="deleteBtn"><i class="fas fa-trash"></i> DELETE</button>
                        <input type="text" id="searchInput" placeholder="Search...">
                    </div>
                    <div class="table-wrapper">
                        <table id="rolesTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Role Name</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data will be loaded via JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Ensure this path is correct -->
    <script src="assets/js/roles.js"></script>
</body>
</html>

