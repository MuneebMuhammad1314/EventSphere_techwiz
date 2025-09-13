<?php
session_start();
include "conn.php"; 
$message = "";


if(isset($_POST['confirm_waitlist'])){
    $waitlist_id = intval($_POST['waitlist_id']);

    
    $stmt = $conn->prepare("
        SELECT ew.user_id, ew.event_id, ud.full_name, ud.enrollment_no, u.email
        FROM event_waitlist ew
        JOIN user_details ud ON ew.user_id = ud.user_id
        JOIN users u ON ew.user_id = u.user_id
        WHERE ew.waitlist_id = ?
    ");
    $stmt->bind_param("i", $waitlist_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();

    if($row){
        $user_id = $row['user_id'];
        $event_id = $row['event_id'];
        $name = $row['full_name'];
        $email = $row['email'];
        $enrollment_no = $row['enrollment_no'];

        
        $conn->begin_transaction();
        try{
            
            $stmt2 = $conn->prepare("UPDATE event_waitlist SET status='confirmed' WHERE waitlist_id=?");
            $stmt2->bind_param("i", $waitlist_id);
            $stmt2->execute();

            
            $stmt3 = $conn->prepare("SELECT attendance_id FROM attendance WHERE enrollment_no=? AND event_id=?");
            $stmt3->bind_param("si", $enrollment_no, $event_id);
            $stmt3->execute();
            $res3 = $stmt3->get_result();

            if($res3->num_rows == 0){
                $stmt4 = $conn->prepare("INSERT INTO attendance (student_id, name, email, enrollment_no, attended, event_id) 
                                         VALUES (?, ?, ?, ?, 0, ?)");
                $stmt4->bind_param("isssi", $user_id, $name, $email, $enrollment_no, $event_id);
                $stmt4->execute();
            }

            $conn->commit();
            $message = "✅ User confirmed from waitlist successfully!";
        } catch(Exception $e){
            $conn->rollback();
            $message = "❌ Error: ".$e->getMessage();
        }
    }
}


$sql = "
    SELECT ew.waitlist_id, ew.status, ew.waitlist_time, ud.full_name, ud.enrollment_no, u.email, e.title AS event_title
    FROM event_waitlist ew
    JOIN user_details ud ON ew.user_id = ud.user_id
    JOIN users u ON ew.user_id = u.user_id
    JOIN events e ON ew.event_id = e.event_id
    ORDER BY ew.waitlist_time ASC
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Event Waitlist - EventSphere</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
  --primary-purple: #6a11cb;
  --secondary-purple: #7e3ff2;
  --dark-purple: #4d089a;
  --light-purple: #f0e6ff;
  --card-bg: rgba(255, 255, 255, 0.95);
  --text-dark: #2d2b55;
  --text-light: #f8f9fa;
  --success-color: #28a745;
  --danger-color: #dc3545;
  --warning-color: #ffc107;
}

body {
  background: linear-gradient(135deg, var(--primary-purple) 0%, var(--dark-purple) 100%);
  font-family: 'Poppins', sans-serif;
  color: var(--text-light);
  min-height: 100vh;
  padding-bottom: 2rem;
}

.page-container {
  background: rgba(255, 255, 255, 0.05);
  backdrop-filter: blur(10px);
  border-radius: 20px;
  padding: 2rem;
  margin-top: 2rem;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
}

.page-title {
  font-weight: 700;
  text-align: center;
  margin-bottom: 2rem;
  color: white;
  text-shadow: 0 2px 4px rgba(0,0,0,0.2);
  position: relative;
  padding-bottom: 15px;
}

.page-title:after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 50%;
  transform: translateX(-50%);
  width: 100px;
  height: 4px;
  background: linear-gradient(90deg, #ff7eee, #7e3ff2);
  border-radius: 2px;
}

.waitlist-card {
  background: var(--card-bg);
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 15px 35px rgba(106, 17, 203, 0.2);
}

.table-header {
  background: linear-gradient(135deg, var(--primary-purple), var(--dark-purple));
  color: white;
  padding: 1.5rem;
  border-top-left-radius: 20px;
  border-top-right-radius: 20px;
}

.table-title {
  font-weight: 600;
  margin: 0;
  display: flex;
  align-items: center;
  gap: 10px;
}

.waitlist-table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
  margin: 0;
}

.waitlist-table thead th {
  background: var(--light-purple);
  color: var(--text-dark);
  font-weight: 600;
  padding: 1.2rem;
  text-align: center;
  border-bottom: 2px solid rgba(106, 17, 203, 0.1);
}

.waitlist-table tbody td {
  padding: 1.2rem;
  text-align: center;
  vertical-align: middle;
  border-bottom: 1px solid rgba(0,0,0,0.05);
  color: var(--text-dark);
}

.waitlist-table tbody tr {
  transition: all 0.2s ease;
}

.waitlist-table tbody tr:hover {
  background: rgba(126, 63, 242, 0.05);
  transform: translateY(-1px);
}

.status-badge {
  padding: 0.6rem 1rem;
  border-radius: 50px;
  font-weight: 500;
  font-size: 0.85rem;
  display: inline-block;
  min-width: 100px;
}

.status-waiting {
  background: rgba(255, 193, 7, 0.15);
  color: var(--warning-color);
}

.status-confirmed {
  background: rgba(40, 167, 69, 0.15);
  color: var(--success-color);
}

.status-cancelled {
  background: rgba(220, 53, 69, 0.15);
  color: var(--danger-color);
}

.btn-confirm {
  background: linear-gradient(135deg, var(--success-color), #20c997);
  color: white;
  border: none;
  border-radius: 8px;
  padding: 0.6rem 1.2rem;
  font-weight: 500;
  transition: all 0.2s;
  box-shadow: 0 4px 10px rgba(40, 167, 69, 0.3);
}

.btn-confirm:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 15px rgba(40, 167, 69, 0.4);
  color: white;
}

.no-waitlist {
  text-align: center;
  padding: 3rem;
  color: var(--text-dark);
}

.no-waitlist i {
  font-size: 4rem;
  color: var(--secondary-purple);
  margin-bottom: 1rem;
}

.no-waitlist h4 {
  color: var(--dark-purple);
  margin-bottom: 0.5rem;
}

.alert {
  border-radius: 12px;
  border: none;
  padding: 1rem 1.5rem;
  margin-bottom: 1.5rem;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  backdrop-filter: blur(10px);
  background: rgba(255, 255, 255, 0.9);
}

/* Responsive */
@media (max-width: 768px) {
  .page-container {
    padding: 1rem;
    margin: 1rem;
    border-radius: 15px;
  }
  
  .waitlist-table thead {
    display: none;
  }
  
  .waitlist-table tbody tr {
    display: block;
    margin-bottom: 1rem;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    background: white;
  }
  
  .waitlist-table tbody td {
    display: block;
    text-align: right;
    padding: 0.75rem;
    position: relative;
    border-bottom: 1px solid #f1f3f7;
  }
  
  .waitlist-table tbody td:before {
    content: attr(data-label);
    position: absolute;
    left: 0.75rem;
    font-weight: 600;
    text-align: left;
    color: var(--secondary-purple);
  }
  
  .waitlist-table tbody td:last-child {
    border-bottom: none;
  }
  
  .waitlist-table tbody tr:hover {
    transform: none;
  }
  
  .status-badge {
    min-width: 80px;
    padding: 0.5rem 0.8rem;
    font-size: 0.8rem;
  }
  
  .btn-confirm {
    padding: 0.5rem 1rem;
    font-size: 0.85rem;
  }
}

@media (max-width: 576px) {
  .page-title {
    font-size: 1.75rem;
  }
  
  .table-header {
    padding: 1.2rem;
  }
}

/* Animation */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

.waitlist-table tbody tr {
  animation: fadeIn 0.4s ease-out;
}
</style>
</head>
<body>
<?php include('header.php'); ?>

<div class="container page-container">
    <h2 class="page-title"><i class="fas fa-clock me-2"></i>Event Waitlist</h2>
    
    <?php if(!empty($message)): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>
    
    <div class="waitlist-card">
        <div class="table-header">
            <h3 class="table-title"><i class="fas fa-list"></i>Waitlist Management</h3>
        </div>
        
        <div class="table-responsive">
            <table class="waitlist-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Enrollment No</th>
                        <th>Event</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td data-label="Name"><?= htmlspecialchars($row['full_name']) ?></td>
                                <td data-label="Email"><?= htmlspecialchars($row['email']) ?></td>
                                <td data-label="Enrollment No"><?= htmlspecialchars($row['enrollment_no']) ?></td>
                                <td data-label="Event"><?= htmlspecialchars($row['event_title']) ?></td>
                                <td data-label="Status">
                                    <?php if($row['status']=='waiting'): ?>
                                        <span class="status-badge status-waiting">Waiting</span>
                                    <?php elseif($row['status']=='confirmed'): ?>
                                        <span class="status-badge status-confirmed">Confirmed</span>
                                    <?php else: ?>
                                        <span class="status-badge status-cancelled">Cancelled</span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Action">
                                    <?php if($row['status']=='waiting'): ?>
                                    <form method="post">
                                        <input type="hidden" name="waitlist_id" value="<?= $row['waitlist_id'] ?>">
                                        <button type="submit" name="confirm_waitlist" class="btn-confirm">
                                            <i class="fas fa-check-circle me-1"></i>Confirm
                                        </button>
                                    </form>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">
                                <div class="no-waitlist">
                                    <i class="fas fa-users-slash"></i>
                                    <h4>No Waitlist Users</h4>
                                    <p class="text-muted">There are currently no users on the waitlist.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>

document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('.btn-confirm');
    
    buttons.forEach(button => {
        button.addEventListener('click', function() {
            
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 200);
        });
    });
    
    
    const tableRows = document.querySelectorAll('.waitlist-table tbody tr');
    tableRows.forEach((row, index) => {
        row.style.animationDelay = `${index * 0.05}s`;
    });
    
    
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});
</script>
</body>
</html>