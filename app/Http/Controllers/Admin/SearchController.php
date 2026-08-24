<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SupportTicket;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Searches across Categories and Support Tickets.
     * If nothing matches, redirects back to the dashboard
     * with an informational flash message instead of showing
     * an empty results page.
     */
    public function index(Request $request)
    {
        $query = trim($request->get('q', ''));

        $categories = $query
            ? Category::where('name', 'like', "%{$query}%")->get()
            : collect();

        $tickets = $query
            ? SupportTicket::where('customer_name', 'like', "%{$query}%")
                ->orWhere('subject', 'like', "%{$query}%")
                ->get()
            : collect();

        // No matches anywhere — send the admin back to the
        // dashboard instead of showing a blank results page.
        if ($categories->isEmpty() && $tickets->isEmpty()) {

            return redirect()
                ->route('dashboard')
                ->with('info', "No results found for \"{$query}\".");

        }

        return view('admin.search-results', compact('query', 'categories', 'tickets'));
    }
}