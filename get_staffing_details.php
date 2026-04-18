<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo '<div class="alert alert-danger">Unauthorized</div>';
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aspironet_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM staffing_requests WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $request = $result->fetch_assoc();
    ?>
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Staffing Request Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Request ID</label>
                            <p class="fw-bold"><code><?php echo htmlspecialchars($request['request_id']); ?></code></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Request Date</label>
                            <p class="fw-bold"><?php echo date('F d, Y h:i A', strtotime($request['request_date'])); ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Company Name</label>
                            <p class="fw-bold"><?php echo htmlspecialchars($request['company_name']); ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Contact Person</label>
                            <p class="fw-bold"><?php echo htmlspecialchars($request['contact_person']); ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Email</label>
                            <p><a href="mailto:<?php echo htmlspecialchars($request['email']); ?>"><?php echo htmlspecialchars($request['email']); ?></a></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Phone</label>
                            <p><a href="tel:<?php echo htmlspecialchars($request['phone']); ?>"><?php echo htmlspecialchars($request['phone']); ?></a></p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Number of Positions</label>
                            <p><?php echo $request['positions']; ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Urgency</label>
                            <p><span class="badge bg-<?php 
                                echo $request['urgency'] == 'immediate' ? 'danger' : 
                                    ($request['urgency'] == 'urgent' ? 'warning' : 'info'); 
                            ?>"><?php echo ucfirst($request['urgency']); ?></span></p>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="text-muted small">Status</label>
                    <p><span class="badge bg-<?php 
                        echo $request['status'] == 'pending' ? 'warning' : 
                            ($request['status'] == 'contacted' ? 'info' :
                                ($request['status'] == 'in_progress' ? 'primary' :
                                    ($request['status'] == 'completed' ? 'success' : 'secondary'))); 
                    ?>"><?php echo ucfirst($request['status']); ?></span></p>
                </div>
                
                <div class="mb-3">
                    <label class="text-muted small">Staffing Needs</label>
                    <div class="card bg-light">
                        <div class="card-body">
                            <?php echo nl2br(htmlspecialchars($request['needs'])); ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
    <?php
} else {
    echo '<div class="alert alert-danger">Request not found</div>';
}
$conn->close();
?>