<?php
require_once '../includes/auth.php';
requireAdminAccess();

$db = new Database();

// Get date range
$date_from = $_GET['date_from'] ?? date('Y-m-01');
$date_to = $_GET['date_to'] ?? date('Y-m-d');

// Validate dates
if (!empty($date_from) && !empty($date_to) && $date_from > $date_to) {
    $temp = $date_from;
    $date_from = $date_to;
    $date_to = $temp;
}

// Get report data
$lead_stats = $db->fetch("
    SELECT 
        COUNT(*) as total_leads,
        SUM(CASE WHEN status = 'new' THEN 1 ELSE 0 END) as new_leads,
        SUM(CASE WHEN status = 'contacted' THEN 1 ELSE 0 END) as contacted_leads,
        SUM(CASE WHEN status = 'scheduled' THEN 1 ELSE 0 END) as scheduled_leads,
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_leads,
        SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_leads,
        SUM(CASE WHEN urgency = 'emergency' THEN 1 ELSE 0 END) as emergency_leads
    FROM leads 
    WHERE DATE(created_at) BETWEEN ? AND ?
", [$date_from, $date_to]);

$lead_sources = $db->fetchAll("
    SELECT source, COUNT(*) as count 
    FROM leads 
    WHERE DATE(created_at) BETWEEN ? AND ?
    GROUP BY source 
    ORDER BY count DESC
", [$date_from, $date_to]);

$service_stats = $db->fetchAll("
    SELECT s.title, COUNT(l.id) as lead_count
    FROM services s 
    LEFT JOIN leads l ON s.id = l.service_id 
        AND DATE(l.created_at) BETWEEN ? AND ?
    GROUP BY s.id 
    ORDER BY lead_count DESC 
    LIMIT 10
", [$date_from, $date_to]);

$daily_leads = $db->fetchAll("
    SELECT DATE(created_at) as date, COUNT(*) as count 
    FROM leads 
    WHERE DATE(created_at) BETWEEN ? AND ?
    GROUP BY DATE(created_at) 
    ORDER BY date
", [$date_from, $date_to]);

$whatsapp_stats = $db->fetch("
    SELECT 
        COUNT(*) as total_messages,
        SUM(CASE WHEN status = 'sent' THEN 1 ELSE 0 END) as sent_messages,
        SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) as delivered_messages,
        SUM(CASE WHEN status = 'read' THEN 1 ELSE 0 END) as read_messages,
        SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed_messages
    FROM whatsapp_queue 
    WHERE DATE(created_at) BETWEEN ? AND ?
", [$date_from, $date_to]);

$page_title = "Reports & Analytics";
include 'admin-header.php';
?>

    <div class="header-bar">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Reports & Analytics</h4>
                <p class="text-muted mb-0">Business intelligence and performance metrics</p>
            </div>
            <button class="btn btn-primary" onclick="window.print()">
                <i class="fas fa-print me-2"></i> Print Report
            </button>
        </div>
    </div>
    
    <!-- Date Range Filter -->
    <div class="table-container mb-3">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">From Date</label>
                <input type="date" class="form-control" name="date_from" value="<?php echo $date_from; ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">To Date</label>
                <input type="date" class="form-control" name="date_to" value="<?php echo $date_to; ?>">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-filter me-2"></i> Apply Filter
                </button>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <a href="reports.php" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-calendar-alt me-2"></i> This Month
                </a>
            </div>
        </form>
    </div>
    
    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <div class="stat-icon bg-primary text-white">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number"><?php echo $lead_stats['total_leads'] ?? 0; ?></div>
                <div class="stat-label">Total Leads</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <div class="stat-icon bg-success text-white">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-number"><?php echo $lead_stats['completed_leads'] ?? 0; ?></div>
                <div class="stat-label">Completed</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <div class="stat-icon bg-danger text-white">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-number"><?php echo $lead_stats['emergency_leads'] ?? 0; ?></div>
                <div class="stat-label">Emergency</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <div class="stat-icon bg-info text-white">
                    <i class="fab fa-whatsapp"></i>
                </div>
                <div class="stat-number"><?php echo $whatsapp_stats['total_messages'] ?? 0; ?></div>
                <div class="stat-label">WhatsApp Sent</div>
            </div>
        </div>
    </div>
    
    <!-- Charts Row -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="table-container">
                <h5 class="fw-bold mb-3">Daily Leads Trend</h5>
                <canvas id="dailyLeadsChart" height="250"></canvas>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="table-container">
                <h5 class="fw-bold mb-3">Lead Sources</h5>
                <canvas id="leadSourcesChart" height="250"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Detailed Reports -->
    <div class="row">
        <div class="col-lg-6">
            <div class="table-container">
                <h5 class="fw-bold mb-3">Service Performance</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-admin">
                        <thead>
                            <tr>
                                <th>Service</th>
                                <th>Leads</th>
                                <th>% of Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($service_stats as $service): 
                                $percentage = $lead_stats['total_leads'] > 0 ? 
                                    round(($service['lead_count'] / $lead_stats['total_leads']) * 100, 1) : 0;
                            ?>
                            <tr>
                                <td><?php echo $service['title']; ?></td>
                                <td><?php echo $service['lead_count']; ?></td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar" role="progressbar" 
                                             style="width: <?php echo $percentage; ?>%">
                                            <?php echo $percentage; ?>%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="table-container">
                <h5 class="fw-bold mb-3">Lead Status Breakdown</h5>
                <div class="row">
                    <div class="col-md-6">
                        <canvas id="leadStatusChart" height="200"></canvas>
                    </div>
                    <div class="col-md-6">
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <span class="badge bg-danger me-2">New</span>
                                <span class="fw-bold"><?php echo $lead_stats['new_leads'] ?? 0; ?></span>
                            </li>
                            <li class="mb-2">
                                <span class="badge bg-warning me-2">Contacted</span>
                                <span class="fw-bold"><?php echo $lead_stats['contacted_leads'] ?? 0; ?></span>
                            </li>
                            <li class="mb-2">
                                <span class="badge bg-primary me-2">Scheduled</span>
                                <span class="fw-bold"><?php echo $lead_stats['scheduled_leads'] ?? 0; ?></span>
                            </li>
                            <li class="mb-2">
                                <span class="badge bg-success me-2">Completed</span>
                                <span class="fw-bold"><?php echo $lead_stats['completed_leads'] ?? 0; ?></span>
                            </li>
                            <li class="mb-2">
                                <span class="badge bg-secondary me-2">Cancelled</span>
                                <span class="fw-bold"><?php echo $lead_stats['cancelled_leads'] ?? 0; ?></span>
                            </li>
                        </ul>
                        
                        <div class="mt-4">
                            <h6>Conversion Rate</h6>
                            <?php 
                            $conversion_rate = $lead_stats['total_leads'] > 0 ? 
                                round(($lead_stats['completed_leads'] / $lead_stats['total_leads']) * 100, 1) : 0;
                            ?>
                            <div class="display-4 fw-bold text-primary"><?php echo $conversion_rate; ?>%</div>
                            <small class="text-muted">Leads to Completed Jobs</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- WhatsApp Statistics -->
    <div class="table-container mt-4">
        <h5 class="fw-bold mb-3">WhatsApp Performance</h5>
        <div class="row">
            <div class="col-md-3 col-6">
                <div class="text-center p-3">
                    <div class="display-4 fw-bold text-success"><?php echo $whatsapp_stats['sent_messages'] ?? 0; ?></div>
                    <div class="text-muted">Sent</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="text-center p-3">
                    <div class="display-4 fw-bold text-primary"><?php echo $whatsapp_stats['delivered_messages'] ?? 0; ?></div>
                    <div class="text-muted">Delivered</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="text-center p-3">
                    <div class="display-4 fw-bold text-info"><?php echo $whatsapp_stats['read_messages'] ?? 0; ?></div>
                    <div class="text-muted">Read</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="text-center p-3">
                    <div class="display-4 fw-bold text-danger"><?php echo $whatsapp_stats['failed_messages'] ?? 0; ?></div>
                    <div class="text-muted">Failed</div>
                </div>
            </div>
        </div>
        
        <?php 
        $delivery_rate = $whatsapp_stats['total_messages'] > 0 ? 
            round(($whatsapp_stats['delivered_messages'] / $whatsapp_stats['total_messages']) * 100, 1) : 0;
        $read_rate = $whatsapp_stats['delivered_messages'] > 0 ? 
            round(($whatsapp_stats['read_messages'] / $whatsapp_stats['delivered_messages']) * 100, 1) : 0;
        ?>
        
        <div class="row mt-3">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Delivery Rate</label>
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: <?php echo $delivery_rate; ?>%">
                            <?php echo $delivery_rate; ?>%
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Read Rate</label>
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-info" role="progressbar" 
                             style="width: <?php echo $read_rate; ?>%">
                            <?php echo $read_rate; ?>%
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php 
include 'admin-sidebar.php';
include 'admin-footer.php'; 
?>

<script>
    // Daily Leads Chart
    const dailyLeadsCtx = document.getElementById('dailyLeadsChart').getContext('2d');
    const dailyLeadsChart = new Chart(dailyLeadsCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode(array_column($daily_leads, 'date')); ?>,
            datasets: [{
                label: 'Leads per Day',
                data: <?php echo json_encode(array_column($daily_leads, 'count')); ?>,
                borderColor: '#0077b6',
                backgroundColor: 'rgba(0, 119, 182, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
    
    // Lead Sources Chart
    const leadSourcesCtx = document.getElementById('leadSourcesChart').getContext('2d');
    const leadSourcesChart = new Chart(leadSourcesCtx, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode(array_column($lead_sources, 'source')); ?>,
            datasets: [{
                data: <?php echo json_encode(array_column($lead_sources, 'count')); ?>,
                backgroundColor: [
                    '#0077b6',
                    '#25D366',
                    '#ff6b35',
                    '#6f42c1',
                    '#20c997'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
    
    // Lead Status Chart
    const leadStatusCtx = document.getElementById('leadStatusChart').getContext('2d');
    const leadStatusChart = new Chart(leadStatusCtx, {
        type: 'pie',
        data: {
            labels: ['New', 'Contacted', 'Scheduled', 'Completed', 'Cancelled'],
            datasets: [{
                data: [
                    <?php echo $lead_stats['new_leads'] ?? 0; ?>,
                    <?php echo $lead_stats['contacted_leads'] ?? 0; ?>,
                    <?php echo $lead_stats['scheduled_leads'] ?? 0; ?>,
                    <?php echo $lead_stats['completed_leads'] ?? 0; ?>,
                    <?php echo $lead_stats['cancelled_leads'] ?? 0; ?>
                ],
                backgroundColor: [
                    '#dc3545',
                    '#ffc107',
                    '#0d6efd',
                    '#198754',
                    '#6c757d'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
    
    // Auto refresh chart data when filters change
    document.querySelector('form').addEventListener('submit', function() {
        // Charts will be re-rendered with new data
    });
</script>