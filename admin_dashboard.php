<?php
// Connect to database
include 'db_connection.php';

// Handle delete doctor request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_doctor') {
    $id = $_POST['id'];
    $sql = "DELETE FROM doc_tb WHERE id = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    $result = mysqli_stmt_execute($stmt);
    
    if ($result) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($con)]);
    }
    exit;
}

// Handle delete user request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_user') {
    $id = $_POST['id'];
    $sql = "DELETE FROM users WHERE id = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    $result = mysqli_stmt_execute($stmt);
    
    if ($result) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($con)]);
    }
    exit;
}

// Handle delete message request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_message') {
    $id = $_POST['id'];
    $sql = "DELETE FROM msg_tab WHERE id = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    $result = mysqli_stmt_execute($stmt);
    
    if ($result) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($con)]);
    }
    exit;
}

// Handle reply to message request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'reply_message') {
    $id = $_POST['id'];
    $reply = $_POST['reply'];
    
    $sql = "UPDATE msg_tab SET Reply = ?, Status = 'Replied', Date_replied = NOW() WHERE id = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "si", $reply, $id);
    $result = mysqli_stmt_execute($stmt);
    
    if ($result) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($con)]);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">

  <!-- Bootstrap & Font Awesome -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css"/>

  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f8f9fa;
    }

    .top-bar {
      background-color: #343a40;
      color: #fff;
      padding: 15px;
      text-align: center;
      font-size: 1.5rem;
      font-weight: bold;
      position: sticky;
      top: 0;
      z-index: 999;
    }

    .sidebar {
      background-color: #343a40;
      color: #fff;
      height: 100vh;
      position: fixed;
      top: 60px;
      left: 0;
      width: 220px;
      padding: 20px 10px;
      display: flex;
      flex-direction: column;
      align-items: center;
      z-index: 1000;
      overflow-y: auto;
    }

    .sidebar h2 {
      font-size: 1.2rem;
      margin-bottom: 30px;
    }

    .sidebar a {
      color: #fff;
      display: block;
      margin: 10px 0;
      text-decoration: none;
      width: 100%;
      padding: 8px 15px;
      border-radius: 5px;
      transition: all 0.3s;
    }

    .sidebar a:hover {
      background-color: rgba(255, 255, 255, 0.1);
      transform: translateX(5px);
    }

    .sidebar a i {
      margin-right: 10px;
      width: 20px;
      text-align: center;
    }

    .main-content {
      margin-left: 230px;
      padding: 30px;
      margin-top: 60px;
    }

    .card {
      border: none;
      border-radius: 10px;
      transition: all 0.3s;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      height: 100%;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .card i {
      font-size: 36px;
      margin-bottom: 10px;
    }

    .btn-action {
      margin-top: 10px;
      width: 100%;
    }

    .print-button {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background-color: #007bff;
      color: #fff;
      padding: 10px 20px;
      border: none;
      border-radius: 50px;
      cursor: pointer;
      z-index: 999;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .action-buttons {
      white-space: nowrap;
    }

    .action-buttons .btn {
      margin: 2px;
    }

    .doctor-img {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border-radius: 50%;
      border: 2px solid #fff;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .reply-textarea {
      min-height: 150px;
    }

    /* Responsive styles */
    @media (max-width: 1199px) {
      .sidebar {
        width: 200px;
      }
      .main-content {
        margin-left: 200px;
      }
    }

    @media (max-width: 991px) {
      .sidebar {
        width: 180px;
        padding: 15px 5px;
      }
      .main-content {
        margin-left: 180px;
      }
    }

    @media (max-width: 767px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
        top: 0;
        flex-direction: row;
        flex-wrap: wrap;
        justify-content: center;
        padding: 10px;
      }
      .sidebar h2 {
        display: none;
      }
      .sidebar a {
        display: inline-block;
        width: auto;
        margin: 5px;
        padding: 8px 12px;
        font-size: 0.9rem;
      }
      .main-content {
        margin-left: 0;
        padding: 20px 15px;
        margin-top: 20px;
      }
      .top-bar {
        position: relative;
      }
    }

    @media (max-width: 575px) {
      .top-bar {
        font-size: 1.2rem;
        padding: 10px;
      }

      .card {
        margin-bottom: 15px;
      }

      .col-sm-6,
      .col-md-4,
      .col-lg-3 {
        flex: 0 0 100%;
        max-width: 100%;
      }

      .modal-dialog {
        width: 95% !important;
        margin: 10px auto;
      }

      .table-responsive {
        overflow-x: auto;
      }

      .doctor-img {
        width: 50px;
        height: 50px;
      }

      .action-buttons .btn {
        display: block;
        width: 100%;
        margin-bottom: 5px;
      }
    }

    /* Animation for loading */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    .fade-in {
      animation: fadeIn 0.3s ease-out forwards;
    }
  </style>
</head>
<body>

<!-- Top Bar -->
<div class="top-bar">
  First Aid Response System Admin Dashboard
</div>

<!-- Sidebar -->
<div class="sidebar">
  <h2>Welcome Admin</h2>
   <a href="view_ailment.php"><i class="fas fa-user-plus"></i> Add/Remove Ailment</a>
  <a href="reg.php"><i class="fas fa-user-plus"></i> Add Doctors</a>
  <a href="#" data-toggle="modal" data-target="#usersModal" onclick="loadUsers()"><i class="fas fa-users"></i> View Users</a>
  <a href="#" data-toggle="modal" data-target="#doctorsModal" onclick="loadDoctors()"><i class="fas fa-user-md"></i> View Doctors</a>
  <a href="#" data-toggle="modal" data-target="#chatsModal" onclick="loadChats()"><i class="fas fa-comments"></i> View Chats</a>
  <a href="admin_logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="main-content">
  <div class="row">
    <!-- Add Doctors -->
    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
      <div class="card text-center p-4 fade-in">
        <i class="fas fa-user-plus text-primary"></i>
        <h5>Add Doctors</h5>
        <a href="reg.php" class="btn btn-outline-primary btn-sm btn-action">Add New</a>
      </div>
    </div>

    <!-- View Users -->
    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
      <div class="card text-center p-4 fade-in">
        <i class="fas fa-users text-success"></i>
        <h5>View Users</h5>
        <button class="btn btn-outline-success btn-sm btn-action" data-toggle="modal" data-target="#usersModal" onclick="loadUsers()">Open</button>
      </div>
    </div>

    <!-- View Doctors -->
    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
      <div class="card text-center p-4 fade-in">
        <i class="fas fa-user-md text-warning"></i>
        <h5>View Doctors</h5>
        <button class="btn btn-outline-warning btn-sm btn-action" data-toggle="modal" data-target="#doctorsModal" onclick="loadDoctors()">Open</button>
      </div>
    </div>

    <!-- View Chats -->
    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
      <div class="card text-center p-4 fade-in">
        <i class="fas fa-comments text-danger"></i>
        <h5>View Chats</h5>
        <button class="btn btn-outline-danger btn-sm btn-action" data-toggle="modal" data-target="#chatsModal" onclick="loadChats()">Open</button>
      </div>
    </div>
  </div>
</div>

<!-- Users Modal -->
<div class="modal fade" id="usersModal" tabindex="-1" role="dialog" aria-labelledby="usersModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="usersModalLabel">All Users</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="usersData">
        <div class="text-center py-4">
          <div class="spinner-border text-success" role="status">
            <span class="sr-only">Loading...</span>
          </div>
          <p class="mt-2">Loading users...</p>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <a href="user_register.php" class="btn btn-primary">Add New User</a>
      </div>
    </div>
  </div>
</div>

<!-- Doctors Modal -->
<div class="modal fade" id="doctorsModal" tabindex="-1" role="dialog" aria-labelledby="doctorsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
      <div class="modal-header bg-warning text-white">
        <h5 class="modal-title" id="doctorsModalLabel">All Doctors</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="doctorsData">
        <div class="text-center py-4">
          <div class="spinner-border text-warning" role="status">
            <span class="sr-only">Loading...</span>
          </div>
          <p class="mt-2">Loading doctors...</p>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <a href="reg.php" class="btn btn-primary">Add New Doctor</a>
      </div>
    </div>
  </div>
</div>

<!-- Chats Modal -->
<div class="modal fade" id="chatsModal" tabindex="-1" role="dialog" aria-labelledby="chatsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="chatsModalLabel">All Messages</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="chatsData">
        <div class="text-center py-4">
          <div class="spinner-border text-danger" role="status">
            <span class="sr-only">Loading...</span>
          </div>
          <p class="mt-2">Loading messages...</p>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Reply Modal -->
<div class="modal fade" id="replyModal" tabindex="-1" role="dialog" aria-labelledby="replyModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="replyModalLabel">Reply to Message</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="replyForm">
          <input type="hidden" id="messageId" name="messageId">
          <div class="form-group">
            <label for="replyMessage">Your Reply:</label>
            <textarea class="form-control reply-textarea" id="replyMessage" name="replyMessage" required></textarea>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" onclick="submitReply()">Send Reply</button>
      </div>
    </div>
  </div>
</div>

<!-- Print Button -->
<button class="print-button" onclick="window.print()"><i class="fas fa-print"></i> Print</button>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.min.js"></script>

<script>
  function loadUsers() {
    $('#usersData').html(`
      <div class="text-center py-4">
        <div class="spinner-border text-success" role="status">
          <span class="sr-only">Loading...</span>
        </div>
        <p class="mt-2">Loading users...</p>
      </div>
    `);

    $.ajax({
      url: '', // This page itself
      type: 'POST',
      data: { action: 'fetch_users' },
      success: function(response) {
        $('#usersData').html(response);
      },
      error: function() {
        $('#usersData').html(`
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            Failed to load users. Please try again.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
        `);
      }
    });
  }

  function loadDoctors() {
    $('#doctorsData').html(`
      <div class="text-center py-4">
        <div class="spinner-border text-warning" role="status">
          <span class="sr-only">Loading...</span>
        </div>
        <p class="mt-2">Loading doctors...</p>
      </div>
    `);

    $.ajax({
      url: '', // This page itself
      type: 'POST',
      data: { action: 'fetch_doctors' },
      success: function(response) {
        $('#doctorsData').html(response);
      },
      error: function() {
        $('#doctorsData').html(`
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            Failed to load doctors. Please try again.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
        `);
      }
    });
  }

  function loadChats() {
    $('#chatsData').html(`
      <div class="text-center py-4">
        <div class="spinner-border text-danger" role="status">
          <span class="sr-only">Loading...</span>
        </div>
        <p class="mt-2">Loading messages...</p>
      </div>
    `);

    $.ajax({
      url: '', // This page itself
      type: 'POST',
      data: { action: 'fetch_messages' },
      success: function(response) {
        $('#chatsData').html(response);
      },
      error: function() {
        $('#chatsData').html(`
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            Failed to load messages. Please try again.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
        `);
      }
    });
  }

  function deleteUser(id) {
    if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
      $.ajax({
        url: '',
        type: 'POST',
        data: { 
          action: 'delete_user',
          id: id
        },
        success: function(response) {
          var result = JSON.parse(response);
          if (result.success) {
            // Show success message
            $('#usersData').prepend(`
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                User deleted successfully
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
            `);
            // Refresh the list after a short delay
            setTimeout(loadUsers, 1000);
          } else {
            $('#usersData').prepend(`
              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                Error: ${result.error}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
            `);
          }
        },
        error: function() {
          $('#usersData').prepend(`
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              Failed to delete user. Please try again.
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          `);
        }
      });
    }
  }

  function deleteDoctor(id) {
    if (confirm('Are you sure you want to delete this doctor? This action cannot be undone.')) {
      $.ajax({
        url: '',
        type: 'POST',
        data: { 
          action: 'delete_doctor',
          id: id
        },
        success: function(response) {
          var result = JSON.parse(response);
          if (result.success) {
            // Show success message
            $('#doctorsData').prepend(`
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                Doctor deleted successfully
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
            `);
            // Refresh the list after a short delay
            setTimeout(loadDoctors, 1000);
          } else {
            $('#doctorsData').prepend(`
              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                Error: ${result.error}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
            `);
          }
        },
        error: function() {
          $('#doctorsData').prepend(`
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              Failed to delete doctor. Please try again.
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          `);
        }
      });
    }
  }

  function deleteMessage(id) {
    if (confirm('Are you sure you want to delete this message? This action cannot be undone.')) {
      $.ajax({
        url: '',
        type: 'POST',
        data: { 
          action: 'delete_message',
          id: id
        },
        success: function(response) {
          var result = JSON.parse(response);
          if (result.success) {
            // Show success message
            $('#chatsData').prepend(`
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                Message deleted successfully
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
            `);
            // Refresh the list after a short delay
            setTimeout(loadChats, 1000);
          } else {
            $('#chatsData').prepend(`
              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                Error: ${result.error}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
            `);
          }
        },
        error: function() {
          $('#chatsData').prepend(`
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              Failed to delete message. Please try again.
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          `);
        }
      });
    }
  }

  function openReplyModal(id) {
    $('#messageId').val(id);
    $('#replyMessage').val('');
    $('#replyModal').modal('show');
  }

  function submitReply() {
    var id = $('#messageId').val();
    var reply = $('#replyMessage').val();
    
    if (!reply) {
      alert('Please enter your reply');
      return;
    }
    
    $.ajax({
      url: '',
      type: 'POST',
      data: { 
        action: 'reply_message',
        id: id,
        reply: reply
      },
      success: function(response) {
        var result = JSON.parse(response);
        if (result.success) {
          $('#replyModal').modal('hide');
          // Show success message
          $('#chatsData').prepend(`
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              Reply sent successfully
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          `);
          // Refresh the list after a short delay
          setTimeout(loadChats, 1000);
        } else {
          alert('Error: ' + result.error);
        }
      },
      error: function() {
        alert('Failed to send reply. Please try again.');
      }
    });
  }
