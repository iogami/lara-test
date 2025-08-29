<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use App\Services\ReportService;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function __construct(
        private AuthService $authService,
        private ReportService $reportService,
        private UserService $userService
    ) {
        $this->middleware('auth');
    }

    public function reports(Request $request): View
    {
        $user = $this->authService->user();

        if ($user->role === 1) { // Администратор
            $userId = $request->get('user_id');
            $startDate = $request->get('start_date');
            $endDate = $request->get('end_date');

            $reports = $this->reportService->getAllReports($userId, $startDate, $endDate);
            $managers = $this->reportService->getManagers();
        } else { // Менеджер
            $reports = $this->reportService->getUserReports($user->id);
            $managers = collect();
        }

        return view('admin.reports', compact('reports', 'managers', 'user'));
    }

    public function saveReport(Request $request): JsonResponse
    {
        $user = $this->authService->user();

        $request->validate([
            'address' => 'required|string|max:255',
            'day_revenue' => 'required|integer|min:0',
            'id' => 'sometimes|integer|exists:reports,id',
        ]);

        $data = $request->only(['address', 'day_revenue']);

        if ($request->has('id')) {
            // Обновление
            $report = $this->reportService->updateReport($request->id, $data);
        } else {
            // Создание
            $data['user_id'] = $user->id;
            $data['report_date'] = now()->toDateString();
            $report = $this->reportService->createReport($data);
        }

        return response()->json([
            'id' => $report->id,
            'address' => $report->address,
            'day_revenue' => $report->day_revenue,
            'report_date' => $report->report_date->format('d.m.Y'),
            'user_fullname' => $report->user->fullname ?? ''
        ]);
    }

    public function reportsTotal(Request $request): View
    {
        if (!$this->authService->isAdmin()) {
            abort(403);
        }

        $year = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);

        $totalData = $this->reportService->getTotalRevenueByMonth($year, $month);

        return view('admin.reports_total', compact('totalData', 'year', 'month'));
    }

    public function users(): View
    {
        if (!$this->authService->isAdmin()) {
            abort(403);
        }

        $users = $this->userService->getAllUsers();

        return view('admin.users', compact('users'));
    }

    public function saveUser(Request $request): JsonResponse
    {
        if (!$this->authService->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => $request->has('id') ? 'nullable|string|min:6' : 'required|string|min:6',
            'role' => 'required|integer|in:1,2',
            'id' => 'sometimes|integer|exists:users,id',
        ]);

        $data = $request->only(['name', 'fullname', 'email', 'password', 'role']);

        if ($request->has('id')) {
            // Обновление
            $user = $this->userService->updateUser($request->id, $data);
        } else {
            // Создание
            $user = $this->userService->createUser($data);
        }

        return response()->json([
            'id' => $user->id,
            'fullname' => $user->fullname
        ]);
    }

    public function deleteUser(Request $request): JsonResponse
    {
        if (!$this->authService->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'id' => 'required|integer|exists:users,id',
        ]);

        $this->userService->deleteUser($request->id);

        return response()->json(['success' => true]);
    }
}
