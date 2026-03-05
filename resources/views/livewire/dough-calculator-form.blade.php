<form method="GET" action="/dough" class="dough-form">
    <div class="form-group">
        <label for="pizzas">Number of pizzas</label>
        <input
            type="number"
            id="pizzas"
            name="pizzas"
            value="{{ $pizzas }}"
            min="1"
            step="1"
        />
    </div>

    <div class="form-group">
        <label for="weight_per_pizza">Weight per pizza (g)</label>
        <input
            type="number"
            id="weight_per_pizza"
            name="weight_per_pizza"
            value="{{ $weightPerPizza }}"
            min="100"
            step="1"
        />
    </div>

    <div class="form-group">
        <label for="hydration">Hydration (%)</label>
        <input
            type="number"
            id="hydration"
            name="hydration"
            value="{{ $hydration }}"
            min="20"
            max="100"
            step="1"
        />
    </div>

    <div class="form-group">
        <label for="dough_type">Dough type</label>
        <select id="dough_type" name="dough_type">
            <option value="yeast" @selected($doughType === 'yeast')>Yeast</option>
            <option value="sourdough" @selected($doughType === 'sourdough')>Sourdough</option>
        </select>
    </div>

    <input type="hidden" name="yeast" value="{{ $yeast }}" />

    <button type="submit" class="btn-calculate">Calculate</button>
</form>
