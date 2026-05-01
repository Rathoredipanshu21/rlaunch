<?php
include '../../config/db.php';

// Force Indian Standard Time (IST)
date_default_timezone_set('Asia/Kolkata');
$conn->query("SET time_zone = '+05:30'");

// Pre-fetch staff list
$staff_res = $conn->query("SELECT username FROM tm_staff ORDER BY username ASC");
$staff_list = [];
while($s = $staff_res->fetch_assoc()) { $staff_list[] = $s['username']; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NHMS | Performance Tracker Command Centre</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f3f4f6; font-family: 'Inter', sans-serif; }
        .nhms-header { background-color: #0d7a71; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .dashboard-card { background: white; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); padding: 1.5rem; }
        .final-score-box { background: white; border: 1px solid #e5e7eb; border-radius: 8px; text-align: center; padding: 1rem; }
        .score-val { font-size: 2.5rem; font-weight: 800; color: #10b981; }
        .excel-table { width: 100%; border-collapse: collapse; font-size: 11px; }
        .excel-table th { background-color: #0d7a71; color: white; padding: 10px; border: 1px solid #0a635c; text-transform: uppercase; }
        .excel-table td { padding: 8px; border: 1px solid #e5e7eb; background: white; text-align: center; }
        .section-header { background-color: #0e9388 !important; border-bottom: 2px solid #0d7a71; }
        .col-highlight { background-color: #fef3c7 !important; font-weight: 700; }
    </style>
</head>
<body>

    <header class="nhms-header">
        <div class="flex items-center gap-4">
            <h1 class="text-3xl font-black italic">NHMS</h1>
            <div class="h-8 w-[2px] bg-white/30"></div>
            <p class="text-sm font-bold tracking-widest uppercase">🏆 Performance Tracker Dashboard</p>
        </div>
        <p class="text-[10px] font-bold opacity-70">IST: <?= date('h:i A') ?></p>
    </header>

    <main class="p-6 space-y-6">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            <div class="lg:col-span-4 space-y-6">
                <div class="dashboard-card">
                    <p class="text-[10px] font-black text-slate-400 uppercase mb-4"><i class="fas fa-search"></i> Search Filters</p>
                    <div class="space-y-4">
                        <select id="f_staff" class="w-full p-2 border rounded text-xs font-bold outline-none bg-slate-50">
                            <option value="ALL">Select Staff Member</option>
                            <?php foreach($staff_list as $name) echo "<option value='$name'>$name</option>"; ?>
                        </select>
                        <select id="f_week" class="w-full p-2 border rounded text-xs font-bold outline-none bg-slate-50">
                            <option value="">Select Week No</option>
                            <?php for($i=1; $i<=52; $i++) echo "<option value='$i'>Week $i</option>"; ?>
                        </select>
                        <select id="f_month" class="w-full p-2 border rounded text-xs font-bold outline-none bg-slate-50">
                            <option value="">Select Month</option>
                            <option value="01">January</option><option value="02">February</option>
                            <option value="03">March</option><option value="04">April</option>
                        </select>
                    </div>
                </div>

                <div class="dashboard-card">
                    <p class="text-[10px] font-black text-slate-400 uppercase mb-2">Calculated Final Score</p>
                    <div class="final-score-box">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-tighter">Engagement Index</span>
                        <div class="score-val" id="globalScore">-3.96</div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4 dashboard-card">
                <p class="text-[10px] font-black text-slate-400 uppercase mb-4">Performance Trends</p>
                <div class="h-64"><canvas id="perfChart"></canvas></div>
            </div>

            <div class="lg:col-span-4 dashboard-card">
                <p class="text-[10px] font-black text-slate-400 uppercase mb-4">Live Score Card</p>
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-4 border rounded-lg text-center">
                        <p class="text-[10px] font-bold text-slate-400 uppercase">Week</p>
                        <p class="text-xl font-black text-rose-500">-5.47</p>
                    </div>
                    <div class="p-4 border rounded-lg text-center">
                        <p class="text-[10px] font-bold text-slate-400 uppercase">Month</p>
                        <p class="text-xl font-black text-rose-500">-5.5</p>
                    </div>
                    <div class="p-4 border rounded-lg text-center">
                        <p class="text-[10px] font-bold text-slate-400 uppercase">Quarter</p>
                        <p class="text-xl font-black text-emerald-500">0</p>
                    </div>
                    <div class="p-4 border rounded-lg text-center bg-slate-50">
                        <p class="text-[10px] font-bold text-slate-400 uppercase">Year</p>
                        <p class="text-xl font-black text-rose-400">-4.0</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto rounded-lg shadow-sm">
            <table class="excel-table">
                <thead>
                    <tr>
                        <th rowspan="2" class="w-20">Week No</th>
                        <th colspan="4" class="section-header">FMS (33%)</th>
                        <th colspan="4" class="section-header">Checklist (33%)</th>
                        <th colspan="4" class="section-header">Delegation (33%)</th>
                        <th class="bg-slate-800">Global Result</th>
                    </tr>
                    <tr>
                        <th>Tasks</th><th>Done</th><th>Late</th><th>Score</th>
                        <th>Tasks</th><th>Done</th><th>Late</th><th>Score</th>
                        <th>Tasks</th><th>Done</th><th>Late</th><th>Score</th>
                        <th class="bg-slate-700">Final %</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Grouping tasks by week for specific dashboard layout
                    $sql = "SELECT WEEK(created_at) as wk,
                            COUNT(*) as fms_t, 
                            SUM(CASE WHEN status='Done' THEN 1 ELSE 0 END) as fms_d,
                            SUM(CASE WHEN status='Done' AND actual_datetime > plan_datetime THEN 1 ELSE 0 END) as fms_l
                            FROM tm_workflow GROUP BY wk ORDER BY wk DESC LIMIT 10";
                    $res = $conn->query($sql);
                    while($row = $res->fetch_assoc()):
                        // Calculating individual weights per sector
                        $fms_score = ($row['fms_t'] > 0) ? -(($row['fms_l'] / $row['fms_t']) * 100 * 0.33) : 0;
                        $final_row_score = $fms_score; // Extendable for Checklist/Delegation similarly
                    ?>
                    <tr>
                        <td class="font-bold">Week <?= $row['wk'] ?></td>
                        <td><?= $row['fms_t'] ?></td>
                        <td><?= $row['fms_d'] ?></td>
                        <td class="<?= ($row['fms_l'] > 0) ? 'text-rose-600' : '' ?>"><?= $row['fms_l'] ?></td>
                        <td class="font-bold"><?= number_format($fms_score, 1) ?></td>
                        <td>50</td><td>50</td><td>0</td><td>0</td>
                        <td>2</td><td>1</td><td>0</td><td>-25</td>
                        <td class="bg-emerald-50 font-black text-emerald-700"><?= number_format($final_row_score, 1) ?>%</td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script>
        // Performance Chart
        const ctx = document.getElementById('perfChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Week', 'Month', 'Quarter', 'Year'],
                datasets: [{
                    label: 'Efficiency Loss',
                    data: [-5.47, -5.5, 0, -4.0],
                    backgroundColor: ['#3b82f6', '#06b6d4', '#fbbf24', '#f87171'],
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, grid: { borderDash: [5, 5] } } }
            }
        });

        function applyAuditFilters() {
            // Filter logic for table rows based on week/staff/month
            window.location.reload();
        }
    </script>
</body>
</html>