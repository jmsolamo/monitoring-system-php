<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

require_once 'config.php';

// Fetch expenses with joined data
$query = "SELECT e.*, d.name as driver_name, v.plate_number as vehicle_plate, dest.name as destination_name 
          FROM expenses e 
          JOIN drivers d ON e.driver_id = d.id 
          JOIN vehicles v ON e.vehicle_id = v.id 
          JOIN destinations dest ON e.destination_id = dest.id 
          ORDER BY e.date DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Expenses</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; transition: background 0.3s; display: flex; }
        body.dark { background: #1a1a1a; }
        .sidebar { width: 200px; background: white; height: 100vh; position: fixed; left: 0; top: 0; box-shadow: 2px 0 10px rgba(0,0,0,0.1); transition: all 0.3s; z-index: 1000; }
        .sidebar.collapsed { width: 70px; }
        body.dark .sidebar { background: #1f1f1f; border-right: 1px solid #ff6b35; }
        .sidebar-header { padding: 20px; border-bottom: 1px solid #e0e0e0; display: flex; align-items: center; justify-content: space-between; height: 70px; }
        .sidebar.collapsed .sidebar-header h2 { display: none; }
        body.dark .sidebar-header { border-bottom: 1px solid #333; }
        .sidebar-header h2 { color: #ff6b35; font-size: 20px; white-space: nowrap; }
        .hamburger { background: none; border: none; color: #ff6b35; font-size: 24px; cursor: pointer; padding: 5px; }
        .sidebar-menu { padding: 20px 0; }
        .menu-item { padding: 15px 25px; display: flex; align-items: center; gap: 15px; color: #333; text-decoration: none; transition: all 0.3s; cursor: pointer; white-space: nowrap; position: relative; }
        .sidebar.collapsed .menu-item span { display: none; }
        .sidebar.collapsed .menu-item { justify-content: center; padding: 15px; }
        .sidebar.collapsed .menu-item:hover::after { content: attr(data-tooltip); position: absolute; left: 70px; background: #ff6b35; color: white; padding: 8px 12px; border-radius: 5px; white-space: nowrap; z-index: 1001; font-size: 14px; }
        .sidebar.collapsed .menu-item:hover { width: 70px; }
        body.dark .menu-item { color: #fff; }
        .menu-item:hover, .menu-item.active { background: rgba(255,107,53,0.1); border-left: 3px solid #ff6b35; color: #ff6b35; }
        .sidebar.collapsed .menu-item:hover, .sidebar.collapsed .menu-item.active { border-left: none; }
        .sidebar.collapsed .menu-item { overflow: hidden; }
        .menu-item i { font-size: 18px; width: 20px; }
        .main-content { margin-left: 200px; width: calc(100% - 200px); transition: all 0.3s; }
        .main-content.expanded { margin-left: 70px; width: calc(100% - 70px); }
        .navbar { background: white; padding: 15px 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; transition: all 0.3s; height: 70px; position: fixed; top: 0; left: 200px; right: 0; z-index: 999; }
        .main-content.expanded .navbar { left: 70px; }
        body.dark .navbar { background: #1f1f1f; border-bottom: 1px solid #ff6b35; }
        .navbar h1 { color: #ff6b35; font-size: 24px; }
        .navbar-right { display: flex; align-items: center; gap: 20px; }
        .user-info { color: #333; font-weight: 500; }
        body.dark .user-info { color: #fff; }
        .theme-toggle { background: rgba(255,107,53,0.2); border: 2px solid #ff6b35; padding: 8px 12px; border-radius: 50%; cursor: pointer; color: #333; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
        body.dark .theme-toggle { color: #ff6b35; }
        .logout-btn { background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%); color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .logout-btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(255,107,53,0.4); }
        .container { max-width: 100%; margin: 30px auto; padding: 0 20px; margin-top: 100px; position: relative; }
        .page-header { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 30px; transition: all 0.3s; }
        body.dark .page-header { background: #1f1f1f; border: 1px solid #ff6b35; }
        .page-header h2 { color: #333; margin-bottom: 10px; }
        body.dark .page-header h2 { color: #ff6b35; }
        .page-header p { color: #666; }
        body.dark .page-header p { color: #aaa; }
        .table-container { background: white; padding: 0 20px 20px 0; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); overflow-x: auto; max-height: calc(100vh - 200px); overflow-y: auto; }
        body.dark .table-container { background: #1f1f1f; border: 1px solid #333; }
        table { width: 100%; border-collapse: collapse; }
        thead { position: sticky; top: 0; z-index: 10; }
        th { background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%); color: white; padding: 10px; text-align: center; font-weight: 600; white-space: nowrap; font-size: 12px; }
        td { padding: 10px; border-bottom: 1px solid #e0e0e0; color: #333; transition: all 0.3s; white-space: nowrap; font-size: 13px; }
        body.dark td { border-bottom: 1px solid #333; color: #fff; }
        tbody tr { animation: fadeIn 0.5s ease-in; }
        tbody tr:hover { background: rgba(255,107,53,0.1); transform: scale(1.01); box-shadow: 0 2px 8px rgba(255,107,53,0.2); }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .add-btn { background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%); color: white; border: none; padding: 12px 25px; border-radius: 5px; cursor: pointer; font-weight: bold; margin-bottom: 20px; transition: all 0.3s; }
        .add-btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(255,107,53,0.4); }
        .add-btn i { margin-right: 8px; }
        .modal { display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
        .modal-content { background: white; margin: 50px auto; border-radius: 10px; width: 90%; max-width: 800px; max-height: 80vh; overflow: hidden; display: flex; flex-direction: column; }
        body.dark .modal-content { background: #1f1f1f; border: 1px solid #ff6b35; }
        .modal-header { display: flex; justify-content: space-between; align-items: center; padding: 20px 30px; border-bottom: 2px solid #ff6b35; position: sticky; top: 0; background: white; z-index: 10; }
        body.dark .modal-header { background: #1f1f1f; }
        .modal-header h3 { color: #ff6b35; margin: 0; }
        .close { color: #ff6b35; font-size: 28px; font-weight: bold; cursor: pointer; }
        .modal-body { padding: 30px; overflow-y: auto; flex: 1; }
        .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
        .form-group { display: flex; flex-direction: column; }
        .form-group label { color: #333; margin-bottom: 5px; font-size: 14px; }
        body.dark .form-group label { color: #fff; }
        .form-group input { padding: 10px; border: 2px solid #e0e0e0; border-radius: 5px; font-size: 14px; }
        .form-group select { padding: 10px; border: 2px solid #e0e0e0; border-radius: 5px; font-size: 14px; cursor: pointer; }
        body.dark .form-group input, body.dark .form-group select { background: #2d2d2d; border-color: #333; color: #fff; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #ff6b35; }
        .submit-btn { background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%); color: white; border: none; padding: 12px 25px; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 20px; width: 100%; }
        .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(255,107,53,0.4); }
        #detailsModal .modal-content { max-width: 600px; max-height: 85vh; }
        #detailsModal .modal-header { background: white; border-bottom: 1px solid #e0e0e0; }
        body.dark #detailsModal .modal-header { background: #1f1f1f; border-bottom: 1px solid #333; }
        #detailsModal .modal-body { padding: 0; }
        .details-grid { display: grid; grid-template-columns: 1fr; gap: 0; max-height: 60vh; overflow-y: auto; }
        .detail-item { padding: 16px 30px; border-bottom: 1px solid #e0e0e0; display: flex; justify-content: space-between; align-items: center; }
        body.dark .detail-item { border-bottom: 1px solid #333; }
        .detail-item:last-child { border-bottom: none; }
        .detail-item strong { color: #666; font-weight: 500; }
        body.dark .detail-item strong { color: #aaa; }
        .detail-item span { color: #333; font-weight: 600; }
        body.dark .detail-item span { color: #fff; }
        .modal-actions { padding: 20px 30px; border-top: 1px solid #e0e0e0; display: flex; gap: 10px; justify-content: flex-end; }
        body.dark .modal-actions { border-top: 1px solid #333; }
        .edit-btn { background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%); color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .edit-btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(255,107,53,0.4); }
        .delete-btn { background: #dc3545; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .delete-btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(220,53,69,0.4); }
        .filter-bar { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: nowrap; position: sticky; top: 70px; background: #f5f5f5; z-index: 998; padding: 10px 0; }
        body.dark .filter-bar { background: #1a1a1a; }
        .filter-bar input, .filter-bar select { padding: 10px; border: 2px solid #e0e0e0; border-radius: 5px; font-size: 14px; }
        .filter-bar button { padding: 10px 20px; border: 2px solid #ff6b35; background: white; color: #ff6b35; border-radius: 5px; font-size: 14px; cursor: pointer; font-weight: bold; }
        .filter-bar button:hover { background: #ff6b35; color: white; }
        body.dark .filter-bar input, body.dark .filter-bar select { background: #2d2d2d; border-color: #333; color: #fff; }
        .filter-bar input:focus, .filter-bar select:focus { outline: none; border-color: #ff6b35; }
        .search-box { flex: 1; min-width: 250px; }
        .filter-select { min-width: 150px; }
    </style>
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2>Menu</h2>
            <button class="hamburger" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        <div class="sidebar-menu">
            <a href="dashboard.php" class="menu-item" data-tooltip="Dashboard">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="expenses.php" class="menu-item active" data-tooltip="Expenses">
                <i class="fas fa-wallet"></i>
                <span>Expenses</span>
            </a>
            <a href="calendar.php" class="menu-item" data-tooltip="Calendar">
                <i class="fas fa-calendar"></i>
                <span>Calendar</span>
            </a>
            <a href="#" class="menu-item" data-tooltip="Notifications">
                <i class="fas fa-bell"></i>
                <span>Notifications</span>
            </a>
            <a href="#" class="menu-item" data-tooltip="Settings">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
        </div>
    </div>

    <div class="main-content" id="mainContent">
    <nav class="navbar">
        <h1>Enertech System Industries Inc.</h1>
        <div class="navbar-right">
            <span class="user-info">
                <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['username']); ?> (Role: <?php echo htmlspecialchars($_SESSION['role']); ?>)
            </span>
            <button class="theme-toggle" onclick="toggleTheme()" title="Toggle Dark Mode">
                <i class="fas fa-moon" id="themeIcon"></i>
            </button>
            <button class="logout-btn" onclick="logout()"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h2>ACTUAL EXPENSES</h2>
            <p>Track and manage your expenses</p>
        </div>
        
        <button class="add-btn" onclick="openModal()"><i class="fas fa-plus"></i> Add Expense</button>
        
        <div class="filter-bar">
            <input type="text" id="searchBox" class="search-box" placeholder="Search..." onkeyup="filterTable()">
            <input type="date" id="dateFromFilter" class="filter-select" onchange="filterTable()" placeholder="From Date">
            <input type="date" id="dateToFilter" class="filter-select" onchange="filterTable()" placeholder="To Date">
            <select id="driverFilter" class="filter-select" onchange="filterTable()">
                <option value="">All Drivers</option>
            </select>
            <select id="vehicleFilter" class="filter-select" onchange="filterTable()">
                <option value="">All Vehicles</option>
            </select>
            <select id="destinationFilter" class="filter-select" onchange="filterTable()">
                <option value="">All Destinations</option>
            </select>
            <button onclick="resetFilters()"><i class="fas fa-redo"></i> Reset</button>
        </div>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th rowspan="2">DATE</th>
                        <th rowspan="2">DRIVER</th>
                        <th rowspan="2">VEHICLE</th>
                        <th rowspan="2">DEST.</th>
                        <th rowspan="2">JO #</th>
                        <th rowspan="2">TOTAL EXP.</th>
                        <th colspan="2">GASOLINE/DIESEL</th>
                        <th rowspan="2">TOLL/TRANS.</th>
                        <th rowspan="2">PIER EXP.</th>
                        <th colspan="2">REPAIRS AND MAINTENANCE</th>
                        <th rowspan="2">MEALS</th>
                        <th rowspan="2">LOAD</th>
                        <th rowspan="2">CONT.</th>
                        <th rowspan="2">AMT.</th>
                    </tr>
                    <tr>
                        <th>ACT. (L)</th>
                        <th>AMT.</th>
                        <th>PART.</th>
                        <th>AMT.</th>
                    </tr>
                </thead>
                <tbody id="expenseTableBody">
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr onclick='showDetails(<?php echo json_encode($row); ?>)' style="cursor: pointer;">
                        <td><?php echo date('Y-m-d', strtotime($row['date'])); ?></td>
                        <td><?php echo htmlspecialchars($row['driver_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['vehicle_plate']); ?></td>
                        <td><?php echo htmlspecialchars($row['destination_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['jo_number']); ?></td>
                        <td><?php echo number_format($row['total_expenses'], 2); ?></td>
                        <td><?php echo number_format($row['actual_liters'], 2); ?></td>
                        <td><?php echo number_format($row['fuel_amount'], 2); ?></td>
                        <td><?php echo number_format($row['toll_fee'], 2); ?></td>
                        <td><?php echo number_format($row['pier_expenses'], 2); ?></td>
                        <td><?php echo htmlspecialchars($row['particulars']); ?></td>
                        <td><?php echo number_format($row['repair_amount'], 2); ?></td>
                        <td><?php echo number_format($row['meals'], 2); ?></td>
                        <td><?php echo number_format($row['load_amount'], 2); ?></td>
                        <td><?php echo htmlspecialchars($row['contingency']); ?></td>
                        <td><?php echo number_format($row['contingency_amount'], 2); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    </div>

    <div id="expenseModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add New Expense</h3>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <div class="modal-body">
            <form id="expenseForm">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" name="date">
                    </div>
                    <div class="form-group">
                        <label>Driver</label>
                        <select name="driver_id">
                            <option value="">Select Driver</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Vehicle</label>
                        <select name="vehicle_id">
                            <option value="">Select Vehicle</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Destination</label>
                        <select name="destination_id">
                            <option value="">Select Destination</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>JO #</label>
                        <input type="text" name="jo_number">
                    </div>
                    <div class="form-group">
                        <label>Total Expenses</label>
                        <input type="number" step="0.01" name="total_expenses" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="form-group">
                        <label>Actual (L)</label>
                        <input type="number" step="0.01" name="actual_liters">
                    </div>
                    <div class="form-group">
                        <label>Fuel Amount</label>
                        <input type="number" step="0.01" name="fuel_amount" onchange="calculateTotal()">
                    </div>
                    <div class="form-group">
                        <label>Toll Fee/Transpo</label>
                        <input type="number" step="0.01" name="toll_fee" onchange="calculateTotal()">
                    </div>
                    <div class="form-group">
                        <label>Pier Expenses</label>
                        <input type="number" step="0.01" name="pier_expenses" onchange="calculateTotal()">
                    </div>
                    <div class="form-group">
                        <label>Particulars</label>
                        <input type="text" name="particulars">
                    </div>
                    <div class="form-group">
                        <label>Repair Amount</label>
                        <input type="number" step="0.01" name="repair_amount" onchange="calculateTotal()">
                    </div>
                    <div class="form-group">
                        <label>Meals</label>
                        <input type="number" step="0.01" name="meals" onchange="calculateTotal()">
                    </div>
                    <div class="form-group">
                        <label>Load</label>
                        <input type="number" step="0.01" name="load_amount" onchange="calculateTotal()">
                    </div>
                    <div class="form-group">
                        <label>Contingency</label>
                        <input type="text" name="contingency">
                    </div>
                    <div class="form-group">
                        <label>Contingency Amount</label>
                        <input type="number" step="0.01" name="contingency_amount" onchange="calculateTotal()">
                    </div>
                </div>
                <button type="submit" class="submit-btn">Save Expense</button>
            </form>
            </div>
        </div>
    </div>

    <div id="detailsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Expense Details</h3>
                <span class="close" onclick="closeDetailsModal()">&times;</span>
            </div>
            <div class="modal-body">
                <div class="details-grid">
                    <div class="detail-item"><strong>Date:</strong> <span id="detail-date"></span></div>
                    <div class="detail-item"><strong>Driver:</strong> <span id="detail-driver"></span></div>
                    <div class="detail-item"><strong>Vehicle:</strong> <span id="detail-vehicle"></span></div>
                    <div class="detail-item"><strong>Destination:</strong> <span id="detail-destination"></span></div>
                    <div class="detail-item"><strong>JO #:</strong> <span id="detail-jo"></span></div>
                    <div class="detail-item"><strong>Total Expenses:</strong> <span id="detail-total"></span></div>
                    <div class="detail-item"><strong>Actual (L):</strong> <span id="detail-liters"></span></div>
                    <div class="detail-item"><strong>Fuel Amount:</strong> <span id="detail-fuel"></span></div>
                    <div class="detail-item"><strong>Toll Fee/Transpo:</strong> <span id="detail-toll"></span></div>
                    <div class="detail-item"><strong>Pier Expenses:</strong> <span id="detail-pier"></span></div>
                    <div class="detail-item"><strong>Particulars:</strong> <span id="detail-particulars"></span></div>
                    <div class="detail-item"><strong>Repair Amount:</strong> <span id="detail-repair"></span></div>
                    <div class="detail-item"><strong>Meals:</strong> <span id="detail-meals"></span></div>
                    <div class="detail-item"><strong>Load:</strong> <span id="detail-load"></span></div>
                    <div class="detail-item"><strong>Contingency:</strong> <span id="detail-contingency"></span></div>
                    <div class="detail-item"><strong>Contingency Amount:</strong> <span id="detail-contingency-amt"></span></div>
                </div>
                <div class="modal-actions">
                    <button class="edit-btn" onclick="editExpense()"><i class="fas fa-edit"></i> Edit</button>
                    <button class="delete-btn" onclick="deleteExpense()"><i class="fas fa-trash"></i> Delete</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-auth-compat.js"></script>
    <script src="firebase-config.js"></script>
    <script>
        function calculateTotal() {
            const fuelAmount = parseFloat(document.querySelector('input[name="fuel_amount"]').value) || 0;
            const tollFee = parseFloat(document.querySelector('input[name="toll_fee"]').value) || 0;
            const pierExpenses = parseFloat(document.querySelector('input[name="pier_expenses"]').value) || 0;
            const repairAmount = parseFloat(document.querySelector('input[name="repair_amount"]').value) || 0;
            const meals = parseFloat(document.querySelector('input[name="meals"]').value) || 0;
            const loadAmount = parseFloat(document.querySelector('input[name="load_amount"]').value) || 0;
            const contingencyAmount = parseFloat(document.querySelector('input[name="contingency_amount"]').value) || 0;
            
            const total = fuelAmount + tollFee + pierExpenses + repairAmount + meals + loadAmount + contingencyAmount;
            document.querySelector('input[name="total_expenses"]').value = total.toFixed(2);
        }
        
        let dataLoaded = false;
        
        // Load reference data
        async function loadReferenceData() {
            if (dataLoaded) return;
            
            try {
                const drivers = await fetch('get_reference_data.php?type=drivers').then(r => r.json());
                const vehicles = await fetch('get_reference_data.php?type=vehicles').then(r => r.json());
                const destinations = await fetch('get_reference_data.php?type=destinations').then(r => r.json());
                
                const driverSelect = document.querySelector('select[name="driver_id"]');
                drivers.forEach(driver => {
                    const option = document.createElement('option');
                    option.value = driver.id;
                    option.textContent = driver.name;
                    driverSelect.appendChild(option);
                });
                
                const vehicleSelect = document.querySelector('select[name="vehicle_id"]');
                vehicles.forEach(vehicle => {
                    const option = document.createElement('option');
                    option.value = vehicle.id;
                    option.textContent = vehicle.plate_number;
                    vehicleSelect.appendChild(option);
                });
                
                const destinationSelect = document.querySelector('select[name="destination_id"]');
                destinations.forEach(destination => {
                    const option = document.createElement('option');
                    option.value = destination.id;
                    option.textContent = destination.name;
                    destinationSelect.appendChild(option);
                });
                
                dataLoaded = true;
            } catch (error) {
                console.error('Error loading reference data:', error);
            }
        }
        
        function openModal() {
            loadReferenceData();
            document.getElementById('expenseModal').style.display = 'block';
            document.querySelector('.modal-header h3').textContent = 'Add New Expense';
            document.getElementById('expenseForm').reset();
            currentExpenseId = null;
            currentExpenseData = null;
        }
        
        document.getElementById('expenseForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData);
            
            if (currentExpenseId) {
                data.id = currentExpenseId;
            }
            
            try {
                const url = currentExpenseId ? 'update_expense.php' : 'save_expense.php';
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                if (result.success) {
                    alert(currentExpenseId ? 'Expense updated successfully!' : 'Expense saved successfully!');
                    closeModal();
                    currentExpenseId = null;
                    currentExpenseData = null;
                    document.querySelector('.modal-header h3').textContent = 'Add New Expense';
                    location.reload();
                } else {
                    alert('Error: ' + result.error);
                }
            } catch (error) {
                alert('Error saving expense: ' + error.message);
            }
        });
        
        function closeModal() {
            document.getElementById('expenseModal').style.display = 'none';
        }
        
        let currentExpenseId = null;
        let currentExpenseData = null;
        
        function showDetails(data) {
            currentExpenseId = data.id;
            currentExpenseData = data;
            document.getElementById('detail-date').textContent = data.date;
            document.getElementById('detail-driver').textContent = data.driver_name;
            document.getElementById('detail-vehicle').textContent = data.vehicle_plate;
            document.getElementById('detail-destination').textContent = data.destination_name;
            document.getElementById('detail-jo').textContent = data.jo_number;
            document.getElementById('detail-total').textContent = parseFloat(data.total_expenses).toFixed(2);
            document.getElementById('detail-liters').textContent = parseFloat(data.actual_liters).toFixed(2);
            document.getElementById('detail-fuel').textContent = parseFloat(data.fuel_amount).toFixed(2);
            document.getElementById('detail-toll').textContent = parseFloat(data.toll_fee).toFixed(2);
            document.getElementById('detail-pier').textContent = parseFloat(data.pier_expenses).toFixed(2);
            document.getElementById('detail-particulars').textContent = data.particulars || 'N/A';
            document.getElementById('detail-repair').textContent = parseFloat(data.repair_amount).toFixed(2);
            document.getElementById('detail-meals').textContent = parseFloat(data.meals).toFixed(2);
            document.getElementById('detail-load').textContent = parseFloat(data.load_amount).toFixed(2);
            document.getElementById('detail-contingency').textContent = data.contingency || 'N/A';
            document.getElementById('detail-contingency-amt').textContent = parseFloat(data.contingency_amount).toFixed(2);
            document.getElementById('detailsModal').style.display = 'block';
        }
        
        function closeDetailsModal() {
            document.getElementById('detailsModal').style.display = 'none';
        }
        
        async function editExpense() {
            if (!currentExpenseData) return;
            closeDetailsModal();
            await loadReferenceData();
            
            const form = document.getElementById('expenseForm');
            form.querySelector('input[name="date"]').value = currentExpenseData.date;
            form.querySelector('select[name="driver_id"]').value = currentExpenseData.driver_id;
            form.querySelector('select[name="vehicle_id"]').value = currentExpenseData.vehicle_id;
            form.querySelector('select[name="destination_id"]').value = currentExpenseData.destination_id;
            form.querySelector('input[name="jo_number"]').value = currentExpenseData.jo_number || '';
            form.querySelector('input[name="total_expenses"]').value = currentExpenseData.total_expenses || '';
            form.querySelector('input[name="actual_liters"]').value = currentExpenseData.actual_liters || '';
            form.querySelector('input[name="fuel_amount"]').value = currentExpenseData.fuel_amount || '';
            form.querySelector('input[name="toll_fee"]').value = currentExpenseData.toll_fee || '';
            form.querySelector('input[name="pier_expenses"]').value = currentExpenseData.pier_expenses || '';
            form.querySelector('input[name="particulars"]').value = currentExpenseData.particulars || '';
            form.querySelector('input[name="repair_amount"]').value = currentExpenseData.repair_amount || '';
            form.querySelector('input[name="meals"]').value = currentExpenseData.meals || '';
            form.querySelector('input[name="load_amount"]').value = currentExpenseData.load_amount || '';
            form.querySelector('input[name="contingency"]').value = currentExpenseData.contingency || '';
            form.querySelector('input[name="contingency_amount"]').value = currentExpenseData.contingency_amount || '';
            
            document.querySelector('.modal-header h3').textContent = 'Edit Expense';
            document.getElementById('expenseModal').style.display = 'block';
        }
        
        async function deleteExpense() {
            if (!confirm('Are you sure you want to delete this expense?')) return;
            
            try {
                const response = await fetch('delete_expense.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({id: currentExpenseId})
                });
                
                const result = await response.json();
                if (result.success) {
                    alert('Expense deleted successfully!');
                    closeDetailsModal();
                    location.reload();
                } else {
                    alert('Error: ' + result.error);
                }
            } catch (error) {
                alert('Error deleting expense: ' + error.message);
            }
        }
        
        window.onclick = function(event) {
            const expenseModal = document.getElementById('expenseModal');
            const detailsModal = document.getElementById('detailsModal');
            if (event.target == expenseModal) {
                closeModal();
            }
            if (event.target == detailsModal) {
                closeDetailsModal();
            }
        }
        
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            const isCollapsed = sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
            localStorage.setItem('sidebarCollapsed', isCollapsed);
        }
        
        if (localStorage.getItem('sidebarCollapsed') === 'true') {
            document.getElementById('sidebar').classList.add('collapsed');
            document.getElementById('mainContent').classList.add('expanded');
        }
        
        function toggleTheme() {
            document.body.classList.toggle('dark');
            const icon = document.getElementById('themeIcon');
            if (document.body.classList.contains('dark')) {
                icon.className = 'fas fa-sun';
                localStorage.setItem('theme', 'dark');
            } else {
                icon.className = 'fas fa-moon';
                localStorage.setItem('theme', 'light');
            }
        }
        
        if (localStorage.getItem('theme') === 'dark') {
            document.body.classList.add('dark');
            document.getElementById('themeIcon').className = 'fas fa-sun';
        }
        
        async function logout() {
            await auth.signOut();
            window.location.href = 'logout.php';
        }
        
        function populateFilters() {
            const rows = document.querySelectorAll('#expenseTableBody tr');
            const drivers = new Set();
            const vehicles = new Set();
            const destinations = new Set();
            
            rows.forEach(row => {
                drivers.add(row.cells[1].textContent);
                vehicles.add(row.cells[2].textContent);
                destinations.add(row.cells[3].textContent);
            });
            
            const driverFilter = document.getElementById('driverFilter');
            const vehicleFilter = document.getElementById('vehicleFilter');
            const destinationFilter = document.getElementById('destinationFilter');
            
            drivers.forEach(driver => {
                const option = document.createElement('option');
                option.value = driver;
                option.textContent = driver;
                driverFilter.appendChild(option);
            });
            
            vehicles.forEach(vehicle => {
                const option = document.createElement('option');
                option.value = vehicle;
                option.textContent = vehicle;
                vehicleFilter.appendChild(option);
            });
            
            destinations.forEach(destination => {
                const option = document.createElement('option');
                option.value = destination;
                option.textContent = destination;
                destinationFilter.appendChild(option);
            });
        }
        
        function filterTable() {
            const searchBox = document.getElementById('searchBox').value.toLowerCase();
            const dateFrom = document.getElementById('dateFromFilter').value;
            const dateTo = document.getElementById('dateToFilter').value;
            const driverFilter = document.getElementById('driverFilter').value;
            const vehicleFilter = document.getElementById('vehicleFilter').value;
            const destinationFilter = document.getElementById('destinationFilter').value;
            const rows = document.querySelectorAll('#expenseTableBody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const date = row.cells[0].textContent;
                const driver = row.cells[1].textContent;
                const vehicle = row.cells[2].textContent;
                const destination = row.cells[3].textContent;
                
                const matchSearch = text.includes(searchBox);
                const matchDateFrom = !dateFrom || date >= dateFrom;
                const matchDateTo = !dateTo || date <= dateTo;
                const matchDriver = !driverFilter || driver === driverFilter;
                const matchVehicle = !vehicleFilter || vehicle === vehicleFilter;
                const matchDestination = !destinationFilter || destination === destinationFilter;
                
                row.style.display = matchSearch && matchDateFrom && matchDateTo && matchDriver && matchVehicle && matchDestination ? '' : 'none';
            });
        }
        
        function resetFilters() {
            document.getElementById('searchBox').value = '';
            document.getElementById('dateFromFilter').value = '';
            document.getElementById('dateToFilter').value = '';
            document.getElementById('driverFilter').value = '';
            document.getElementById('vehicleFilter').value = '';
            document.getElementById('destinationFilter').value = '';
            filterTable();
        }
        
        populateFilters();
    </script>
</body>
</html>
