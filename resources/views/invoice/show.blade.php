<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->order_number }}</title>

    <link rel="stylesheet" href="{{ asset('css/main.css') }}">

    <style>
        body {
            background: #f5f5f5;
        }

        .invoice-wrapper {
            min-height: 70vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .invoice-card {
            background: #fff;
            padding: 30px 40px;
            border-radius: 16px;
            width: 100%;
            max-width: 480px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,.08);
        }

        .invoice-card h2 {
            margin-bottom: 10px;
        }

        .invoice-info {
            margin: 10px 0;
            font-size: 15px;
        }

        .status {
            font-weight: bold;
            color: {{ $invoice->status === 'paid' ? '#2ecc71' : '#f39c12' }};
        }

        .total {
            font-size: 22px;
            font-weight: bold;
            margin: 20px 0;
        }

        .btn-detail {
            background: #000;
            color: #fff;
            padding: 12px 18px;
            border-radius: 10px;
            cursor: pointer;
            border: none;
        }

        /* ================= MODAL ================= */

        .modal {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .modal-content {
            background: #fff;
            padding: 25px;
            width: 90%;
            max-width: 500px;
            border-radius: 14px;
            animation: fadeIn .3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .modal-content h3 {
            margin-bottom: 15px;
        }

        .detail-row {
            margin-bottom: 10px;
            font-size: 14px;
        }

        .detail-row strong {
            display: inline-block;
            width: 140px;
        }

        .btn-close {
            margin-top: 20px;
            background: #999;
            color: #fff;
            padding: 10px 14px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            float: right;
        }
    </style>
</head>
<body>

@include('partials.navbar')

<div class="invoice-wrapper">
    <div class="invoice-card">
        <h2>Invoice</h2>

        <div class="invoice-info">
            No Invoice:<br>
            <strong>{{ $invoice->order_number }}</strong>
        </div>

        <div class="invoice-info">
            Status:
            <span class="status">{{ strtoupper($invoice->status) }}</span>
        </div>

        <div class="total">
            Rp {{ number_format($invoice->total_amount,0,',','.') }}
        </div>

        <button class="btn-detail" onclick="openDetail()">
            Detail Pesanan
        </button>
    </div>
</div>

@include('partials.footer')

<!-- ================= MODAL DETAIL ================= -->
<div class="modal" id="detailModal">
    <div class="modal-content">
        <h3>Detail Pesanan</h3>

        <div class="detail-row">
            <strong>No Invoice</strong> {{ $invoice->order_number }}
        </div>

        <hr>

        @foreach($invoice->details as $item)
            <div class="detail-row">
                <strong>Nama Barang</strong>
                {{ $item->product->nama_produk }}
            </div>

            <div class="detail-row">
                <strong>Jumlah</strong>
                {{ $item->quantity }}
            </div>

            <div class="detail-row">
                <strong>Harga</strong>
                Rp {{ number_format($item->price,0,',','.') }}
            </div>

            <hr>
        @endforeach

        <div class="detail-row">
            <strong>Total Harga</strong>
            Rp {{ number_format($invoice->total_amount,0,',','.') }}
        </div>

        <button class="btn-close" onclick="closeDetail()">Kembali</button>
    </div>
</div>


<script>
    function openDetail() {
        document.getElementById('detailModal').style.display = 'flex';
    }

    function closeDetail() {
        document.getElementById('detailModal').style.display = 'none';
    }
</script>

</body>
</html>
