// src/public/js/dashboard-charts.js
document.addEventListener('DOMContentLoaded', function () {
    // 1. กราฟเปรียบเทียบรายเดือน (12 เดือน)
    const yearlyCanvas = document.getElementById('yearlyChart');
    if (yearlyCanvas) {
        const monthlyIncomes = JSON.parse(yearlyCanvas.dataset.incomes || '[]');
        const monthlyExpenses = JSON.parse(yearlyCanvas.dataset.expenses || '[]');

        new Chart(yearlyCanvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'],
                datasets: [
                    {
                        label: 'รายรับ (บาท)',
                        data: monthlyIncomes,
                        backgroundColor: 'rgba(25, 135, 84, 0.75)',
                        borderRadius: 4
                    },
                    {
                        label: 'รายจ่าย (บาท)',
                        data: monthlyExpenses,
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
    }

    // 2. กราฟเปรียบเทียบรายปี (YoY)
    const yoyCanvas = document.getElementById('yoyChart');
    if (yoyCanvas) {
        const yoyLabels = JSON.parse(yoyCanvas.dataset.labels || '[]');
        const yoyIncomes = JSON.parse(yoyCanvas.dataset.incomes || '[]');
        const yoyExpenses = JSON.parse(yoyCanvas.dataset.expenses || '[]');

        new Chart(yoyCanvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: yoyLabels,
                datasets: [
                    {
                        label: 'รายรับรวมทั้งปี (บาท)',
                        data: yoyIncomes,
                        backgroundColor: 'rgba(25, 135, 84, 0.85)',
                        borderRadius: 5
                    },
                    {
                        label: 'รายจ่ายรวมทั้งปี (บาท)',
                        data: yoyExpenses,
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
    }
});
