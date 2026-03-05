@extends('layouts.app')

@section('content')
<div class="results-container">
    <div class="results-inner">
        <div class="title">
            <h1 class="dough-title">Your pizza dough 🍕</h1>
            <a href="{{ url('/?'. http_build_query($dough->toQueryParams())) }}" class="close">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Back">
                    <path d="M12 9.6L2.4 0L0 2.4L9.6 12L0 21.6L2.4 24L12 14.4L21.6 24L24 21.6L14.4 12L24 2.4L21.6 0L12 9.6Z" fill="white"></path>
                </svg>
            </a>
        </div>
        <div class="base-info first">
            <div class="left">Total pizzas:</div>
            <div class="right">{{ $dough->getPizzas() }}</div>
        </div>
        <div class="base-info">
            <div class="left">Weight per pizza:</div>
            <div class="right">
                {{ number_format($dough->getWeight()) }}g
            </div>
        </div>
        <div class="base-info">
            <div class="left">Total dough weight:</div>
            <div class="right">
                {{ number_format($dough->totalDoughWeight()) }}g
            </div>
        </div>
        <div class="base-info last">
            <div class="left">Dough type:</div>
            <div class="right">
                {{ $dough->doughTypeHuman() }}
            </div>
        </div>
        <h1 class="dough-ingredients">Dough ingredients 🍞</h1>
        @foreach($dough->ingredients() as $ingredient)
            <div class="ingredient-wrapper">
                <div class="ingredient-base">
                    <div class="ingredient-element">{{ $ingredient->name }}</div>
                    <div class="ingredient-element number">{{ $ingredient->formattedGrams() }}g</div>
                    <div class="ingredient-element number">{{ $ingredient->formattedPercentage() }}</div>
                </div>
                @if($ingredient->description)
                    <div class="ingredient-description">
                        {!! $ingredient->description !!}
                    </div>
                @endif
            </div>
        @endforeach
        @php
            $videoUrl = ($dough->getDoughType()->value === 'yeast')
                ? 'https://www.youtube.com/watch?v=l0nAMbbYziI'
                : 'https://www.youtube.com/watch?v=-60DxtcJ9Fo';
        @endphp
        <div class="instructions instructions-cta">
            <h1>Make the dough next 📚</h1>
            <p>Your ingredients are calculated. Follow the steps below to mix, ferment, and bake.</p>
            <div class="cta-group">
                <div><a class="cta" href="https://breadco.de/pizza-text" target="_blank" rel="noopener">Read the full recipe »</a></div>
                <div><a class="cta" href="{{ $videoUrl }}" target="_blank" rel="noopener">Watch the video »</a></div>
                <div><a class="cta primary" href="https://breadco.de/support" target="_blank" rel="noopener">Support & Buy me flour »</a></div>
                <div><a class="cta primary" href="https://breadco.de/hardcover-book" target="_blank" rel="noopener">Support & Buy my book »</a></div>
            </div>
        </div>
        <h1 class="dough-ingredients">Toppings guide 🍅🧀🌿</h1>
        <div class="base-info first">
            <div class="left">Mozzarella total:</div>
            <div class="right">{{ $dough->mozzarellaTotal() }}g</div>
        </div>
        <div class="base-info">
            <div class="left">Tomato sauce total:</div>
            <div class="right">{{ $dough->sauceTotal() }}g</div>
        </div>
        <div class="base-info">
            <div class="left">Olive oil total:</div>
            <div class="right">{{ $dough->oilTotal() }}g</div>
        </div>
        <div class="base-info">
            <div class="left">Basil leaves total:</div>
            <div class="right">{{ $dough->basilLeavesTotal() }}</div>
        </div>
        <div class="base-info last">
            <div class="left">Basil pots (est.):</div>
            <div class="right">{{ $dough->basilPotsEstimate() }} (≈ 80 leaves/pot)</div>
        </div>

        <div class="actions">
            <a class="action share" href="#">
                <span>
                    Share dough
                </span>
                <img src="{{ asset('images/share.webp') }}" />
            </a>
            <a class="action print" href="#">
                <span>Print recipe</span>
                <span class="icon">🖨️</span>
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
    const shareData = {
        title: 'Pizza dough recipe',
        text: 'Check out this pizza dough recipe',
        url: window.location.href
    }

    const shareButton = document.querySelector('.share');
    shareButton.href = window.location.href;

    // Fallback to manual sharing for unsupported browsers
    const fallback = () => {
        const text = window.location.href;
        if (navigator.clipboard) {
            navigator.clipboard.writeText(text).then(() => {
                alert("Link copied to clipboard! You can now paste it.");
            }).catch(() => {
                window.prompt("Copy this link manually:", text);
            });
        } else {
            window.prompt("Copy this link manually:", text);
        }
    }

    shareButton.addEventListener('click', async (event) => {
        event.preventDefault();
        if (navigator.share) {
            try {
                await navigator.share(shareData);
            } catch (err) {
                console.error("Sharing failed", err);
            }
        } else {
            fallback();
        }
    });

    // Print button handler
    const printButton = document.querySelector('.print');
    if (printButton) {
        printButton.addEventListener('click', (event) => {
            event.preventDefault();
            window.print();
        });
    }
</script>
@endpush
@endsection
