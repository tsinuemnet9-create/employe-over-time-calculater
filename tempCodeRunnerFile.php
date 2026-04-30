<?php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Overtime Tracker</title>
    <style>
        /* 1. ውብ ዲዛይኑ (CSS) */
        :root {
            --primary: #3b82f6;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --dark: #1e293b;
            --bg: #f8fafc;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg);
            color: var(--dark);
            margin: 0;
            padding: 30px;
        }

        .container { max-width: 1200px; margin: auto; }

        .header { margin-bottom: 30px; }
        .header h1 { margin: 0; font-size: 1.8rem; display: flex; align-items: center; gap: 10px; }
        .header p { color: #64748b; margin: 5px 0 0 0; }

        /* Grid Layout */
        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .card h3 { margin: 0 0 20px 0; font-size: 1.1rem; display: flex; align-items: center; gap: 10px; }

        /* Form Elements */
        label { display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 5px; color: #64748b; }
        input, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            box-sizing: border-box;
            background: #fdfdfd;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-blue { background: var(--primary); color: white; }
        .btn-red { background: var(--danger); color: white; }
        .btn-orange { background: var(--warning); color: white; }
        button:hover { opacity: 0.9; }

        /* Statistics Boxes */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-box {
            background: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.03);
        }

        .stat-val { display: block; font-size: 1.5rem; font-weight: 800; color: var(--dark); }
        .stat-label { font-size: 0.75rem; color: #64748b; text-transform: uppercase; margin-top: 5px; }

        /* Table */
        .table-card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { background: var(--dark); color: white; padding: 15px; text-align: left; font-size: 0.85rem; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; }
        tr:hover { background: #f8fafc; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>⏱️ Employee Overtime Tracker</h1>
        <p>Track overtime hours, calculate premium pay, and view statistics</p>
    </div>
       <div class="grid">
        <div class="card">
            <h3>👤 Add Employee</h3>
            <label>Full Name</label>
            <input type="text" id="name" placeholder="e.g., Abebe Kebede">
            <label>Hourly Wage ($)</label>
            <input type="number" id="wage" placeholder="Minimum $10">
            <label>Regular Hours (0-60)</label>
            <input type="number" id="regHours" placeholder="e.g., 40">
            <button class="btn-blue" onclick="addEmployee()">➕ Add Employee</button>
        </div>

        <div class="card">
            <h3>⏰ Log Overtime</h3>
            <label>Select Employee</label>
            <select id="empSelect">
                <option value="">-- Choose employee --</option>
            </select>
            <label>Overtime Hours (0-20)</label>
            <input type="number" id="otInput" value="0">
            <button class="btn-blue" onclick="logOvertime()">📥 Add Overtime</button>
        </div>

        <div class="card">
            <h3>⚙️ Actions</h3>
            <button class="btn-red" onclick="resetAll()" style="margin-bottom: 20px;">🗑️ Reset All Data</button>
            <label>Delete last overtime for:</label>
            <select id="deleteSelect">
                <option value="">-- Select employee --</option>
            </select>
            <button class="btn-orange" onclick="deleteLastEntry()">⏪ Delete Last Overtime Entry</button>
        </div>
    </div>

    <div class="card" style="margin-bottom: 30px;">
        <h3>📊 Overtime Statistics</h3>
        <div class="stats-grid">
            <div class="stat-box">
                <span class="stat-val" id="stat-totalEmp">0</span>
                <span class="stat-label">Total Employees</span>
            </div>
            <div class="stat-box">
                <span class="stat-val" id="stat-topEarner">-</span>
                <span class="stat-label">Most Overtime Hours</span>
            </div>
            <div class="stat-box">
                <span class="stat-val" id="stat-avgOT">$0.00</span>
                <span class="stat-label">Avg Overtime Pay</span>
            </div>
            <div class="stat-box">
                <span class="stat-val" id="stat-totalPayout">$0.00</span>
                <span class="stat-label">Total Overtime Payout</span>
            </div>
        </div>
    </div>

    <div class="table-card">
        <h3 style="padding: 20px; margin: 0;">📋 Employee Summary</h3>
        <table>
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Regular Hours</th>
                    <th>Hourly Wage</th>
                    <th>Total Overtime Hours</th>
                    <th>Overtime Pay</th>
                    <th>Total Wages (Reg + OT)</th>
                    <th>Overtime Logs</th>
                </tr>
            </thead>
            <tbody id="tableBody"></tbody>
        </table>
    </div>
</div>

<script>
    /* 2. ስሌቶቹን የሚሰራው (JavaScript) */
    let employees = [];

    function addEmployee() {
        const name = document.getElementById('name').value;
        const wage = parseFloat(document.getElementById('wage').value);
        const regHours = parseFloat(document.getElementById('regHours').value);

        if(!name  isNaN(wage)  isNaN(regHours)) return alert("እባክሽን ሁሉንም መረጃ ሙሉ!");

        employees.push({
            name, wage, regHours,
            otHours: 0,
            logs: []
        });

        updateUI();
        clearInputs(['name', 'wage', 'regHours']);
    }

    function logOvertime() {
        const index = document.getElementById('empSelect').value;
        const hours = parseFloat(document.getElementById('otInput').value);

        if(index === "" || isNaN(hours)) return alert("ሰራተኛ መምረጥሽን አረጋግጪ!");

        employees[index].otHours += hours;
        employees[index].logs.push(hours);
        updateUI();
    }

    function resetAll() {
        if(confirm("ሁሉንም ዳታ ማጥፋት ትፈልጊያለሽ?")) {
            employees = [];
            updateUI();
        }
     function deleteLastEntry() {
        const index = document.getElementById('deleteSelect').value;
        if(index === "" || employees[index].logs.length === 0) return alert("የሚጠፋ ዳታ የለም!");
        
        const lastVal = employees[index].logs.pop();
        employees[index].otHours -= lastVal;
        updateUI();
    }

    function updateUI() {
        const tbody = document.getElementById('tableBody');
        const select1 = document.getElementById('empSelect');
        const select2 = document.getElementById('deleteSelect');
        
        tbody.innerHTML = "";
        select1.innerHTML = '<option value="">-- Choose employee --</option>';
        select2.innerHTML = '<option value="">-- Select employee --</option>';

        let totalOTPayout = 0;
        let maxOT = -1;
        let topName = "-";

        employees.forEach((emp, i) => {
            const otPay = emp.wage * 1.5 * emp.otHours;
            const regPay = emp.wage * emp.regHours;
            const totalWage = regPay + otPay;
            totalOTPayout += otPay;

            if(emp.otHours > maxOT && emp.otHours > 0) {
                maxOT = emp.otHours;
                topName = emp.name;
            }

            tbody.innerHTML += 
                <tr>
                    <td>${emp.name}</td>
                    <td>${emp.regHours.toFixed(1)}</td>
                    <td>$${emp.wage.toFixed(2)}</td>
                    <td>${emp.otHours.toFixed(2)}</td>
                    <td>$${otPay.toFixed(2)}</td>
                    <td><strong>$${totalWage.toLocaleString()}</strong></td>
                    <td>${emp.otHours} hrs</td>
                </tr>
            ;

            select1.innerHTML += <option value="${i}">${emp.name}</option>;
            select2.innerHTML += <option value="${i}">${emp.name}</option>;
        });

        // Update Stats
        document.getElementById('stat-totalEmp').innerText = employees.length;
        document.getElementById('stat-topEarner').innerText = topName;
        document.getElementById('stat-totalPayout').innerText = "$" + totalOTPayout.toFixed(2);
        document.getElementById('stat-avgOT').innerText = "$" + (employees.length > 0 ? (totalOTPayout / employees.length).toFixed(2) : "0.00");
    }

    function clearInputs(ids) { ids.forEach(id => document.getElementById(id).value = ""); }
</script>

</body>
</html>
`