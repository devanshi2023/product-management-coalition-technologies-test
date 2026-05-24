<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Product Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body>
    <main class="page-shell">
        <section class="page-header">
            <div>
                <p class="page-kicker">Stock entry</p>
                <h1>Product Management</h1>
            </div>
        </section>

        <section class="panel form-panel">
            <form
                id="productForm"
                data-store-url="{{ route('products.store', [], false) }}"
                data-update-url="{{ route('products.update', ['id' => '__ID__'], false) }}">
                <input type="hidden" id="product_id">

                <div class="row g-3 align-items-start">
                    <div class="col-lg-4">
                        <label class="form-label" for="product_name">Product name</label>
                        <input type="text" class="form-control" id="product_name" autocomplete="off">
                        <span class="invalid-feedback d-block error-message" id="product_name_error"></span>
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label" for="quantity">Quantity in stock</label>
                        <input type="number" class="form-control" id="quantity" min="1" step="1">
                        <span class="invalid-feedback d-block error-message" id="quantity_error"></span>
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label" for="price">Price per item</label>
                        <input type="number" class="form-control" id="price" min="1" step="0.01">
                        <span class="invalid-feedback d-block error-message" id="price_error"></span>
                    </div>

                    <div class="col-lg-2 form-actions">
                        <button type="submit" class="btn btn-primary w-100" id="saveBtn">
                            Save
                        </button>
                        <button type="button" class="btn btn-light w-100 d-none" id="cancelEditBtn">
                            Cancel
                        </button>
                    </div>
                </div>
            </form>
        </section>

        <section class="panel">
            <div class="table-responsive">
                <table class="table product-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Product name</th>
                            <th>Quantity in stock</th>
                            <th>Price per item</th>
                            <th>Date time submitted</th>
                            <th>Total value</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody id="productTableBody">
                        @php $grandTotal = 0; @endphp

                        @forelse($products as $product)
                            @php
                                $total = (float) $product['quantity'] * (float) $product['price'];
                                $grandTotal += $total;
                            @endphp

                            <tr data-row-id="{{ $product['id'] }}">
                                <td class="fw-semibold">{{ $product['product_name'] }}</td>
                                <td>{{ $product['quantity'] }}</td>
                                <td>{{ number_format((float) $product['price'], 2) }}</td>
                                <td>{{ $product['datetime'] }}</td>
                                <td>{{ number_format($total, 2) }}</td>
                                <td class="text-end">
                                    <button
                                        class="btn btn-outline-primary btn-sm editBtn"
                                        type="button"
                                        data-id="{{ $product['id'] }}"
                                        data-name="{{ $product['product_name'] }}"
                                        data-quantity="{{ $product['quantity'] }}"
                                        data-price="{{ $product['price'] }}">
                                        Edit
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr id="emptyRow">
                                <td colspan="6" class="empty-state">No products added yet.</td>
                            </tr>
                        @endforelse

                        <tr id="grandTotalRow">
                            <td colspan="4" class="text-end fw-semibold">Grand total</td>
                            <td colspan="2" class="fw-bold" id="grandTotal">{{ number_format($grandTotal, 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/product.js') }}"></script>
</body>
</html>
