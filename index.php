
<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require_once 'function.php';

if (!isset($_SESSION['employees'])) { $_SESSION['employees'] = []; }

if (isset($_POST['add_emp'])) {
    $_SESSION['employees'][] = [
        'name' => htmlspecialchars($_POST['name']),
        'wage' => (float)$_POST['wage'],
        'regHours' => (float)$_POST['regHours'],
        'overtime_logs' => []
    ];
}

if (isset($_POST['add_ot'])) {
    $id = $_POST['emp_id'];
    if (isset($_SESSION['employees'][$id])) { $_SESSION['employees'][$id]['overtime_logs'][] = (float)$_POST['ot_hrs']; }
}

if (isset($_POST['delete_last_ot'])) {
    $id = $_POST['emp_id_del'];
    if (isset($_SESSION['employees'][$id])) { array_pop($_SESSION['employees'][$id]['overtime_logs']); }
}

if (isset($_POST['reset_all'])) {
    $_SESSION['employees'] = [];
    header("Location: index.php");
    exit();
}

$search = $_GET['search'] ?? '';
$displayList = filterEmployeesByName($_SESSION['employees'], $search);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <div class="container">
    <div class="header">
        <h1>⏱️ Employee Overtime Tracker</h1>
        <p>Track overtime hours, calculate premium pay, and view statistics</p>
    </div
    <meta charset="UTF-8">
    <title>Employee Tracker</title>
    <style>
        :root { --primary: #3b82f6; --danger: #ef4444; --dark: #1e293b; --bg: #f8fafc; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); padding: 20px; }
        .container { max-width: 1100px; margin: auto; }
        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 20px; }
        .card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .stats { display: flex; gap: 15px; margin-bottom: 20px; }
        .stat-item { flex: 1; background: white; padding: 15px; border-radius: 10px; text-align: center; border-top: 4px solid var(--primary); }
        input, select, button { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .btn-blue { background: var(--primary); color: white; border: none; cursor: pointer; }
        .search-area { display: flex; gap: 10px; margin: 20px 0; }
        .search-area input { flex: 4; }
        .search-area button { flex: 1; background: var(--dark); color: white; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; }
        th { background: var(--dark); color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
    </style>
</head>
<body>

       <div class="grid">
        <div class="card">
            <h3>Add Employee</h3>
            <form method="POST">
                <h4>Full Name </h4>
                <input type="text" name="name" placeholder="Name" required>
                  <h4>Hourly Wage</h4>
                <input type="number" name="wage" placeholder="minimum" step="$10" required>
                  <h6>Regular Houres</h6>
                <input type="number" name="regHours" placeholder="Reg Hours" required>
                <button type="submit" name="add_emp" class="btn-blue">➕ Add Employee</button>
            </form>
        </div>

        <div class="card">
            <h3>Log OT</h3>
            <form method="POST">
                <select name="emp_id" required>
                    <option value="">-- Choose --</option>
                    <?php foreach($_SESSION['employees'] as $id => $emp): ?>
                        <option value="<?= $id ?>"><?= $emp['name'] ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="number" name="ot_hrs" placeholder="OT Hours" required>
                <button type="submit" name="add_ot" class="btn-blue">Add over</button>
            </form>
        </div>

        <div class="card">
            <h3>Actions</h3>
            <form method="POST"><button type="submit" name="reset_all" style="background:var(--danger); color:white;">Reset All</button></form>
            <form method="POST">
                <select name="emp_id_del" required>
                    <option value="">-- Choose --</option>
                    <?php foreach($_SESSION['employees'] as $id => $emp): ?>
                        <option value="<?= $id ?>"><?= $emp['name'] ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" name="delete_last_ot" style="background:#f59e0b; color:white;">Delete Last OT</button>
            </form>
        </div>
    </div>

    <form method="GET" class="search-area">
        <input type="text" name="search" placeholder="Search by name..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Search</button>
        
    </form>
<div class="container">
    <h2>⏱️ Overtime Tracker</h2>

    <div class="stats">
        <div class="stat-item"><h3><?= count($_SESSION['employees']) ?></h3><p>Employees</p></div>
        <div class="stat-item"><h3><?= getEmployeeWithMostOvertime($_SESSION['employees']) ?></h3><p>Top OT</p></div>
        <div class="stat-item"><h3>$<?= number_format(calculateTotalOvertimePayout($_SESSION['employees']), 2) ?></h3><p>Total Payout</p></div>
    </div>
    <table>
        <thead>
            <tr><th>Name</th><th>Reg Hours</th><th>Wage</th><th>Total OT</th><th>OT Pay</th><th>Total Wage</th></tr>
        </thead>
        <tbody>
            <?php foreach($displayList as $emp): 
                $otSum = array_sum($emp['overtime_logs']);
                $otPay = calculateOTPay($emp['wage'], $emp['overtime_logs']);
                $total = calculateTotalWage($emp['wage'], $emp['regHours'], $emp['overtime_logs']);
            ?>
            <tr>
                <td><?= $emp['name'] ?></td><td><?= $emp['regHours'] ?></td><td>$<?= number_format($emp['wage'], 2) ?></td>
                <td><?= $otSum ?></td><td>$<?= number_format($otPay, 2) ?></td><td><strong>$<?= number_format($total, 2) ?></strong></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
`