</script>

<?php
// Inline AJAX response handling for doctors
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'fetch_doctors') {
    $sql = "SELECT * FROM doc_tb ORDER BY id DESC";
    $result = mysqli_query($con, $sql);
    
    // Check if query was successful
    if ($result === false) {
        // Query failed - show error
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Error: ' . mysqli_error($con) . '
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>';
        exit;
    }
    
    if (mysqli_num_rows($result) > 0) {
        echo '<div class="table-responsive">';
        echo '<table class="table table-bordered table-hover">
                <thead class="thead-dark">
                  <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Specialization</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>';
        $count = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<tr>
                    <td>' . $count++ . '</td>
                    <td class="text-center"><img src="../upload/' . htmlspecialchars($row['image']) . '" alt="Doctor" class="doctor-img"></td>
                    <td>' . htmlspecialchars($row['Name']) . '</td>
                    <td>' . htmlspecialchars($row['D_email']) . '</td>
                    <td>' . htmlspecialchars($row['Phone']) . '</td>
                    <td>' . htmlspecialchars($row['Specialization']) . '</td>
                    <td class="action-buttons">
                      <button class="btn btn-sm btn-danger" onclick="deleteDoctor(' . $row['id'] . ')">
                        <i class="fas fa-trash"></i> Delete
                      </button>
                    </td>
                  </tr>';
        }
        echo '</tbody></table></div>';
    } else {
        echo '<div class="alert alert-info">No doctors found in the database.</div>';
    }
    exit;
}

