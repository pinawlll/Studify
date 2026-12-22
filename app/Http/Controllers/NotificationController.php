<?php

namespace App\Http\Controllers;

use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function __construct(private readonly NotificationService $notificationService) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $filter = $request->query('filter', 'all') === 'unread' ? 'unread' : 'all';

        $all = $this->notificationService->getNotificationsForUser($user);
        $unreadCount = $all->where('is_read', false)->count();
        $notifications = $filter === 'unread'
            ? $all->where('is_read', false)->values()
            : $all;

        return view('notifications.index', [
            'notifications' => $notifications,
            'totalCount' => $all->count(),
            'unreadCount' => $unreadCount,
            'filter' => $filter,
        ]);
    }

    public function markRead(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'notification_key' => ['required', 'string', 'max:120'],
            'redirect_to' => ['nullable', 'string', 'max:500'],
        ]);

        $this->notificationService->markAsRead($request->user(), $validated['notification_key']);

        $redirectTo = $validated['redirect_to'] ?? null;
        if ($redirectTo && str_starts_with($redirectTo, url('/'))) {
            return redirect()->to($redirectTo);
        }

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $this->notificationService->markAllAsRead($request->user());

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
