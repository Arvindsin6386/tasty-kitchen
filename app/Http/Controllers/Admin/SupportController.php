<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    /**
     * Display the Customer Service / Support page
     * with real ticket data and live statistics.
     */
    public function index()
    {
        // Latest tickets first, so newest complaints are seen immediately.
        $tickets = SupportTicket::latest()->get();

        // Live counters for the dashboard-style stat cards.
        $stats = [
            'open'          => SupportTicket::where('status', 'open')->count(),
            'in_progress'   => SupportTicket::where('status', 'in_progress')->count(),
            'resolved'      => SupportTicket::where('status', 'resolved')->count(),
            'high_priority' => SupportTicket::where('priority', 'high')->count(),
        ];

        return view('admin.support', compact('tickets', 'stats'));
    }

    /**
     * Store a newly created support ticket
     * (submitted from the "New Ticket" modal).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'order_id'      => ['nullable', 'string', 'max:255'],
            'subject'       => ['required', 'string', 'max:255'],
            'message'       => ['required', 'string'],
            'priority'      => ['required', 'in:high,medium,low'],
        ]);

        // Every new ticket starts as "open" — status is not
        // user-selectable at creation time, only via updates.
        $validated['status'] = 'open';

        SupportTicket::create($validated);

        return redirect()
            ->route('support.index')
            ->with('success', 'Support ticket created successfully.');
    }

    /**
     * Update a ticket's status and/or admin reply
     * (submitted from the "View Ticket" modal).
     *
     * Laravel route-model binding automatically resolves
     * $supportTicket from the {supportTicket} route parameter.
     */
    public function update(Request $request, SupportTicket $supportTicket)
    {
        $validated = $request->validate([
            'status'      => ['required', 'in:open,in_progress,resolved,closed'],
            'admin_reply' => ['nullable', 'string'],
        ]);

        $supportTicket->update($validated);

        return redirect()
            ->route('support.index')
            ->with('success', 'Ticket #TK-S' . str_pad($supportTicket->id, 4, '0', STR_PAD_LEFT) . ' updated successfully.');
    }
}