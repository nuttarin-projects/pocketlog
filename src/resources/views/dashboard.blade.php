<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - PocketLog</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">

<div class="container py-4" style="max-width: 1100px;">
    <!-- ส่วนหัวและเมนูสลับหน้า -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
        <div class="d-flex align-items-center gap-3">
            <h1 class="h3 fw-bold text-primary mb-0">📊 Dashboard สรุปยอด</h1>
            <a href="{{ route('pocketlog.index') }}" class="btn btn-sm btn-outline-primary">← กลับหน้าบันทึกรายวัน</a>
        </div>

        <!-- ตัวเลือกปี -->
        <form method="GET" action="{{ route('pocketlog.dashboard') }}" class="d-flex align-items-center gap-2">
            <label class="form-label mb-0 text-nowrap small">เลือกปี:</label>
            <select name="year" onchange="this.form.submit()" class="form-select form-select-sm">
                @for($y = date('Y'); $y >= date('Y') - 8; $y--)
                    <option value="{{ $y }}" {{ $selectedYear == $y ? 'selected' : '' }}>ปี {{ $y }}</option>
                @endfor
            </select>
        </form>
    </div>

    <!-- ส่วนที่ 1: สรุปยอดรายปี -->
    <h6 class="text-muted fw-bold mb-2">สรุปภาพรวมตลอดปี {{ $selectedYear }}</h6>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 border-start border-success border-4 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">รายรับรวมทั้งปี {{ $selectedYear }}</div>
                    <div class="h4 fw-bold text-success mb-0">+{{ number_format($yearlyIncome, 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 border-start border-danger border-4 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">รายจ่ายรวมทั้งปี {{ $selectedYear }}</div>
                    <div class="h4 fw-bold text-danger mb-0">-{{ number_format($yearlyExpense, 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 border-start border-primary border-4 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">เงินออมสุทธิทั้งปี</div>
                    <div class="h4 fw-bold {{ $yearlyBalance >= 0 ? 'text-primary' : 'text-danger' }} mb-0">
                        {{ number_format($yearlyBalance, 2) }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ส่วนที่ 2: กราฟเปรียบเทียบรายเดือนทั้ง 12 เดือน -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold">กราฟเปรียบเทียบรายรับ - รายจ่าย รายเดือน (ปี {{ $selectedYear }})</h6>
            <span class="badge bg-info-subtle text-dark">
                เดือนปัจจุบัน: รับ +{{ number_format($monthIncome, 0) }} | จ่าย -{{ number_format($monthExpense, 0) }}
            </span>
        </div>
        <div class="card-body">
            <canvas id="yearlyChart" height="100"></canvas>
        </div>
    </div>

    <!-- ส่วนที่ 3: ตารางสรุปตัวเลขรายเดือนทั้ง 12 เดือน -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-bold">ตารางสรุปตัวเลขรายเดือน (ปี {{ $selectedYear }})</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>เดือน</th>
                        <th class="text-end">รายรับ (บาท)</th>
                        <th class="text-end">รายจ่าย (บาท)</th>
                        <th class="text-end">คงเหลือสุทธิ (บาท)</th>
                        <th class="text-center">ดูรายละเอียด</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $thaiMonths = ['มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน', 'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'];
                    @endphp

                    @foreach($thaiMonths as $index => $monthName)
                        @php
                            $inc = $monthlyIncomes[$index] ?? 0;
                            $exp = $monthlyExpenses[$index] ?? 0;
                            $bal = $inc - $exp;
                            $monthParam = $selectedYear . '-' . str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                        @endphp
                        <tr>
                            <td class="fw-medium">{{ $monthName }}</td>
                            <td class="text-end text-success fw-semibold">+{{ number_format($inc, 2) }}</td>
                            <td class="text-end text-danger fw-semibold">-{{ number_format($exp, 2) }}</td>
                            <td class="text-end fw-bold {{ $bal >= 0 ? 'text-primary' : 'text-danger' }}">
                                {{ number_format($bal, 2) }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('pocketlog.index', ['month' => $monthParam]) }}" class="btn btn-sm btn-outline-secondary py-0">
                                    ดูรายการ
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td>รวมทั้งปี {{ $selectedYear }}</td>
                        <td class="text-end text-success">+{{ number_format($yearlyIncome, 2) }}</td>
                        <td class="text-end text-danger">-{{ number_format($yearlyExpense, 2) }}</td>
                        <td class="text-end {{ $yearlyBalance >= 0 ? 'text-primary' : 'text-danger' }}">
                            {{ number_format($yearlyBalance, 2) }}
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- ส่วนที่ 4: กราฟเปรียบเทียบรายรับ - รายจ่าย รายปี (YoY) -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-bold">📈 กราฟเปรียบเทียบรายรับ - รายจ่าย รายปี (YoY ย้อนหลัง 5 ปี)</h6>
        </div>
        <div class="card-body">
            <canvas id="yoyChart" height="90"></canvas>
        </div>
    </div>

</div>

<script>
    const ctx = document.getElementById('yearlyChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'],
            datasets: [
                {
                    label: 'รายรับ (บาท)',
                    data: @json($monthlyIncomes),
                    backgroundColor: 'rgba(25, 135, 84, 0.75)',
                    borderRadius: 4
                },
                {
                    label: 'รายจ่าย (บาท)',
                    data: @json($monthlyExpenses),
                    backgroundColor: 'rgba(220, 53, 69, 0.75)',
                    borderRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // กราฟเปรียบเทียบรายปี (YoY)
    const yoyCtx = document.getElementById('yoyChart').getContext('2d');
    new Chart(yoyCtx, {
        type: 'bar',
        data: {
            labels: @json($yoyLabels),
            datasets: [
                {
                    label: 'รายรับรวมทั้งปี (บาท)',
                    data: @json($yoyIncomes),
                    backgroundColor: 'rgba(25, 135, 84, 0.85)',
                    borderRadius: 5
                },
                {
                    label: 'รายจ่ายรวมทั้งปี (บาท)',
                    data: @json($yoyExpenses),
                    backgroundColor: 'rgba(220, 53, 69, 0.85)',
                    borderRadius: 5
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
</body>
</html>