// Inline AJAX response handling for users
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'fetch_users') {
    $sql = "SELECT id, Name, Phone, Email FROM user_table ORDER BY id DESC";
    $result = mysqli_query($con, $sql);
    
    // Check if query was successful
    if ($result === false) {
        // Query failed - show error
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Error: ' . mysqli_error($con) . '
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>';
        exit;
    }
    
    if (mysqli_num_rows($result) > 0) {
        echo '<div class="table-responsive">';
        echo '<table class="table table-bordered table-hover">
                <thead class="thead-dark">
                  <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>';
        $count = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<tr>
                    <td>' . $count++ . '</td>
                    <td>' . htmlspecialchars($row['Name']) . '</td>
                    <td>' . htmlspecialchars($row['Phone']) . '</td>
                    <td>' . htmlspecialchars($row['Email']) . '</td>
                    <td class="action-buttons">
                      <button class="btn btn-sm btn-danger" onclick="deleteUser(' . $row['id'] . ')">
                        <i class="fas fa-trash"></i> Delete
                      </button>
                    </td>
                  </tr>';
        }
        echo '</tbody></table></div>';
    } else {
        echo '<div class="alert alert-info">No users found in the database.</div>';
    }
    exit;
}

// Inline AJAX response handling for messages
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'fetch_messages') {
    $sql = "SELECT * FROM msg_tab ORDER BY Date_sent DESC";
    $result = mysqli_query($con, $sql);
    
    // Check if query was successful
    if ($result === false) {
        // Query failed - show error
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Error: ' . mysqli_error($con) . '
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>';
        exit;
    }
    
    if (mysqli_num_rows($result) > 0) {
        echo '<div class="table-responsive">';
        echo '<table class="table table-bordered table-hover">
                <thead class="thead-dark">
                  <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Doctor Email</th>
                    <th>Address</th>
                    <th>Message</th>
                    <th>Reply</th>
                    <th>Date Sent</th>
                    <th>Status</th>
                    <th>Date Replied</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>';
        $count = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<tr>
                    <td>' . $count++ . '</td>
                    <td>' . htmlspecialchars($row['Name']) . '</td>
                    <td>' . htmlspecialchars($row['Phone']) . '</td>
                    <td>' . htmlspecialchars($row['Email']) . '</td>
                    <td>' . htmlspecialchars($row['D_email']) . '</td>
                    <td>' . htmlspecialchars($row['Address']) . '</td>
                    <td>' . htmlspecialchars($row['Message']) . '</td>
                    <td>' . htmlspecialchars($row['Reply']) . '</td>
                    <td>' . htmlspecialchars($row['Date_sent']) . '</td>
                    <td><span class="badge ' . ($row['Status'] == 'Replied' ? 'badge-success' : 'badge-warning') . '">' . htmlspecialchars($row['Status']) . '</span></td>
                    <td>' . htmlspecialchars($row['Date_replied']) . '</td>
                    <td class="action-buttons">
                      <button class="btn btn-sm btn-primary" onclick="openReplyModal(' . $row['id'] . ')">
                        <i class="fas fa-reply"></i> Reply
                      </button>
                      <button class="btn btn-sm btn-danger" onclick="deleteMessage(' . $row['id'] . ')">
                        <i class="fas fa-trash"></i> Delete
                      </button>
                    </td>
                  </tr>';
        }
        echo '</tbody></table></div>';
    } else {
        echo '<div class="alert alert-info">No messages found in the database.</div>';
    }
    exit;
}
?>

</body>
</html>