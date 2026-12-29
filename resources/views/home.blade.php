<x-entry-layout>
    <link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
    <section class="catalog">
        <header>
            <h1>{{ __('home.catalog') }}</h1>
            <nav aria-label="{{ __('home.catalog') }}" hidden>
                <button type="button" aria-label="{{ __('pagination.previous') }}">&#8249;</button>
                <output></output>
                <button type="button" aria-label="{{ __('pagination.next') }}">&#8250;</button>
            </nav>
        </header>
        <form method="GET" action="{{ route('index') }}">
            <select name="category_id" aria-label="{{ __('home.category') }}">
                <option value="">{{ __('home.category') }}</option>
                @foreach ($categoryList as $category)
                    <option value="{{ $category->id }}" @selected(($filteredData['category_id'] ?? '') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <input type="search" name="book_name" aria-label="{{ __('home.book_name') }}"
                placeholder="{{ __('home.book_name') }}" value="{{ $filteredData['book_name'] ?? '' }}">
            <button>{{ __('home.search') }}</button>
            <a href="{{ route('index') }}">{{ __('home.clear') }}</a>
        </form>
        <div class="catalog-grid">
            @foreach ($categories as $category)
                @foreach ($category->books as $book)
                    <article>
                        <a href="{{ route('detail.view', $book->id) }}" title="{{ $book->name }}">
                            <img loading="lazy" src="{{ asset($book->images) }}" alt="">
                            <small title="{{ $category->name }}">{{ $category->name }}</small>
                            <h2>{{ $book->name }}</h2>
                            <strong>Rs. {{ number_format($book->price) }}</strong>
                        </a>
                        <button type="button" onclick="addToCart(this, @js($book), 1)">
                            <span class="button-text">{{ __('home.addToCart') }}</span>
                            <span class="loading hidden">{{ __('home.loading') }}</span>
                        </button>
                    </article>
                @endforeach
            @endforeach
            @if ($categories->every(fn ($category) => $category->books->isEmpty()))
                <p>{{ __('home.noResults') }}</p>
            @endif
        </div>
    </section>

    <script>
        (() => {
            const grid = document.querySelector('.catalog-grid');
            const books = [...grid.querySelectorAll('article')];
            if (!books.length) return;

            const pager = document.querySelector('.catalog nav');
            const [previous, next] = pager.querySelectorAll('button');
            let first = 0;
            let capacity = 0;

            function showPage(start) {
                first = Math.floor(start / capacity) * capacity;
                books.forEach((book, i) => book.hidden = i < first || i >= first + capacity);
                pager.hidden = books.length <= capacity;
                previous.disabled = first === 0;
                next.disabled = first + capacity >= books.length;
                pager.querySelector('output').value = (first / capacity + 1) + ' / ' + Math.ceil(books.length / capacity);
            }

            previous.onclick = () => showPage(first - capacity);
            next.onclick = () => showPage(first + capacity);

            // Measure the actual space left after navigation and filters.
            new ResizeObserver(() => {
                const style = getComputedStyle(grid);
                const gap = parseFloat(style.rowGap);
                const rows = Math.max(1, Math.floor((grid.clientHeight + gap) / (parseFloat(style.gridAutoRows) + gap)));
                const columns = style.gridTemplateColumns.split(' ').length;
                if (capacity !== rows * columns) {
                    capacity = rows * columns;
                    showPage(first);
                }
            }).observe(grid);
        })();
    </script>

    <script>
        function addToCartBulk(payload) {
            const isLoggedIn = @json(Auth::check());
            const isEmailVerified = isLoggedIn ? @json(Auth::check() && Auth::user()->hasVerifiedEmail()) : false;

            if (isLoggedIn && isEmailVerified) {
                fetch('/cart-bulk', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ items: JSON.parse(payload) })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            localStorage.removeItem("cart_items");
                            window.location.href = "/cart-web";
                        }
                    })
                    .catch(error => console.error('Error:', error));
            } else if (isLoggedIn) {
                showToast("'Please verify your email before adding items to the cart.");
            }
        }
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const isLoggedIn = @json(Auth::check());
            const cartCount = {{ isset($cartCount) ? $cartCount : 0 }};
            
            // Update cart count display
            if (typeof cartCountdisplay === 'function') {
                cartCountdisplay(cartCount);
            }
            
            // Update logged in devices count
            if (typeof loggedInDevicesCount === 'function') {
                loggedInDevicesCount({{ isset($loggedInDevices) ? $loggedInDevices : 0 }});
            }
            
            // Initialize cart display based on login status
            if (isLoggedIn) {
                if (typeof renderCartFromApi === 'function') {
                    renderCartFromApi();
                }
            } else {
                if (typeof renderGuestCart === 'function') {
                    renderGuestCart();
                }
            }
        });
    </script>

</x-entry-layout>
