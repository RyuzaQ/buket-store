<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
</head>
<body>

<h1>Checkout</h1>

<form action="/checkout" method="POST">

    @csrf

    @php $total = 0 @endphp

    @foreach(session('cart') as $id => $details)

        @php
            $total += $details['price'] * $details['quantity'];
        @endphp

    @endforeach

    <input type="hidden"
           name="total_price"
           value="{{ $total }}">

    <label>Nama Customer</label>

    <br><br>

    <input type="text"
           name="customer_name">

    <br><br>

    <label>Phone</label>

    <br><br>

    <input type="text"
           name="phone">

    <br><br>

    <label>Address</label>

    <br><br>

    <textarea name="address"></textarea>

    <br><br>

    <button type="submit">
        Pesan Sekarang
    </button>

</form>

</body>
</html>