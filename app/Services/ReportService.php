<?php

namespace App\Services;

use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;

class ReportService
{
    public function getAllReports(?int $userId = null, ?string $startDate = null, ?string $endDate = null): Collection
    {
        $query = Report::with('user');

        if ($userId) {
            $query->where('user_id', $userId);
        }

        if ($startDate) {
            $query->whereDate('report_date', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('report_date', '<=', $endDate);
        }

        return $query->orderBy('report_date', 'desc')->get();
    }

    public function getUserReports(int $userId): Collection
    {
        return Report::where('user_id', $userId)
            ->orderBy('report_date', 'desc')
            ->get();
    }

    public function createReport(array $data): Report
    {
        $data['report_date'] = $data['report_date'] ?? now()->toDateString();
        return Report::create($data);
    }

    public function updateReport(int $id, array $data): Report
    {
        $report = Report::findOrFail($id);
        $report->update($data);
        return $report->fresh();
    }

    public function canEditReport(Report $report): bool
    {
        $currentMonth = Carbon::now()->format('Y-m');
        $reportMonth = Carbon::parse($report->report_date)->format('Y-m');
        
        return $currentMonth === $reportMonth;
    }

    public function getManagers(): Collection
    {
        return User::where('role', 2)->get(['id', 'fullname']);
    }

    public function getTotalRevenueByMonth(int $year, int $month): array
    {
        $reports = Report::with('user')
            ->whereYear('report_date', $year)
            ->whereMonth('report_date', $month)
            ->get();

        $total = $reports->sum('day_revenue');
        
        return [
            'total' => $total,
            'reports' => $reports->groupBy('user.fullname')->map(function ($userReports) {
                return [
                    'user' => $userReports->first()->user->fullname,
                    'total' => $userReports->sum('day_revenue'),
                    'count' => $userReports->count()
                ];
            })
        ];
    }
}