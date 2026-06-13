<!DOCTYPE html>
<html>
<head>
    <title>Orders</title>
</head>
<body>

<h1>Data Orders</h1>

<hr>

@foreach($orders as $order)

    <h3>{{ $order->customer_name }}</h3>

    <p>{{ $order->phone }}</p>

    <p>{{ $order->address }}</p>

    <p>Rp {{ $order->total_price }}</p>

    <p>Status: {{ $order->status }}</p>

    <hr>

@endforeach

</body>
</html>