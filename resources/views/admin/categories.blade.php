@extends('admin.layouts.app')

@section('title', 'Categories')

@section('content')

    {{-- =========================================================
         CATEGORY PAGE HEADER
         Provides the page title, short description and primary
         action button for creating a new category.
    ========================================================== --}}

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Categories
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Manage food categories for your kitchen.
            </p>
        </div>

        <button
            type="button"
            onclick="openCreateCategoryModal()"
            class="inline-flex items-center justify-center gap-2 rounded-lg
                   bg-slate-800 px-4 py-2.5 text-sm font-medium text-white
                   transition hover:bg-slate-900">

            <i data-lucide="plus" class="h-4 w-4"></i>

            Add Category

        </button>

    </div>


    {{-- =========================================================
         SUCCESS / STATUS MESSAGE
         Displays the success message returned by the controller
         after create, update or delete operations.
    ========================================================== --}}

    @if (session('success'))

        <div
            class="mb-5 flex items-center gap-3 rounded-lg
                   border border-green-200 bg-green-50
                   px-4 py-3 text-sm text-green-700">

            <i data-lucide="circle-check" class="h-5 w-5"></i>

            <span>
                {{ session('success') }}
            </span>

        </div>

    @endif


    {{-- =========================================================
         VALIDATION ERROR SUMMARY
         Shows validation errors returned by Laravel when the
         submitted category data does not satisfy the rules.
    ========================================================== --}}

    @if ($errors->any())

        <div
            class="mb-5 rounded-lg border border-red-200
                   bg-red-50 px-4 py-3 text-sm text-red-700">

            <p class="font-medium">
                Please correct the following errors:
            </p>

            <ul class="mt-2 list-disc space-y-1 pl-5">

                @foreach ($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- =========================================================
         CATEGORY LIST CARD
         The category collection supplied by CategoryController
         is rendered in a responsive table.
    ========================================================== --}}

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">

        {{-- Table Header --}}

        <div class="border-b border-slate-200 px-5 py-4">

            <h2 class="text-base font-semibold text-slate-800">
                All Categories
            </h2>

            <p class="mt-1 text-xs text-slate-500">
                View and manage all food categories.
            </p>

        </div>


        {{-- Responsive Table Container --}}

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead>

                    <tr class="border-b border-slate-200 text-left text-xs text-slate-500">

                        <th class="px-5 py-3 font-medium">
                            #
                        </th>

                        <th class="px-5 py-3 font-medium">
                            Category
                        </th>

                        <th class="px-5 py-3 font-medium">
                            Description
                        </th>

                        <th class="px-5 py-3 font-medium">
                            Status
                        </th>

                        <th class="px-5 py-3 text-right font-medium">
                            Actions
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse ($categories as $category)

                        <tr class="transition hover:bg-slate-50">

                            {{-- Category ID --}}

                            <td class="px-5 py-4 font-medium text-slate-500">
                                {{ $category->id }}
                            </td>


                            {{-- Category Name --}}

                            <td class="px-5 py-4">

                                <div class="font-medium text-slate-800">
                                    {{ $category->name }}
                                </div>

                            </td>


                            {{-- Category Description --}}

                            <td class="px-5 py-4 text-slate-600">

                                {{ $category->description ?: 'No description' }}

                            </td>


                            {{-- Category Status --}}

                            <td class="px-5 py-4">

                                @if ($category->status === 'active')

                                    <span
                                        class="inline-flex items-center rounded-full
                                               bg-green-50 px-2.5 py-1
                                               text-xs font-medium text-green-700">

                                        Active

                                    </span>

                                @else

                                    <span
                                        class="inline-flex items-center rounded-full
                                               bg-slate-100 px-2.5 py-1
                                               text-xs font-medium text-slate-600">

                                        Inactive

                                    </span>

                                @endif

                            </td>


                            {{-- Category Actions --}}

                            <td class="px-5 py-4">

                                <div class="flex justify-end gap-2">

                                    {{-- Edit Action
                                         Opens the shared category modal and
                                         pre-populates it with the selected
                                         category's current information. --}}

                                    <button
                                        type="button"
                                        onclick="openEditCategoryModal(
                                            {{ $category->id }},
                                            @js($category->name),
                                            @js($category->description ?? ''),
                                            @js($category->status)
                                        )"
                                        class="rounded-lg p-2 text-slate-500
                                               transition hover:bg-slate-100
                                               hover:text-slate-800"
                                        title="Edit Category">

                                        <i
                                            data-lucide="pencil"
                                            class="h-4 w-4">
                                        </i>

                                    </button>


                                    {{-- Delete Action
                                         Opens a confirmation dialog before
                                         submitting the DELETE request. --}}

                                    <button
                                        type="button"
                                        onclick="openDeleteCategoryModal(
                                            {{ $category->id }},
                                            @js($category->name)
                                        )"
                                        class="rounded-lg p-2 text-slate-500
                                               transition hover:bg-red-50
                                               hover:text-red-600"
                                        title="Delete Category">

                                        <i
                                            data-lucide="trash-2"
                                            class="h-4 w-4">
                                        </i>

                                    </button>

                                </div>

                            </td>

                        </tr>

                    @empty

                        {{-- Empty State
                             Displayed when no category records exist
                             in the database. --}}

                        <tr>

                            <td
                                colspan="5"
                                class="px-5 py-12 text-center">

                                <div class="flex flex-col items-center">

                                    <div
                                        class="mb-3 flex h-12 w-12 items-center
                                               justify-center rounded-full
                                               bg-slate-100">

                                        <i
                                            data-lucide="folder-open"
                                            class="h-6 w-6 text-slate-500">
                                        </i>

                                    </div>

                                    <h3 class="text-sm font-semibold text-slate-800">
                                        No categories found
                                    </h3>

                                    <p class="mt-1 text-xs text-slate-500">
                                        Create your first food category to get started.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- =========================================================
         CREATE / EDIT CATEGORY MODAL
         A single reusable modal handles both creation and editing.
         JavaScript changes the form action and HTTP method when
         switching between Create and Edit modes.
    ========================================================== --}}

    <div
        id="categoryModal"
        class="fixed inset-0 z-50 hidden items-center justify-center
               bg-slate-900/50 px-4">

        <div
            class="w-full max-w-md rounded-xl bg-white shadow-xl">


            {{-- Modal Header --}}

            <div
                class="flex items-center justify-between
                       border-b border-slate-200 px-5 py-4">

                <div>

                    <h2
                        id="categoryModalTitle"
                        class="text-lg font-semibold text-slate-800">

                        Add Category

                    </h2>

                    <p
                        id="categoryModalDescription"
                        class="mt-1 text-xs text-slate-500">

                        Create a new food category.

                    </p>

                </div>


                <button
                    type="button"
                    onclick="closeCategoryModal()"
                    class="rounded-lg p-2 text-slate-400
                           transition hover:bg-slate-100
                           hover:text-slate-700">

                    <i
                        data-lucide="x"
                        class="h-5 w-5">
                    </i>

                </button>

            </div>


            {{-- =================================================
                 CATEGORY FORM
                 The same form is used for both Create and Update.
                 Laravel's CSRF token protects the request from
                 unauthorized cross-site submissions.
            ================================================== --}}

            <form
                id="categoryForm"
                action="{{ route('categories.store') }}"
                method="POST">

                @csrf

                {{-- Hidden category identifier
                     Used by JavaScript to keep track of the
                     selected category while editing. --}}

                <input
                    type="hidden"
                    id="categoryId"
                    name="category_id"
                    value="">


                <div class="space-y-4 px-5 py-5">

                    {{-- Category Name --}}

                    <div>

                        <label
                            for="categoryName"
                            class="mb-1.5 block text-sm font-medium text-slate-700">

                            Category Name

                        </label>

                        <input
                            id="categoryName"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            placeholder="e.g. Pizza"
                            class="w-full rounded-lg border border-slate-200
                                   px-3 py-2.5 text-sm text-slate-700
                                   placeholder:text-slate-400
                                   focus:border-slate-400
                                   focus:outline-none
                                   focus:ring-2 focus:ring-slate-100">

                    </div>


                    {{-- Category Description --}}

                    <div>

                        <label
                            for="categoryDescription"
                            class="mb-1.5 block text-sm font-medium text-slate-700">

                            Description

                        </label>

                        <textarea
                            id="categoryDescription"
                            name="description"
                            rows="3"
                            placeholder="Enter category description..."
                            class="w-full resize-none rounded-lg
                                   border border-slate-200
                                   px-3 py-2.5 text-sm text-slate-700
                                   placeholder:text-slate-400
                                   focus:border-slate-400
                                   focus:outline-none
                                   focus:ring-2 focus:ring-slate-100">{{ old('description') }}</textarea>

                    </div>


                    {{-- Category Status --}}

                    <div>

                        <label
                            for="categoryStatus"
                            class="mb-1.5 block text-sm font-medium text-slate-700">

                            Status

                        </label>

                        <select
                            id="categoryStatus"
                            name="status"
                            class="w-full rounded-lg border border-slate-200
                                   bg-white px-3 py-2.5 text-sm text-slate-700
                                   focus:border-slate-400
                                   focus:outline-none
                                   focus:ring-2 focus:ring-slate-100">

                            <option value="active">
                                Active
                            </option>

                            <option value="inactive">
                                Inactive
                            </option>

                        </select>

                    </div>

                </div>


                {{-- Modal Footer / Form Actions --}}

                <div
                    class="flex justify-end gap-3
                           border-t border-slate-200 px-5 py-4">

                    <button
                        type="button"
                        onclick="closeCategoryModal()"
                        class="rounded-lg border border-slate-200
                               px-4 py-2.5 text-sm font-medium
                               text-slate-600 transition
                               hover:bg-slate-50">

                        Cancel

                    </button>


                    <button
                        id="categorySubmitButton"
                        type="submit"
                        class="rounded-lg bg-slate-800
                               px-4 py-2.5 text-sm font-medium
                               text-white transition
                               hover:bg-slate-900">

                        Add Category

                    </button>

                </div>

            </form>

        </div>

    </div>


    {{-- =========================================================
         DELETE CONFIRMATION MODAL
         Prevents accidental deletion by requiring the administrator
         to explicitly confirm the delete operation.
    ========================================================== --}}

    <div
        id="deleteCategoryModal"
        class="fixed inset-0 z-50 hidden items-center justify-center
               bg-slate-900/50 px-4">

        <div class="w-full max-w-sm rounded-xl bg-white shadow-xl">

            <div class="p-5">

                <div
                    class="mb-4 flex h-11 w-11 items-center justify-center
                           rounded-full bg-red-50">

                    <i
                        data-lucide="trash-2"
                        class="h-5 w-5 text-red-600">
                    </i>

                </div>


                <h2 class="text-lg font-semibold text-slate-800">
                    Delete Category
                </h2>


                <p class="mt-2 text-sm leading-6 text-slate-500">

                    Are you sure you want to delete

                    <span
                        id="deleteCategoryName"
                        class="font-medium text-slate-700">
                    </span>?

                    This action cannot be undone.

                </p>

            </div>


            {{-- Delete Confirmation Actions --}}

            <div
                class="flex justify-end gap-3
                       border-t border-slate-200 px-5 py-4">

                <button
                    type="button"
                    onclick="closeDeleteCategoryModal()"
                    class="rounded-lg border border-slate-200
                           px-4 py-2.5 text-sm font-medium
                           text-slate-600 transition
                           hover:bg-slate-50">

                    Cancel

                </button>


                <button
                    id="confirmDeleteCategoryButton"
                    type="button"
                    class="rounded-lg bg-red-600
                           px-4 py-2.5 text-sm font-medium
                           text-white transition
                           hover:bg-red-700">

                    Delete

                </button>

            </div>

        </div>

    </div>


    {{-- =========================================================
         HIDDEN DELETE FORM
         Laravel's @method('DELETE') directive converts the browser's
         POST submission into an HTTP DELETE request expected by the
         resource controller's destroy() method.
    ========================================================== --}}

    <form
        id="deleteCategoryForm"
        method="POST"
        class="hidden">

        @csrf

        @method('DELETE')

    </form>


    {{-- =========================================================
         CATEGORY MANAGEMENT JAVASCRIPT
         Handles modal state, Create/Edit mode switching and
         Delete confirmation without requiring separate pages.
    ========================================================== --}}

    <script>

        /*
        |--------------------------------------------------------------------------
        | CREATE CATEGORY
        |--------------------------------------------------------------------------
        | Resets the shared modal and prepares the form for a new
        | category creation request.
        */

        function openCreateCategoryModal()
        {
            const modal =
                document.getElementById('categoryModal');

            const form =
                document.getElementById('categoryForm');

            const title =
                document.getElementById('categoryModalTitle');

            const description =
                document.getElementById('categoryModalDescription');

            const submitButton =
                document.getElementById('categorySubmitButton');

            const categoryId =
                document.getElementById('categoryId');

            const nameInput =
                document.getElementById('categoryName');

            const descriptionInput =
                document.getElementById('categoryDescription');

            const statusInput =
                document.getElementById('categoryStatus');


            // Restore the default Store endpoint.
            form.action =
                "{{ route('categories.store') }}";


            // Remove Laravel's PUT method override when
            // switching back from Edit to Create mode.
            const methodInput =
                form.querySelector('input[name="_method"]');

            if (methodInput) {
                methodInput.remove();
            }


            // Reset form values.
            categoryId.value = '';
            nameInput.value = '';
            descriptionInput.value = '';
            statusInput.value = 'active';


            // Restore Create mode text.
            title.textContent =
                'Add Category';

            description.textContent =
                'Create a new food category.';

            submitButton.textContent =
                'Add Category';


            // Display the modal.
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }


        /*
        |--------------------------------------------------------------------------
        | EDIT CATEGORY
        |--------------------------------------------------------------------------
        | Loads the selected category into the shared modal and changes
        | the form request to the resource controller's update endpoint.
        */

        function openEditCategoryModal(
            id,
            name,
            categoryDescription,
            status
        )
        {
            const modal =
                document.getElementById('categoryModal');

            const form =
                document.getElementById('categoryForm');

            const title =
                document.getElementById('categoryModalTitle');

            const description =
                document.getElementById('categoryModalDescription');

            const submitButton =
                document.getElementById('categorySubmitButton');

            const categoryId =
                document.getElementById('categoryId');

            const nameInput =
                document.getElementById('categoryName');

            const descriptionInput =
                document.getElementById('categoryDescription');

            const statusInput =
                document.getElementById('categoryStatus');


            // Point the form to the selected category's
            // resource update endpoint.
            form.action =
                `/categories/${id}`;


            // Laravel uses this hidden field to interpret the
            // browser's POST request as an HTTP PUT request.
            let methodInput =
                form.querySelector('input[name="_method"]');


            if (!methodInput) {

                methodInput =
                    document.createElement('input');

                methodInput.type =
                    'hidden';

                methodInput.name =
                    '_method';

                form.appendChild(methodInput);
            }


            methodInput.value =
                'PUT';


            // Populate the selected category's current values.
            categoryId.value =
                id;

            nameInput.value =
                name;

            descriptionInput.value =
                categoryDescription;

            statusInput.value =
                status;


            // Switch the modal to Edit mode.
            title.textContent =
                'Edit Category';

            description.textContent =
                'Update the category information.';

            submitButton.textContent =
                'Update Category';


            // Display the modal.
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }


        /*
        |--------------------------------------------------------------------------
        | CLOSE CATEGORY MODAL
        |--------------------------------------------------------------------------
        | Hides the shared Create/Edit modal.
        */

        function closeCategoryModal()
        {
            const modal =
                document.getElementById('categoryModal');

            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }


        /*
        |--------------------------------------------------------------------------
        | OPEN DELETE CONFIRMATION
        |--------------------------------------------------------------------------
        | Sets the selected category information and prepares the hidden
        | DELETE form for submission after administrator confirmation.
        */

        function openDeleteCategoryModal(
            id,
            name
        )
        {
            const modal =
                document.getElementById('deleteCategoryModal');

            const categoryName =
                document.getElementById('deleteCategoryName');

            const deleteForm =
                document.getElementById('deleteCategoryForm');

            const confirmButton =
                document.getElementById(
                    'confirmDeleteCategoryButton'
                );


            // Display the selected category name.
            categoryName.textContent =
                `"${name}"`;


            // Point the form to the selected resource.
            deleteForm.action =
                `/categories/${id}`;


            // Submit the DELETE request only after confirmation.
            confirmButton.onclick =
                function () {

                    deleteForm.submit();

                };


            // Display the confirmation modal.
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }


        /*
        |--------------------------------------------------------------------------
        | CLOSE DELETE MODAL
        |--------------------------------------------------------------------------
        | Hides the delete confirmation dialog without performing
        | any database operation.
        */

        function closeDeleteCategoryModal()
        {
            const modal =
                document.getElementById(
                    'deleteCategoryModal'
                );

            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }


        /*
        |--------------------------------------------------------------------------
        | ICON INITIALIZATION
        |--------------------------------------------------------------------------
        | Refreshes Lucide icons after the page has loaded.
        |--------------------------------------------------------------------------
        */

        document.addEventListener(
            'DOMContentLoaded',
            function () {

                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }

            }
        );

    </script>

@endsection
```
