<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 900px;
            margin: 30px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .info {
            text-align: center;
            padding: 15px;
            background-color: #d1ecf1;
            color: #0c5460;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        table th {
            background-color: #333;
            color: white;
        }

        input[type="number"] {
            width: 60px;
            padding: 5px;
            text-align: center;
        }

        button {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .update-btn {
            background-color: #28a745;
            color: white;
            margin-left: 5px;
        }

        .delete-btn {
            background-color: #dc3545;
            color: white;
        }

        .summary {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
        }

        .summary h3 {
            margin-bottom: 10px;
        }

        .total {
            display: flex;
            justify-content: space-between;
            font-size: 18px;
            margin-bottom: 15px;
        }

        .checkout-btn {
            width: 100%;
            background-color: #007bff;
            color: white;
            font-size: 16px;
        }

        .back-shopping {
            text-align: center;
            margin-top: 15px;
        }

        .back-shopping a {
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Keranjang Belanja</h2>

    @if($carts->isEmpty())
        <div class="info">
            Keranjang Anda kosong. <a href="{{ route('products.index') }}">Kembali belanja</a>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($carts as $item)
                <tr>
                    <td>{{ $item->product->nama }}</td>
                    <td>Rp {{ number_format($item->product->harga, 0, ',', '.') }}</td>
                    <td>
                        <form action="{{ route('cart.update', $item) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PUT')
                            <input type="number" name="jumlah" value="{{ $item->jumlah }}" min="1">
                            <button type="submit" class="update-btn">Update</button>
                        </form>
                    </td>
                    <td>Rp {{ number_format($item->product->harga * $item->jumlah, 0, ',', '.') }}</td>
                    <td>
                        <form action="{{ route('cart.destroy', $item) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary">
            <h3>Ringkasan Pesanan</h3>
            <div class="total">
                <span>Total Harga:</span>
                <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
            </div>
            <button class="checkout-btn">Lanjut Checkout</button>
        </div>
    @endif

    <div class="back-shopping">
        <a href="{{ route('products.index') }}">Lanjut Belanja</a>
    </div>
</div>

</body>
</html>
