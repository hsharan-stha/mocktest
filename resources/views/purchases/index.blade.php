<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Purchases') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 text-green-600 font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg p-6">
                <form action="{{ route('purchase.list') }}" method="GET"
                    class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-6 space-y-4">

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <input type="text" name="purchase_id" value="{{ request('purchase_id') }}"
                            placeholder="Search by Purchase ID"
                            class="px-4 py-2 border rounded-md dark:bg-gray-700 dark:text-gray-100 w-full focus:outline-none focus:ring-2 focus:ring-blue-500" />
                        <input type="text" name="name" value="{{ request('name') }}"
                            placeholder="Search by User Name"
                            class="px-4 py-2 border rounded-md dark:bg-gray-700 dark:text-gray-100 w-full focus:outline-none focus:ring-2 focus:ring-blue-500" />


                        <input type="text" name="email" value="{{ request('email') }}"
                            placeholder="Search by Email"
                            class="px-4 py-2 border rounded-md dark:bg-gray-700 dark:text-gray-100 w-full focus:outline-none focus:ring-2 focus:ring-blue-500" />


                        <input type="date" name="created_date" value="{{ request('created_date') }}"
                            placeholder="Search by Created Date"
                            class="px-4 py-2 border rounded-md dark:bg-gray-700 dark:text-gray-100 w-full focus:outline-none focus:ring-2 focus:ring-blue-500" />
                    </div>

                    <div class="flex space-x-4">
                        <button type="submit" class="px-4 py-2 bg-blue-600 0 text-white  rounded hover:bg-blue-700">
                            Search
                        </button>
                        <a href="{{ route('purchase.list') }}"
                            class="px-4 py-2 bg-gray-400  text-white  rounded hover:bg-gray-500 ">
                            Clear
                        </a>
                    </div>
                </form>

                @php($canDelete = (int) auth()->user()->role_id === 1)
                <style>
                    .purchase-row {flex-wrap:wrap; gap:12px; padding:10px 0}
                    .purchase-row > .w-1\/4 {width:auto; overflow-wrap:anywhere}
                    .purchase-row .purchase-actions {flex-wrap:wrap; gap:8px}
                    .purchase-save {display:inline-flex; align-items:center; justify-content:center; gap:6px; padding:10px 18px; border-radius:8px; background:#1d4ed8; color:white; font-size:14px; font-weight:700; box-shadow:0 2px 4px #1d4ed833}
                    .purchase-save:hover:enabled {background:#1e40af}
                    .purchase-save:disabled {opacity:.55; cursor:not-allowed; box-shadow:none}
                    .purchase-actions .purchase-delete {background:transparent; border-color:transparent; color:inherit; opacity:.75; font-weight:500; padding:8px}
                    .purchase-actions .purchase-delete:hover:enabled {background:#fff1f2; color:#be123c; opacity:1}
                    .purchase-actions button:focus-visible {outline:3px solid #60a5fa; outline-offset:2px}
                    .purchase-delete, .purchase-cancel {display:inline-flex; align-items:center; gap:6px; border-radius:8px; padding:8px 12px; font-size:14px; font-weight:600; border:1px solid #fecdd3; background:#fff1f2; color:#be123c}
                    .purchase-delete:disabled {opacity:.5; cursor:not-allowed}
                    .purchase-delete:hover:enabled, .purchase-dialog .purchase-delete {background:#be123c; color:white; border-color:#be123c}
                    .purchase-cancel {background:#f8fafc; color:#334155; border-color:#cbd5e1}
                    .purchase-dialog {margin:auto; width:min(440px,92vw); border-radius:16px; padding:24px; background:white; color:#172033}
                    .purchase-dialog::backdrop {background:rgba(15,23,42,.58)}
                </style>
                <div x-data="{
                    pageIds: @js($purchases->pluck('id')->map(fn ($id) => (string) $id)->values()),
                    selected: [], pending: [], title: '',
                    askDelete(ids, title) {
                        this.pending = [...ids];
                        this.title = title;
                        this.$nextTick(() => this.$refs.confirmDelete.showModal());
                    }
                }">
                @if ($canDelete && $purchases->isNotEmpty())
                    <div class="flex items-center justify-between mb-4 text-gray-900 dark:text-gray-100">
                        <label>
                            <input type="checkbox" :checked="selected.length === pageIds.length"
                                   x-effect="$el.indeterminate = selected.length > 0 && selected.length < pageIds.length"
                                   @change="selected = $event.target.checked ? [...pageIds] : []">
                            Select all on this page
                        </label>
                        <button type="button" class="purchase-delete" :disabled="!selected.length"
                                @click="askDelete(selected, 'Delete selected purchases (' + selected.length + ')?')">
                            Delete selected (<span x-text="selected.length"></span>)
                        </button>
                    </div>
                    @if ($errors->any())
                        <p class="text-red-600">{{ $errors->first() }}</p>
                    @endif
                    <dialog class="purchase-dialog" x-ref="confirmDelete" aria-labelledby="purchase-title" aria-describedby="purchase-warning">
                        <h3 class="text-lg font-bold" id="purchase-title" x-text="title"></h3>
                        <p class="my-4" id="purchase-warning">This permanently deletes the selected purchase records, all their details, and any remaining book access they provide. You cannot undo this.</p>
                        <form method="POST" action="{{ route('purchase.destroy') }}" class="flex justify-end gap-2">
                            @csrf
                            @method('DELETE')
                            <template x-for="id in pending" :key="id">
                                <input type="hidden" name="ids[]" :value="id">
                            </template>
                            <button type="button" class="purchase-cancel" autofocus @click="$refs.confirmDelete.close()">Cancel</button>
                            <button type="submit" class="purchase-delete" name="confirmed" value="1">Delete permanently</button>
                        </form>
                    </dialog>
                @endif
                <ul class="space-y-3">
                    @forelse($purchases as $purchase)
                        <li x-data="{
                            original: {{ $purchase->is_paid ? 'true' : 'false' }},
                            current: {{ $purchase->is_paid ? 'true' : 'false' }},
                            expanded: false
                        }" class="border-b pb-2">
                            {{-- Main row --}}
                            <div class="purchase-row flex justify-between items-center">
                                <div class="w-1/4 text-left">
                                    @if ($canDelete)
                                        <input type="checkbox" x-model="selected" value="{{ $purchase->id }}"
                                               aria-label="Select purchase {{ $purchase->purchase_date }}">
                                    @endif
                                    <span
                                        class="text-gray-900 dark:text-gray-100">{{ $purchase->purchase_date }}</span>
                                </div>
                                <div class="w-1/4 text-center hidden">
                                    <span class="text-gray-900 dark:text-gray-100">{{ $purchase->item_count }}</span>
                                </div>
                                <div class="w-1/4 text-center">
                                    <span
                                        class="text-gray-900 dark:text-gray-100">{{ $purchase->user->name ?? '-' }}</span>
                                </div>
                                <div class="w-1/4 text-center">
                                    <span
                                        class="text-gray-900 dark:text-gray-100">{{ $purchase->user->email ?? '-' }}</span>
                                </div>
                                <div class="w-1/4 text-center">
                                    <span
                                        class="text-gray-900 dark:text-gray-100 font-semibold bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded">
                                        Rs.{{ number_format($purchase->total_amount) }}
                                    </span>
                                </div>
                                <div class="w-1/4 text-center">
                                    <span class="text-gray-900 dark:text-gray-100">{{ $purchase->created_at }}</span>
                                </div>

                                {{-- Toggle + Save --}}
                                <div
                                    class="purchase-actions text-gray-900 dark:text-gray-100 flex items-center justify-end">
                                    {{-- Expand/collapse button --}}
                                    <button @click="expanded = !expanded" class="text-sm ">
                                        <span x-text="expanded ? '▲ Hide' : '▼ Show'"></span>
                                    </button>

                                    {{-- Paid Toggle with Status Label --}}
                                    <div class="flex items-center space-x-3">
                                        {{-- Toggle switch --}}
                                        <label class="inline-flex relative items-center cursor-pointer">
                                            <input type="checkbox" x-model="current" class="sr-only peer">
                                            <div
                                                class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-500
            dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-600 peer-checked:bg-blue-600
            after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300
            after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full 
            peer-checked:after:border-white relative">
                                            </div>
                                        </label>

                                        {{-- Status Label --}}
                                        <span class="text-sm font-semibold"
                                            :class="current ? 'text-green-600' : 'text-red-500'"
                                            x-text="current ? 'Paid' : 'Unpaid'">
                                        </span>
                                    </div>

                                    <form action="{{ route('purchase.update') }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="is_paid" :value="current ? 1 : 0">
                                        <input type="hidden" name="id" value="{{ $purchase->id }}">

                                        @foreach (request()->query() as $key => $value)
                                            <input type="hidden" name="{{ $key }}"
                                                value="{{ $value }}">
                                        @endforeach

                                        <button type="submit" class="purchase-save" disabled :disabled="original === current"
                                                aria-label="Save payment status for purchase {{ $purchase->purchase_date }}">
                                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="m5 12 4 4L19 6"/>
                                            </svg>
                                            Save
                                        </button>
                                    </form>
                                    @if ($canDelete)
                                        <button type="button" class="purchase-delete" data-number="{{ $purchase->purchase_date }}"
                                                @click="askDelete(['{{ $purchase->id }}'], 'Delete purchase #' + $el.dataset.number + '?')">
                                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                                <path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7"/>
                                            </svg>
                                            Delete
                                        </button>
                                    @endif

                                </div>
                            </div>

                            {{-- Expandable Row --}}
                            <div x-show="expanded"
                                class="mt-3 p-4 bg-gray-50 dark:bg-gray-700 rounded text-sm text-gray-800 dark:text-gray-200">

                                <p><strong>Purchase ID:</strong> {{ $purchase->purchase_date }}</p>
                                <div
                                    class="bg-gray-50 dark:bg-gray-800 p-4 rounded-md shadow-sm border border-gray-200 dark:border-gray-700">
                                    <h3 class="text-base font-semibold text-gray-700 dark:text-gray-100 mb-2">📚
                                        Purchase Details</h3>

                                    <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                                        @foreach ($purchase->details as $detail)
                                            <li class="py-2 flex justify-between items-center">
                                                <div>
                                                    <span class="text-sm text-gray-800 dark:text-gray-200">
                                                        {{ $detail->book->name ?? '📕 Unknown Book' }}
                                                    </span>


                                                    <span
                                                        class="bg-blue-100 text-blue-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-sm dark:bg-blue-900 dark:text-blue-300">
                                                        {{ number_format($detail->quantity) }}
                                                    </span>
                                                </div>
                                                <span class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                    Rs.{{ number_format($detail->price) }}
                                                </span>

                                            </li>
                                        @endforeach
                                    </ul>

                                    <div
                                        class="border-t border-gray-200 dark:border-gray-700 mt-4 pt-3 flex justify-between items-center">
                                        <span
                                            class="text-sm font-semibold text-gray-600 dark:text-gray-300">Total</span>
                                        <span class="text-base font-bold text-blue-600 dark:text-blue-400">
                                            Rs.{{ number_format($purchase->total_amount) }}
                                        </span>
                                    </div>
                                </div>


                            </div>
                        </li>
                    @empty
                        <li class="text-gray-500">No any purchase</li>
                    @endforelse
                </ul>
                </div>
                <div class="mt-6 flex justify-center rounded px-4 py-2">
                    {{ $purchases->onEachSide(1)->links('vendor.pagination.tailwind') }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
