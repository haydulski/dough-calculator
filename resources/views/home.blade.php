@extends('layouts.app')

@section('content')
    <div class="container">
        <header class="header">
            <h1 class="logo">
                <a href="/">
                    <img src="{{ asset('images/logo.webp') }}" style="height: 242px; width: 242px; margin-top: 15px;"
                        alt="Pizza Dough Calculator. Easily calculate your next pizza recipe." />
                </a>
            </h1>
        </header>
        <main class="main">
            @livewire('dough-calculator-form', ['dough' => $dough])

            <div class="more-info">
                <h1>Background</h1>
                <p>
                    Typically the pizza dough weighs between 200 and 280 grams. For a
                    home oven 250 grams is a recommended size. Change this value
                    depending on the size of your oven.
                </p>
                <p>
                    A real Neapolitan pizza consists of only flour water and salt.
                    Traditionally sourdough has been used. Sourdough requires more
                    advanced dough handling. Thus for beginners the yeast based dough
                    is recommended. When making a sourdough pizza a stiff sourdough
                    starter is recommended as it will boost the yeast rather than
                    the bacteria. This allows for a longer leavening time.
                </p>
                <p>
                    The key is to have all the ingredients in the exact quantity. To
                    calculate how much of each ingredient is used <a
                        href="https://www.the-sourdough-framework.com/Makingasourdoughstarter.html#bakers-math">"Baker's
                        Math"</a> is
                    applied. This means the ingredients are calculated based on the
                    amount of flour that you are using. So lets say the ingredient
                    would say 60%, that would mean per every 100 grams of flour you
                    need to add 60 grams of water. This way you can easily scale up
                    the amount of pizzas that you want to bake.
                </p>
                <h1>The process</h1>
                <p>
                    This flowchart shows you the full process of making a dough from
                    start to finish.
                </p>
                <img src="{{ asset('images/pizza-process.webp') }}" style="max-width: 100%;"
                    alt="Neapolitan pizza flow chart" />
                <h1>Instructions</h1>
                <p>
                    You can read the full written recipe including <a href="https://breadco.de/pizza-text">detailed
                        instructions here.</a>
                </p>
                <p>
                    There are also 2 videos showing the full process. One video focuses
                    on making a <a href="https://www.youtube.com/watch?v=l0nAMbbYziI">great yeast based pizza dough.</a>
                    The second video focuses on <a href="https://www.youtube.com/watch?v=-60DxtcJ9Fo">making sourdough
                        pizza.</a>
                </p>
                <p>
                    Lastly if you have a question you can <a href="https://breadco.de/discord">join our discord server</a>.
                    It's
                    a great place to meet likeminded bakers.
                </p>
            </div>
        </main>
    </div>
@endsection