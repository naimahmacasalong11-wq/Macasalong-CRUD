@extends('layouts.app')

@section('content')

<style>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(25px); }
    to { opacity: 1; transform: translateY(0); }
}
.animated-card { animation: fadeIn 0.6s ease-in-out; }

#orderTable tbody tr {
    transition: 0.2s ease;
}
#orderTable tbody tr:hover {
    background: #f3e8ff;
    transform: scale(1.01);
}

.btn-animated { transition: 0.3s ease; }
.btn-animated:hover { transform: scale(1.05); }

.form-control:focus,
.form-select:focus {
    border-color: #6f42c1 !important;
    box-shadow: 0 0 5px #6f42c1;
}
</style>

<div class="card shadow-lg border-0 rounded animated-card">

    <div class="card-header text-white"
         style="background: linear-gradient(45deg, #6f42c1, #8e44ad);">
        <h4 class="mb-0">🧾 Create Order</h4>
    </div>

    <div class="card-body">

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('orders.store') }}" onsubmit="return validateOrder()">
            @csrf

            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center" id="orderTable">

                    <!-- UPDATED HEADER -->
                    <thead style="background:#5a2a82; color:white;">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                            <th>Remaining</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody></tbody>

                </table>
            </div>

            <div class="text-end mt-3 p-3 rounded"
                 style="background:#f3e8ff; border-left:5px solid #6f42c1;">
                <h4>
                    Grand Total:
                    ₱<span id="grandTotal">0.00</span>
                </h4>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <button type="button"
                        class="btn text-white btn-animated"
                        style="background:#6f42c1;"
                        onclick="addRow()">➕ Add Item</button>

                <button type="submit"
                        class="btn text-white btn-animated"
                        style="background:#8e44ad;">💾 Submit</button>
            </div>

        </form>
    </div>
</div>

<script>

let rowIndex = 0;

function addRow() {

    let table = document.querySelector("#orderTable tbody");

    let row = `
        <tr>

            <!-- PRODUCT -->
            <td>
                <select name="items[${rowIndex}][product_id]"
                        class="form-select"
                        onchange="updateRow(this)">
                    <option value="">Select Product</option>

                    @foreach($products as $p)
                        <option value="{{ $p->id }}"
                                data-stock="{{ $p->stock }}"
                                data-price="{{ $p->price }}">
                            {{ $p->name }} | ₱{{ number_format($p->price,2) }} | Stock: {{ $p->stock }}
                        </option>
                    @endforeach
                </select>
            </td>

            <!-- PRICE FIRST -->
            <td class="price fw-bold text-success">0.00</td>

            <!-- STOCK -->
            <td class="stock fw-bold text-primary">0</td>

            <!-- QTY -->
            <td>
                <input type="number"
                       name="items[${rowIndex}][quantity]"
                       class="form-control qty text-center"
                       value="1"
                       min="1"
                       oninput="updateRow(this)">
            </td>

            <!-- SUBTOTAL -->
            <td class="subtotal fw-bold text-primary">0.00</td>

            <!-- REMAINING -->
            <td class="remaining fw-bold">0</td>

            <!-- ACTION -->
            <td>
                <button type="button"
                        class="btn btn-sm text-white"
                        style="background:#dc3545;"
                        onclick="removeRow(this)">Remove item</button>
            </td>

        </tr>
    `;

    table.insertAdjacentHTML('beforeend', row);
    rowIndex++;
}

function updateRow(el) {

    let row = el.closest('tr');
    let select = row.querySelector('select');
    let qty = parseInt(row.querySelector('.qty').value) || 0;

    if (select.value === "") return;

    let selected = select.options[select.selectedIndex];

    let stock = parseInt(selected.dataset.stock);
    let price = parseFloat(selected.dataset.price);

    let subtotal = price * qty;
    let remaining = stock - qty;

    row.querySelector('.price').innerText = price.toFixed(2);
    row.querySelector('.stock').innerText = stock;
    row.querySelector('.subtotal').innerText = subtotal.toFixed(2);

    let rem = row.querySelector('.remaining');

    if (remaining >= 0) {
        rem.innerText = remaining;
        rem.style.color = "green";
    } else {
        rem.innerText = "Not enough";
        rem.style.color = "red";
    }

    // CLEAN DROPDOWN AFTER SELECT
    let nameOnly = selected.text.split('|')[0].trim();
    selected.text = nameOnly;

    calculateTotal();
}

function calculateTotal() {
    let total = 0;
    document.querySelectorAll('.subtotal').forEach(e => {
        total += parseFloat(e.innerText) || 0;
    });
    document.getElementById('grandTotal').innerText = total.toFixed(2);
}

function removeRow(btn) {
    btn.closest('tr').remove();
    calculateTotal();
}

function validateOrder() {

    let valid = true;

    document.querySelectorAll("#orderTable tbody tr").forEach(row => {

        let select = row.querySelector("select");
        let qty = parseInt(row.querySelector(".qty").value) || 0;
        let stock = parseInt(row.querySelector(".stock").innerText) || 0;

        if (select.value === "") {
            alert("Select product first");
            valid = false;
        }

        if (qty > stock) {
            alert("Quantity exceeds stock");
            valid = false;
        }

    });

    return valid;
}

addRow();

</script>

@endsection