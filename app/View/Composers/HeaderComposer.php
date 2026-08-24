<?php

namespace App\View\Composers;

use App\Models\SupportTicket;
use Illuminate\View\View;

class HeaderComposer
{
    /**
     * Injects notification data into the navbar on every page,
     * without needing to pass it from each individual controller.
     */
    public function compose(View $view): void
    {
        // Latest 5 open/pending tickets, shown in the bell dropdown.
        $notifications = SupportTicket::whereIn('status', ['open', 'in_progress'])
            ->latest()
            ->take(5)
            ->get();

        $view->with([
            'notifications' => $notifications,
            'unreadNotificationsCount' => $notifications->count(),
        ]);
    }
}