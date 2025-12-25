<?php
// Database connection
require 'db_connection.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add new ailment
    if (isset($_POST['add_ailment'])) {
        $ailment_name = $con->real_escape_string($_POST['ailment_name']);
        $symptoms = $con->real_escape_string($_POST['symptoms']);
        $treatment = $con->real_escape_string($_POST['treatment']);
        
        $sql = "INSERT INTO ailment_tab (ailment_name, symptoms, treatment) 
                VALUES ('$ailment_name', '$symptoms', '$treatment')";
        
        if ($con->query($sql) === TRUE) {
            $message = "Ailment added successfully!";
        } else {
            $error = "Error adding ailment: " . $con->error;
        }
    }
    
    // Delete ailment
    if (isset($_POST['delete_ailment'])) {
        $ailment_id = intval($_POST['ailment_id']);
        
        $sql = "DELETE FROM ailment_tab WHERE ailment_id = $ailment_id";
        
        if ($con->query($sql) === TRUE) {
            $message = "Ailment deleted successfully!";
        } else {
            $error = "Error deleting ailment: " . $con->error;
        }
    }
}

// Fetch ailment records
$sql = "SELECT * FROM ailment_tab";
$result = $con->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ailment Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap for styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-container {
            background-color: #f8f9fa;
            border-radius: 5px;
            padding: 20px;
            margin-bottom: 30px;
        }
        .action-btn {
            white-space: nowrap;
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4 text-center">Ailment Management</h2>
    
    <!-- Display messages -->
    <?php if (isset($message)): ?>
        <div class="alert alert-success"><?= $message ?></div>
    <?php endif; ?>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    
    <!-- Add Ailment Button (triggers form display) -->
    <div class="text-center mb-4">
        <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#addAilmentForm">
            Add New Ailment
        </button>
    </div>
    
    <!-- Add Ailment Form (Collapsed by default) -->
    <div class="collapse form-container mb-5" id="addAilmentForm">
        <h3 class="mb-3">Add New Ailment</h3>
        <form method="POST" action="">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="ailment_name" class="form-label">Ailment Name</label>
                    <input type="text" class="form-control" id="ailment_name" name="ailment_name" required>
                </div>
                <div class="col-md-6">
                    <label for="symptoms" class="form-label">Symptoms</label>
                    <textarea class="form-control" id="symptoms" name="symptoms" rows="1" required></textarea>
                </div>
                <div class="col-12">
                    <label for="treatment" class="form-label">Treatment</label>
                    <textarea class="form-control" id="treatment" name="treatment" rows="3" required></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" name="add_ailment" class="btn btn-primary">Submit</button>
                    <button type="button" class="btn btn-secondary" data-bs-toggle="collapse" data-bs-target="#addAilmentForm">Cancel</button>
                </div>
            </div>
        </form>
    </div>

    <!-- List of Ailments -->
    <h3 class="mb-3 text-center">List of Ailments</h3>
    <?php if ($result && $result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Ailment Name</th>
                        <th>Symptoms</th>
                        <th>Treatment</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['ailment_id']) ?></td>
                            <td><?= htmlspecialchars($row['ailment_name']) ?></td>
                            <td><?= nl2br(htmlspecialchars($row['symptoms'])) ?></td>
                            <td><?= nl2br(htmlspecialchars($row['treatment'])) ?></td>
                            <td class="action-btn">
                                <form method="POST" action="" style="display: inline;">
                                    <input type="hidden" name="ailment_id" value="<?= $row['ailment_id'] ?>">
                                    <button type="submit" name="delete_ailment" class="btn btn-danger btn-sm" 
                                        onclick="return confirm('Are you sure you want to delete this ailment?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">No ailment records found.</div>
    <?php endif; ?>
</div>

<!-- Bootstrap JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$con->close();
?>