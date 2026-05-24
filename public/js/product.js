$(function () {
    const form = $('#productForm');

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    form.on('submit', function (event) {
        event.preventDefault();
        clearErrors();

        const id = $('#product_id').val();
        const url = id
            ? form.data('update-url').replace('__ID__', id)
            : form.data('store-url');

        $.ajax({
            url: url,
            type: id ? 'PUT' : 'POST',
            data: getFormData(),
            success: function (response) {
                upsertProductRow(response.product);
                updateGrandTotal();
                resetForm();

                Swal.fire({
                    icon: 'success',
                    title: 'Saved',
                    text: response.message,
                    confirmButtonColor: '#2563eb'
                });
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    showValidationErrors(xhr.responseJSON.errors || {});
                    return;
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Unable to save',
                    text: xhr.responseJSON?.message || 'Please try again.',
                    confirmButtonColor: '#dc2626'
                });
            }
        });
    });

    $('#cancelEditBtn').on('click', function () {
        resetForm();
    });

    $(document).on('click', '.editBtn', function () {
        clearErrors();

        $('#product_id').val($(this).data('id'));
        $('#product_name').val($(this).data('name'));
        $('#quantity').val($(this).data('quantity'));
        $('#price').val($(this).data('price'));
        $('#saveBtn').text('Update');
        $('#cancelEditBtn').removeClass('d-none');
        $('#product_name').trigger('focus');
    });

    function getFormData() {
        return {
            product_name: $('#product_name').val(),
            quantity: $('#quantity').val(),
            price: $('#price').val()
        };
    }

    function resetForm() {
        form[0].reset();
        $('#product_id').val('');
        $('#saveBtn').text('Save');
        $('#cancelEditBtn').addClass('d-none');
        clearErrors();
    }

    function clearErrors() {
        $('.error-message').text('');
        $('.form-control').removeClass('is-invalid');
    }

    function showValidationErrors(errors) {
        $.each(errors, function (field, messages) {
            $('#' + field).addClass('is-invalid');
            $('#' + field + '_error').text(messages[0]);
        });
    }

    function upsertProductRow(product) {
        $('#emptyRow').remove();

        const row = buildProductRow(product);
        const existingRow = $('[data-row-id="' + product.id + '"]');

        if (existingRow.length) {
            existingRow.replaceWith(row);
            return;
        }

        $('#productTableBody tr').first().before(row);
    }

    function buildProductRow(product) {
        const quantity = Number(product.quantity);
        const price = Number(product.price);
        const total = quantity * price;

        const button = $('<button>', {
            class: 'btn btn-outline-primary btn-sm editBtn',
            type: 'button',
            text: 'Edit'
        }).attr({
            'data-id': product.id,
            'data-name': product.product_name,
            'data-quantity': product.quantity,
            'data-price': product.price
        });

        return $('<tr>', { 'data-row-id': product.id })
            .append($('<td>', { class: 'fw-semibold', text: product.product_name }))
            .append($('<td>', { text: product.quantity }))
            .append($('<td>', { text: formatMoney(price) }))
            .append($('<td>', { text: product.datetime }))
            .append($('<td>', { text: formatMoney(total) }))
            .append($('<td>', { class: 'text-end' }).append(button));
    }

    function updateGrandTotal() {
        let grandTotal = 0;

        $('#productTableBody tr').not('#grandTotalRow, #emptyRow').each(function () {
            grandTotal += parseFloat($(this).find('td:eq(4)').text()) || 0;
        });

        $('#grandTotal').text(formatMoney(grandTotal));
    }

    function formatMoney(value) {
        return Number(value).toFixed(2);
    }
});
