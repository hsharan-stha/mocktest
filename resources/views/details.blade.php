<x-entry-layout>
    <div class="max-w-4xl mx-auto space-y-6" style="overflow-wrap:anywhere">
        <section class="flex items-center gap-4 sm:gap-6 bg-white border border-slate-200 rounded-xl shadow-sm p-4 sm:p-8">
            <img src="{{ asset($bookDetails->images) }}" alt="{{ $bookDetails->name }}"
                class="w-1/4 rounded-lg shadow-md" style="max-height:32vh;object-fit:contain">
            <div class="flex-1 space-y-4">
                <h1 class="text-2xl font-semibold text-slate-900">{{ $bookDetails->name }}</h1>
                <p class="text-sm text-slate-500">
                    <strong class="text-xl text-primary-700">Rs. {{ $bookDetails->price }}</strong>
                    ({{ __('details.taxIncluded') }})
                </p>
                <div class="grid sm:grid-cols-2 gap-3">
                    <button type="button" onclick="addToCart(this, @js($bookDetails->withoutRelations()), 1)"
                        class="bg-accent-500 text-white font-bold py-3 rounded-lg hover:bg-accent-600">
                        <span class="button-text">{{ __('details.addToCart') }}</span>
                        <span class="loading hidden">{{ __('details.loading') }}</span>
                    </button>
                    <button type="button" onclick="addToCart(this, @js($bookDetails->withoutRelations()), 1, true)" id="buyNow"
                        class="bg-primary-600 text-white font-bold py-3 rounded-lg hover:bg-primary-700">
                        <span class="button-text">{{ __('details.buyNow') }}</span>
                        <span class="loading hidden">{{ __('details.loading') }}</span>
                    </button>
                </div>
            </div>
        </section>

        @if ($bookDetails->pages->isNotEmpty())
            <section class="space-y-3">
                <h2 class="text-lg font-semibold text-slate-900">{{ __('details.samples') }}</h2>
                <div class="grid sm:grid-cols-2 gap-4">
                    @foreach ($bookDetails->pages as $page)
                        <article class="bg-white rounded-xl border border-slate-200 p-4 space-y-3">
                            <h3 class="font-semibold">{{ $loop->iteration }}. {{ $page->question }}</h3>
                            <ol class="space-y-2">
                                @foreach ([$page->option1, $page->option2, $page->option3, $page->option4] as $option)
                                    <li class="bg-slate-50 rounded-lg px-3 py-2">{{ $option }}</li>
                                @endforeach
                            </ol>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-entry-layout>
