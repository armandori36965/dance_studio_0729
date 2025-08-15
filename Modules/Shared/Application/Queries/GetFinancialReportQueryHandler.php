<?php

namespace Modules\Shared\Application\Queries;

use Modules\FinancialManagement\Domain\Entities\Payment;
use Carbon\Carbon;

class GetFinancialReportQueryHandler
{
    public function handle(GetFinancialReportQuery $query): array
    {
        $startDate = Carbon::parse($query->startDate);
        $endDate = Carbon::parse($query->endDate);

        $queryBuilder = Payment::whereBetween('created_at', [$startDate, $endDate]);

        if ($query->campusId) {
            $queryBuilder->where('campus_id', $query->campusId);
        }

        // 總收入
        $totalIncome = $queryBuilder->where('status', 'completed')->sum('amount');

        // 總支出
        $totalExpense = $queryBuilder->where('type', 'expense')->where('status', 'completed')->sum('amount');

        // 淨收入
        $netIncome = $totalIncome - $totalExpense;

        // 按日期分組的收入
        $dailyIncome = $queryBuilder->where('status', 'completed')
            ->selectRaw('DATE(created_at) as date, SUM(amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // 按付款方式統計
        $paymentMethods = $queryBuilder->where('status', 'completed')
            ->selectRaw('payment_method, SUM(amount) as total')
            ->groupBy('payment_method')
            ->get();

        // 按校區統計
        $campusStats = $queryBuilder->where('status', 'completed')
            ->join('campuses', 'payments.campus_id', '=', 'campuses.id')
            ->selectRaw('campuses.name as campus_name, SUM(payments.amount) as total')
            ->groupBy('campuses.id', 'campuses.name')
            ->get();

        return [
            'summary' => [
                'total_income' => $totalIncome,
                'total_expense' => $totalExpense,
                'net_income' => $netIncome,
                'period' => [
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => $endDate->format('Y-m-d')
                ]
            ],
            'daily_income' => [
                'labels' => $dailyIncome->pluck('date')->toArray(),
                'data' => $dailyIncome->pluck('total')->toArray()
            ],
            'payment_methods' => $paymentMethods->map(function ($item) {
                return [
                    'method' => $item->payment_method,
                    'total' => $item->total
                ];
            })->toArray(),
            'campus_stats' => $campusStats->map(function ($item) {
                return [
                    'campus_name' => $item->campus_name,
                    'total' => $item->total
                ];
            })->toArray()
        ];
    }
}
