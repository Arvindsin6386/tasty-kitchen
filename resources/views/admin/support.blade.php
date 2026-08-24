
@extends('admin.layouts.app')

@section('title', 'Customer Support')

@section('content')

    {{-- =========================================================
         SUCCESS MESSAGE
    ========================================================== --}}
    @if (session('success'))
        <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif


    {{-- =========================================================
         VALIDATION ERRORS
    ========================================================== --}}
    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">

            <p class="mb-2 font-semibold">
                Please fix the following errors:
            </p>

            <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif


    {{-- =========================================================
         PAGE HEADER
    ========================================================== --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Customer Service & Support
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Manage customer questions, complaints and support requests.
            </p>
        </div>

        <button
            type="button"
            onclick="openNewTicketModal()"
            class="inline-flex items-center justify-center gap-2 rounded-lg bg-slate-800 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-slate-900">

            <i data-lucide="plus" class="h-4 w-4"></i>

            New Ticket
        </button>

    </div>


    {{-- =========================================================
         STATISTICS
    ========================================================== --}}
    <div class="mb-6 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">
                Open Tickets
            </p>

            <h3 class="mt-2 text-2xl font-bold text-slate-800">
                {{ $stats['open'] ?? 0 }}
            </h3>
        </div>


        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">
                In Progress
            </p>

            <h3 class="mt-2 text-2xl font-bold text-slate-800">
                {{ $stats['in_progress'] ?? 0 }}
            </h3>
        </div>


        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">
                Resolved
            </p>

            <h3 class="mt-2 text-2xl font-bold text-slate-800">
                {{ $stats['resolved'] ?? 0 }}
            </h3>
        </div>


        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">
                High Priority
            </p>

            <h3 class="mt-2 text-2xl font-bold text-slate-800">
                {{ $stats['high_priority'] ?? 0 }}
            </h3>
        </div>

    </div>


    {{-- =========================================================
         SEARCH AND FILTER
    ========================================================== --}}
    <div class="mb-5 rounded-xl border border-slate-200 bg-white p-4">

        <div class="grid grid-cols-1 gap-3 md:grid-cols-3">

            <input
                id="ticketSearch"
                type="text"
                placeholder="Search tickets..."
                oninput="filterTickets()"
                class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-100">


            <select
                id="statusFilter"
                onchange="filterTickets()"
                class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-100">

                <option value="">
                    All Status
                </option>

                <option value="open">
                    Open
                </option>

                <option value="in_progress">
                    In Progress
                </option>

                <option value="resolved">
                    Resolved
                </option>

                <option value="closed">
                    Closed
                </option>

            </select>


            <select
                id="priorityFilter"
                onchange="filterTickets()"
                class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-100">

                <option value="">
                    All Priority
                </option>

                <option value="high">
                    High
                </option>

                <option value="medium">
                    Medium
                </option>

                <option value="low">
                    Low
                </option>

            </select>

        </div>

    </div>


    {{-- =========================================================
         SUPPORT TICKETS TABLE
    ========================================================== --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">

        <div class="border-b border-slate-200 px-5 py-4">

            <h2 class="text-base font-semibold text-slate-800">
                Support Tickets
            </h2>

            <p class="mt-1 text-xs text-slate-500">
                Customer support requests and their current status.
            </p>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead>

                    <tr class="border-b border-slate-200 text-left text-xs text-slate-500">

                        <th class="px-5 py-3 font-medium">
                            Ticket ID
                        </th>

                        <th class="px-5 py-3 font-medium">
                            Customer
                        </th>

                        <th class="px-5 py-3 font-medium">
                            Subject
                        </th>

                        <th class="px-5 py-3 font-medium">
                            Order ID
                        </th>

                        <th class="px-5 py-3 font-medium">
                            Priority
                        </th>

                        <th class="px-5 py-3 font-medium">
                            Status
                        </th>

                        <th class="px-5 py-3 font-medium">
                            Created
                        </th>

                        <th class="px-5 py-3 text-right font-medium">
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody id="ticketTableBody" class="divide-y divide-slate-100">

                    @forelse ($tickets as $ticket)

                        {{-- =================================================
                             Each row contains the ticket information inside
                             HTML data attributes.

                             This avoids @json() completely and keeps the
                             Blade syntax simple and reliable.
                        ================================================== --}}

                        <tr
                            class="ticket-row transition hover:bg-slate-50"

                            data-search="{{ strtolower(
                                $ticket->customer_name . ' ' .
                                $ticket->subject . ' ' .
                                ($ticket->order_id ?? '') . ' ' .
                                $ticket->message
                            ) }}"

                            data-status="{{ $ticket->status }}"

                            data-priority="{{ $ticket->priority }}"

                            data-id="{{ $ticket->id }}"

                            data-customer="{{ $ticket->customer_name }}"

                            data-order="{{ $ticket->order_id ?? '' }}"

                            data-subject="{{ $ticket->subject }}"

                            data-message="{{ $ticket->message }}"

                            data-admin-reply="{{ $ticket->admin_reply ?? '' }}">

                            <td class="px-5 py-4 font-medium text-slate-800">

                                #TK-S{{ str_pad($ticket->id, 4, '0', STR_PAD_LEFT) }}

                            </td>


                            <td class="px-5 py-4 text-slate-600">

                                {{ $ticket->customer_name }}

                            </td>


                            <td class="px-5 py-4">

                                <span class="font-medium text-slate-700">

                                    {{ $ticket->subject }}

                                </span>

                            </td>


                            <td class="px-5 py-4 text-slate-600">

                                {{ $ticket->order_id ?: '—' }}

                            </td>


                            <td class="px-5 py-4">

                                @if ($ticket->priority === 'high')

                                    <span class="inline-flex rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700">
                                        High
                                    </span>

                                @elseif ($ticket->priority === 'medium')

                                    <span class="inline-flex rounded-full bg-yellow-50 px-2.5 py-1 text-xs font-medium text-yellow-700">
                                        Medium
                                    </span>

                                @else

                                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">
                                        Low
                                    </span>

                                @endif

                            </td>


                            <td class="px-5 py-4">

                                @if ($ticket->status === 'open')

                                    <span class="inline-flex rounded-full bg-yellow-50 px-2.5 py-1 text-xs font-medium text-yellow-700">
                                        Open
                                    </span>

                                @elseif ($ticket->status === 'in_progress')

                                    <span class="inline-flex rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">
                                        In Progress
                                    </span>

                                @elseif ($ticket->status === 'resolved')

                                    <span class="inline-flex rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">
                                        Resolved
                                    </span>

                                @else

                                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">
                                        Closed
                                    </span>

                                @endif

                            </td>


                            <td class="px-5 py-4 text-slate-500">

                                {{ $ticket->created_at?->format('d M Y, h:i A') }}

                            </td>


                            <td class="px-5 py-4 text-right">

                                <button
                                    type="button"
                                    onclick="openViewTicketModal(this)"
                                    class="inline-flex items-center gap-1 rounded-lg px-3 py-2 text-xs font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-800">

                                    <i data-lucide="eye" class="h-4 w-4"></i>

                                    View

                                </button>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8" class="px-5 py-12 text-center">

                                <h3 class="text-sm font-semibold text-slate-700">
                                    No support tickets found
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    New customer support tickets will appear here.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- =========================================================
         NEW TICKET MODAL
    ========================================================== --}}
    <div
        id="newTicketModal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 px-4">

        <div class="w-full max-w-lg rounded-xl bg-white shadow-xl">

            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">

                <div>

                    <h2 class="text-lg font-semibold text-slate-800">
                        New Support Ticket
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        Create a support request for a customer.
                    </p>

                </div>


                <button
                    type="button"
                    onclick="closeNewTicketModal()"
                    class="rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700">

                    <i data-lucide="x" class="h-5 w-5"></i>

                </button>

            </div>


            <form
                action="{{ route('support.store') }}"
                method="POST">

                @csrf

                <div class="space-y-4 px-5 py-5">


                    <div>

                        <label
                            for="customer_name"
                            class="mb-1.5 block text-sm font-medium text-slate-700">

                            Customer

                        </label>

                        <input
                            id="customer_name"
                            type="text"
                            name="customer_name"
                            value="{{ old('customer_name') }}"
                            placeholder="Enter customer name"
                            required
                            class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-100">

                    </div>


                    <div>

                        <label
                            for="order_id"
                            class="mb-1.5 block text-sm font-medium text-slate-700">

                            Order ID
                            <span class="font-normal text-slate-400">
                                (Optional)
                            </span>

                        </label>

                        <input
                            id="order_id"
                            type="text"
                            name="order_id"
                            value="{{ old('order_id') }}"
                            placeholder="e.g. ORD-1001"
                            class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-100">

                    </div>


                    <div>

                        <label
                            for="subject"
                            class="mb-1.5 block text-sm font-medium text-slate-700">

                            Subject

                        </label>

                        <input
                            id="subject"
                            type="text"
                            name="subject"
                            value="{{ old('subject') }}"
                            placeholder="Enter support issue"
                            required
                            class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-100">

                    </div>


                    <div>

                        <label
                            for="message"
                            class="mb-1.5 block text-sm font-medium text-slate-700">

                            Message

                        </label>

                        <textarea
                            id="message"
                            name="message"
                            rows="4"
                            placeholder="Describe the customer's problem..."
                            required
                            class="w-full resize-none rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-100">{{ old('message') }}</textarea>

                    </div>


                    <div>

                        <label
                            for="priority"
                            class="mb-1.5 block text-sm font-medium text-slate-700">

                            Priority

                        </label>

                        <select
                            id="priority"
                            name="priority"
                            required
                            class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-100">

                            <option
                                value="high"
                                {{ old('priority') === 'high' ? 'selected' : '' }}>
                                High
                            </option>

                            <option
                                value="medium"
                                {{ old('priority', 'medium') === 'medium' ? 'selected' : '' }}>
                                Medium
                            </option>

                            <option
                                value="low"
                                {{ old('priority') === 'low' ? 'selected' : '' }}>
                                Low
                            </option>

                        </select>

                    </div>

                </div>


                <div class="flex items-center justify-end gap-3 border-t border-slate-200 px-5 py-4">

                    <button
                        type="button"
                        onclick="closeNewTicketModal()"
                        class="rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">

                        Cancel

                    </button>


                    <button
                        type="submit"
                        class="rounded-lg bg-slate-800 px-4 py-2.5 text-sm font-medium text-white hover:bg-slate-900">

                        Create Ticket

                    </button>

                </div>

            </form>

        </div>

    </div>


    {{-- =========================================================
         VIEW / UPDATE TICKET MODAL
    ========================================================== --}}
    <div
        id="viewTicketModal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 px-4">

        <div class="w-full max-w-lg rounded-xl bg-white shadow-xl">


            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">

                <div>

                    <h2 class="text-lg font-semibold text-slate-800">
                        Ticket Details
                    </h2>

                    <p
                        id="viewTicketId"
                        class="mt-1 text-xs text-slate-500">

                        Ticket

                    </p>

                </div>


                <button
                    type="button"
                    onclick="closeViewTicketModal()"
                    class="rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700">

                    <i data-lucide="x" class="h-5 w-5"></i>

                </button>

            </div>


            <form
                id="viewTicketForm"
                method="POST">

                @csrf

                @method('PUT')


                <div class="space-y-4 px-5 py-5">


                    <div>

                        <p class="mb-1 text-xs font-medium uppercase tracking-wide text-slate-400">
                            Customer
                        </p>

                        <p
                            id="viewCustomerName"
                            class="text-sm font-medium text-slate-800">
                            —
                        </p>

                    </div>


                    <div>

                        <p class="mb-1 text-xs font-medium uppercase tracking-wide text-slate-400">
                            Order ID
                        </p>

                        <p
                            id="viewOrderId"
                            class="text-sm text-slate-700">
                            —
                        </p>

                    </div>


                    <div>

                        <p class="mb-1 text-xs font-medium uppercase tracking-wide text-slate-400">
                            Subject
                        </p>

                        <p
                            id="viewSubject"
                            class="text-sm font-medium text-slate-800">
                            —
                        </p>

                    </div>


                    <div>

                        <p class="mb-1 text-xs font-medium uppercase tracking-wide text-slate-400">
                            Customer Message
                        </p>

                        <div
                            id="viewMessage"
                            class="rounded-lg bg-slate-50 px-3 py-3 text-sm leading-6 text-slate-700">
                            —
                        </div>

                    </div>


                    <div>

                        <p class="mb-1 text-xs font-medium uppercase tracking-wide text-slate-400">
                            Priority
                        </p>

                        <p
                            id="viewPriority"
                            class="text-sm font-medium text-slate-700">
                            —
                        </p>

                    </div>


                    <div>

                        <label
                            for="viewStatus"
                            class="mb-1.5 block text-sm font-medium text-slate-700">

                            Status

                        </label>

                        <select
                            id="viewStatus"
                            name="status"
                            required
                            class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-100">

                            <option value="open">
                                Open
                            </option>

                            <option value="in_progress">
                                In Progress
                            </option>

                            <option value="resolved">
                                Resolved
                            </option>

                            <option value="closed">
                                Closed
                            </option>

                        </select>

                    </div>


                    <div>

                        <label
                            for="viewAdminReply"
                            class="mb-1.5 block text-sm font-medium text-slate-700">

                            Admin Reply

                        </label>

                        <textarea
                            id="viewAdminReply"
                            name="admin_reply"
                            rows="4"
                            placeholder="Write a reply to the customer..."
                            class="w-full resize-none rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-100"></textarea>

                    </div>

                </div>


                <div class="flex items-center justify-end gap-3 border-t border-slate-200 px-5 py-4">

                    <button
                        type="button"
                        onclick="closeViewTicketModal()"
                        class="rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">

                        Close

                    </button>


                    <button
                        type="submit"
                        class="rounded-lg bg-slate-800 px-4 py-2.5 text-sm font-medium text-white hover:bg-slate-900">

                        Update Ticket

                    </button>

                </div>

            </form>

        </div>

    </div>


    {{-- =========================================================
         JAVASCRIPT
         No @json() is used anywhere in this script.
         Ticket information comes directly from the clicked table row.
    ========================================================== --}}

    <script>

        /*
         * Opens the New Ticket modal.
         */
        function openNewTicketModal() {

            const modal = document.getElementById('newTicketModal');

            if (!modal) {
                return;
            }

            modal.classList.remove('hidden');

            modal.classList.add('flex');

            document.body.classList.add('overflow-hidden');

        }


        /*
         * Closes the New Ticket modal.
         */
        function closeNewTicketModal() {

            const modal = document.getElementById('newTicketModal');

            if (!modal) {
                return;
            }

            modal.classList.add('hidden');

            modal.classList.remove('flex');

            document.body.classList.remove('overflow-hidden');

        }


        /*
         * Opens the View Ticket modal.
         *
         * The clicked table row is passed directly to this function.
         * Therefore we do not need a JavaScript ticket array.
         */
        function openViewTicketModal(button) {

            const row = button.closest('.ticket-row');

            if (!row) {
                return;
            }


            const ticketId =
                row.dataset.id;

            const customer =
                row.dataset.customer || '—';

            const orderId =
                row.dataset.order || '—';

            const subject =
                row.dataset.subject || '—';

            const message =
                row.dataset.message || '—';

            const priority =
                row.dataset.priority || 'medium';

            const status =
                row.dataset.status || 'open';

            const adminReply =
                row.dataset.adminReply || '';


            /*
             * Set ticket number.
             */
            document.getElementById('viewTicketId').textContent =
                '#TK-S' +
                String(ticketId).padStart(4, '0');


            /*
             * Display customer information.
             */
            document.getElementById('viewCustomerName').textContent =
                customer;


            /*
             * Display order information.
             */
            document.getElementById('viewOrderId').textContent =
                orderId;


            /*
             * Display subject.
             */
            document.getElementById('viewSubject').textContent =
                subject;


            /*
             * Display customer message.
             */
            document.getElementById('viewMessage').textContent =
                message;


            /*
             * Display priority.
             */
            document.getElementById('viewPriority').textContent =
                formatPriority(priority);


            /*
             * Set current status.
             */
            document.getElementById('viewStatus').value =
                status;


            /*
             * Load existing admin reply.
             */
            document.getElementById('viewAdminReply').value =
                adminReply;


            /*
             * Set the Laravel update route.
             *
             * Route:
             * PUT /support/{supportTicket}
             */
            document.getElementById('viewTicketForm').action =
                '/support/' + ticketId;


            /*
             * Show modal.
             */
            const modal =
                document.getElementById('viewTicketModal');

            modal.classList.remove('hidden');

            modal.classList.add('flex');

            document.body.classList.add('overflow-hidden');

        }


        /*
         * Converts database priority values into readable text.
         */
        function formatPriority(priority) {

            if (priority === 'high') {
                return 'High';
            }

            if (priority === 'medium') {
                return 'Medium';
            }

            if (priority === 'low') {
                return 'Low';
            }

            return '—';

        }


        /*
         * Closes the View Ticket modal.
         */
        function closeViewTicketModal() {

            const modal =
                document.getElementById('viewTicketModal');

            if (!modal) {
                return;
            }

            modal.classList.add('hidden');

            modal.classList.remove('flex');

            document.body.classList.remove('overflow-hidden');

        }


        /*
         * Search and filter tickets.
         */
        function filterTickets() {

            const searchInput =
                document.getElementById('ticketSearch');

            const statusFilter =
                document.getElementById('statusFilter');

            const priorityFilter =
                document.getElementById('priorityFilter');


            const search =
                (searchInput.value || '').toLowerCase().trim();

            const selectedStatus =
                statusFilter.value;

            const selectedPriority =
                priorityFilter.value;


            const rows =
                document.querySelectorAll('.ticket-row');


            rows.forEach(function (row) {

                const searchableText =
                    (row.dataset.search || '').toLowerCase();

                const rowStatus =
                    row.dataset.status || '';

                const rowPriority =
                    row.dataset.priority || '';


                const matchesSearch =
                    searchableText.includes(search);

                const matchesStatus =
                    !selectedStatus ||
                    rowStatus === selectedStatus;

                const matchesPriority =
                    !selectedPriority ||
                    rowPriority === selectedPriority;


                if (
                    matchesSearch &&
                    matchesStatus &&
                    matchesPriority
                ) {

                    row.classList.remove('hidden');

                } else {

                    row.classList.add('hidden');

                }

            });

        }


        /*
         * Close both modals when the Escape key is pressed.
         */
        document.addEventListener('keydown', function (event) {

            if (event.key === 'Escape') {

                closeNewTicketModal();

                closeViewTicketModal();

            }

        });


        /*
         * Clicking outside the modal content closes the modal.
         */
        document.getElementById('newTicketModal')
            ?.addEventListener('click', function (event) {

                if (event.target === this) {

                    closeNewTicketModal();

                }

            });


        document.getElementById('viewTicketModal')
            ?.addEventListener('click', function (event) {

                if (event.target === this) {

                    closeViewTicketModal();

                }

            });


        /*
         * Initialize Lucide icons when available.
         */
        document.addEventListener('DOMContentLoaded', function () {

            if (typeof lucide !== 'undefined') {

                lucide.createIcons();

            }

        });

    </script>

@endsection

