<h2>Choose Plan</h2>

<div>
    <h3>Basic Plan</h3>
    <p>₱299/month</p>

    <form method="POST" action="/subscribe">
        @csrf
        <input type="hidden" name="price_id" value="price_basic_id">
        <input type="text" name="payment_method" placeholder="pm_card_visa">
        <button type="submit">Subscribe</button>
    </form>
</div>

<div>
    <h3>Pro Plan</h3>
    <p>₱999/month</p>

    <form method="POST" action="/subscribe">
        @csrf
        <input type="hidden" name="price_id" value="price_pro_id">
        <input type="text" name="payment_method" placeholder="pm_card_visa">
        <button type="submit">Subscribe</button>
    </form>
</div>