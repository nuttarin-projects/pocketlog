<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $selectedMonth = $request->input('month', date('Y-m'));

        // ดึงเฉพาะรายการของ user ที่ล็อกอินอยู่
        $transactions = Transaction::where('user_id', Auth::id())
            ->where('transaction_date', 'like', $selectedMonth . '%')
            ->orderBy('transaction_date', 'desc')
            ->orderBy('id', 'asc')
            ->get();

        // แยกรายการออกเป็น 2 กลุ่ม (รายรับ และ รายจ่าย)
        $incomes = $transactions->where('type', 'income');
        $expenses = $transactions->where('type', 'expense');    

        // คำนวณยอดรวม
        $totalIncome = $incomes->sum('amount');
        $totalExpense = $expenses->sum('amount');
        $balance = $totalIncome - $totalExpense;


        return view('pocketlog', compact(
            'incomes',
            'expenses',
            'selectedMonth',
            'totalIncome',
            'totalExpense',
            'balance'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:income,expense',
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date',
        ]);

        // ผูก user_id ของคนที่กำลังล็อกอิน
        $validated['user_id'] = Auth::id();

        Transaction::create($validated);

        return redirect()->back()->with('success', 'บันทึกรายการเรียบร้อย!');
    }

    public function destroy(Transaction $transaction)
    {
        // ป้องกันไม่ให้ลบรายการของคนอื่น
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        $transaction->delete();
        return redirect()->back()->with('success', 'ลบรายการเรียบร้อย!');
    }

    // แสดงหน้า Dashboard สรุปภาพรวมรายเดือนและรายปี
    public function dashboard(Request $request)
    {
        // รับค่าปีที่เลือก (ค่าเริ่มต้นคือปีปัจจุบัน)
        $selectedYear = $request->input('year', date('Y'));
        $currentMonth = date('m');

        // 1. สรุปยอดรวมทั้งปีที่เลือก
        $yearlyTransactions = Transaction::where('user_id', Auth::id())
            ->whereYear('transaction_date', $selectedYear)
            ->get();

        $yearlyIncome = $yearlyTransactions->where('type', 'income')->sum('amount');
        $yearlyExpense = $yearlyTransactions->where('type', 'expense')->sum('amount');
        $yearlyBalance = $yearlyIncome - $yearlyExpense;

        // 2. เตรียมข้อมูลกราฟ 12 เดือน (ม.ค. - ธ.ค.) ของปีที่เลือก
        $monthlyIncomes = [];
        $monthlyExpenses = [];

        for ($m = 1; $m <= 12; $m++) {
            $monthStr = str_pad($m, 2, '0', STR_PAD_LEFT);
            $monthPrefix = $selectedYear . '-' . $monthStr;

            $mIncome = $yearlyTransactions
                ->where('type', 'income')
                ->filter(fn($item) => str_starts_with($item->transaction_date, $monthPrefix))
                ->sum('amount');

            $mExpense = $yearlyTransactions
                ->where('type', 'expense')
                ->filter(fn($item) => str_starts_with($item->transaction_date, $monthPrefix))
                ->sum('amount');

            $monthlyIncomes[] = $mIncome;
            $monthlyExpenses[] = $mExpense;
        }

        // 3. สรุปยอดเฉพาะเดือนปัจจุบันของปีที่เลือก
        $thisMonthPrefix = $selectedYear . '-' . $currentMonth;
        $monthIncome = $yearlyTransactions
            ->where('type', 'income')
            ->filter(fn($item) => str_starts_with($item->transaction_date, $thisMonthPrefix))
            ->sum('amount');
        $monthExpense = $yearlyTransactions
            ->where('type', 'expense')
            ->filter(fn($item) => str_starts_with($item->transaction_date, $thisMonthPrefix))
            ->sum('amount');

        // 4. เตรียมข้อมูลกราฟเปรียบเทียบรายปี YoY (ย้อนหลัง 5 ปี นับจากปีที่เลือก)
        $yoyLabels = [];
        $yoyIncomes = [];
        $yoyExpenses = [];

        $startYear = $selectedYear - 4;
        $yoyTransactions = Transaction::where('user_id', Auth::id())
            ->whereYear('transaction_date', '>=', $startYear)
            ->whereYear('transaction_date', '<=', $selectedYear)
            ->get();

        for ($y = $startYear; $y <= $selectedYear; $y++) {
            $yoyLabels[] = 'ปี ' . $y;

            $yoyIncomes[] = $yoyTransactions
                ->where('type', 'income')
                ->filter(fn($item) => str_starts_with($item->transaction_date, (string)$y))
                ->sum('amount');

            $yoyExpenses[] = $yoyTransactions
                ->where('type', 'expense')
                ->filter(fn($item) => str_starts_with($item->transaction_date, (string)$y))
                ->sum('amount');
        }

        return view('dashboard', compact(
            'selectedYear',
            'yearlyIncome',
            'yearlyExpense',
            'yearlyBalance',
            'monthIncome',
            'monthExpense',
            'monthlyIncomes',
            'monthlyExpenses',
            'yoyLabels',    
            'yoyIncomes',     
            'yoyExpenses'     
        ));    

    
    }
}
