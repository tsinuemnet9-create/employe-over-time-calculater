
<?php
session_start();

// 1. መጀመሪያ ሴሽኑን ማስጀመር
if (!isset($_SESSION['employees'])) {
    $_SESSION['employees'] = [];
}

// 2. ረዳት ፈንክሽኖች
function calculateOTPay($wage, $otHours) {
    return $wage * 1.5 * $otHours;
}

function calculateTotalWage($wage, $regHours, $otHours) {
    $regPay = $wage * $regHours;
    $otPay = calculateOTPay($wage, $otHours);
    return $regPay + $otPay;
}

function getTopEarner($employees) {
    if (empty($employees)) return "None";
    $maxOT = -1;
    $name = "None";
    foreach ($employees as $emp) {
        if ($emp['otHours'] > $maxOT) {
            $maxOT = $emp['otHours'];
            $name = $emp['name'];
        }
    }
    return $name;
}

// 3. ድርጊቶችን (Actions) ማስተናገድ
// ሀ. መረጃን ሙሉ በሙሉ ለማጥፋት (Reset)
if (isset($_GET['action']) && $_GET['action'] == 'reset') {
    $_SESSION['employees'] = [];
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// ለ. ሰራተኛ ለመመዝገብ
if (isset($_POST['add_emp'])) {
    $_SESSION['employees'][] = [
        'name' => htmlspecialchars($_POST['name']),
        'wage' => (float)$_POST['wage'],
        'regHours' => (float)$_POST['regHours'],
        'otHours' => 0,
        'ot_history' => [] // የመጨረሻውን ለመሰረዝ እንዲመቸን ታሪክ መያዝ
    ];
}

// ሐ. ትርፍ ሰዓት ለመመዝገብ
if (isset($_POST['add_ot'])) {
    $id = $_POST['emp_id'];
    $hrs = (float)$_POST['ot_hrs'];
    if (isset($_SESSION['employees'][$id])) {
        $_SESSION['employees'][$id]['otHours'] += $hrs;
        $_SESSION['employees'][$id]['ot_history'][] = $hrs; // ታሪኩን መመዝገብ
    }
}

// መ. የመጨረሻውን ትርፍ ሰዓት ለመሰረዝ (Delete Last Entry)
if (isset($_POST['delete_last_ot'])) {
    $id = $_POST['emp_id_del'];
    if (isset($_SESSION['employees'][$id]) && !empty($_SESSION['employees'][$id]['ot_history'])) {
        $last_val = array_pop($_SESSION['employees'][$id]['ot_history']); // የመጨረሻውን ታሪክ ማውጣት
        $_SESSION['employees'][$id]['otHours'] -= $last_val; // ከጠቅላላው መቀነስ
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Overtime Tracker</title>
    <style>
        :root { --primary: #3b82f6; --danger: #ef4444; --warning: #f59e0b; --dark: #1e293b; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f1f5f9; padding: 30px; color: #333; }
        .container { max-width: 1100px; margin: auto; }
        .header { background: white; padding: 20px; border-radius: 12px; margin-bottom: 25px; border-left: 5px solid var(--primary); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        h3 { margin-top: 0; color: var(--dark); font-size: 1.1rem; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        input, select { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; transition: 0.3s; margin-top: 5px; }
        .btn-add { background: var(--primary); color: white; }
        .btn-reset { background: var(--danger); color: white; }
        .btn-delete { background: var(--warning); color: white; }
        .table-card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { background: var(--dark); color: white; padding: 15px; text-align: left; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; }
 .stats { display: flex; gap: 20px; margin-bottom: 25px; }
        .stat-item { flex: 1; background: white; padding: 20px; border-radius: 12px; text-align: center; border-top: 4px solid var(--primary); }
        .stat-val { display: block; font-size: 1.5rem; font-weight: bold; color: var(--dark); }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>⏱️ Employee Overtime Tracker</h2>
        <p>Manage hours and calculate premium pay effortlessly.</p>
    </div>

    <div class="grid">
        <div class="card">
            <h3>👤 Add Employee</h3>
            <form method="POST">
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="number" name="wage" placeholder="Hourly Wage ($)" step="0.01" required>
                <input type="number" name="regHours" placeholder="Regular Hours" required>
                <button type="submit" name="add_emp" class="btn-add">+ Add Employee</button>
            </form>
        </div>

        <div class="card">
            <h3>⏰ Log Overtime</h3>
            <form method="POST">
                <select name="emp_id" required>
                    <option value="">-- Select Employee --</option>
                    <?php foreach($_SESSION['employees'] as $id => $emp): ?>
                        <option value="<?php echo $id; ?>"><?php echo $emp['name']; ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="number" name="ot_hrs" placeholder="Overtime Hours" required>
                <button type="submit" name="add_ot" class="btn-add">📥 Add Overtime</button>
            </form>
        </div>

        <div class="card">
            <h3>🛠 Actions</h3>
            <a href="?action=reset" style="text-decoration:none;">
                <button type="button" class="btn-reset" onclick="return confirm('ሙሉ ዳታው ይጥፋ?')">🗑 Reset All Data</button>
            </a>
            
            <hr style="margin: 15px 0; border: 0; border-top: 1px solid #eee;">
            
            <form method="POST">
                <select name="emp_id_del" required>
                    <option value="">-- Select to Delete OT --</option>
                    <?php foreach($_SESSION['employees'] as $id => $emp): ?>
                        <option value="<?php echo $id; ?>"><?php echo $emp['name']; ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" name="delete_last_ot" class="btn-delete">➖ Delete Last OT Entry</button>
            </form>
        </div>
    </div>

    <div class="stats">
        <div class="stat-item">Total Employees <span class="stat-val"><?php echo count($_SESSION['employees']); ?></span></div>
        <div class="stat-item">Top Earner <span class="stat-val"><?php echo getTopEarner($_SESSION['employees']); ?></span></div>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <h2>Employee overtime tracker</h2>
               <tr>
                    <th>Name</th>
                    <th>Reg Hours</th>
                    <th>Wage</th>
                    <th>OT Hours</th>
                    <th>OT Pay</th>
                    <th>Total Wages</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($_SESSION['employees'])): ?>
                    <tr><td colspan="6" style="text-align:center;">No data available.</td></tr>
                <?php else: ?>
                    <?php foreach($_SESSION['employees'] as $emp): 
                        $otPay = calculateOTPay($emp['wage'], $emp['otHours']);
                        $total = calculateTotalWage($emp['wage'], $emp['regHours'], $emp['otHours']);
                    ?>
                    <tr>
                        <td><?php echo $emp['name']; ?></td>
                         <td><?php echo $emp['regHours']; ?></td>
                        <td>$<?php echo number_format($emp['wage'], 2); ?></td>
                        <td><?php echo $emp['otHours']; ?></td>
                        <td>$<?php echo number_format($otPay, 2); ?></td>
                        <td><strong>$<?php echo number_format($total, 2); ?></strong></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
