@extends('template2')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="card">
                <div class="card-body">
                    <h1 class="text-center mb-5">Pembelian Barang</h1>
                    <form action="{{ route('purchase.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="idsuplier" class="form-label">Nama Suplier</label>
                            <select name="idsuplier" id="idsuplier" required class="form-control">
                                <option value="">--pilih--</option>
                                @foreach ($suplier as $s)
                                    <option value="{{ $s->id }}">{{ $s->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="barang_id" class="form-label">Barang</label>
                            <select name="barang_id" id="barang_id" class="form-control">
                                <option value="">--pilih--</option>
                                @foreach ($barang as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="quantity" class="form-label">Kuantitas</label>
                            <input type="number" class="form-control" name="quantity" id="quantity" required>
                        </div>
                        <div class="mb-3">
                            <label for="price" class="form-label">Harga</label>
                            <input type="number" class="form-control" name="price" id="price" required readonly>
                        </div>
                        <div class="mb-3">
                            <label for="total" class="form-label">Total</label>
                            <input type="number" class="form-control" name="total" id="total" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="no_bukti" class="form-label">No. Bukti</label>
                            <input type="text" class="form-control" name="no_bukti" id="no_bukti" value="G-{{ strtoupper(Str::random(8)) }}" readonly>
                        </div>
                        <button type="submit" class="btn btn-primary">Beli</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
document.addEventListener('DOMContentLoaded', function () {
    const barangSelect = document.getElementById('barang_id');
    const quantityInput = document.getElementById('quantity');
    const priceInput = document.getElementById('price');
    const totalInput = document.getElementById('total');

    barangSelect.addEventListener('change', function () {
        const barangId = this.value;
        if (barangId) {
            fetch(`/barang/${barangId}/harga`)
                .then(response => response.json())
                .then(data => {
                    if (data.hargabeliakhir !== undefined) {
                        priceInput.value = data.hargabeliakhir;
                    } else {
                        priceInput.value = 0;
                    }
                    updateTotal();
                })
                .catch(error => {
                    console.error('Error fetching price:', error);
                    priceInput.value = 0;
                    updateTotal();
                });
        } else {
            priceInput.value = 0;
            updateTotal();
        }
    });

    quantityInput.addEventListener('input', updateTotal);

    function updateTotal() {
        const quantity = parseInt(quantityInput.value) || 0;
        const price = parseFloat(priceInput.value) || 0;
        totalInput.value = quantity * price;
    }
});
</script>

@endsection
