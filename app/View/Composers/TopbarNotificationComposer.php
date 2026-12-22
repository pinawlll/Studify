<?php

namespace App\View\Composers;

use App\Services\NotificationService;
use Illuminate\View\View;

class TopbarNotificationComposer
{
    public function __construct(private readonly NotificationService $notificationService) {}

    public function compose(View $view): void
    {
        $user = auth()->user();

        if (! $user) {
            $view->with([
                'topbarNotifications' => collect(),
                'unreadNotificationsCount' => 0,
            ]);

            return;
        }

        $all = $this->notificationService->getNotificationsForUser($user);

        $view->with([
            'topbarNotifications' => $all->take(6),
            'unreadNotificationsCount' => $all->where('is_read', false)->count(),
        ]);
    }
}
