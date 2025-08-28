@extends('layouts.app')

@section('content')
<div class="container">
  <h3>Invoices</h3>
  <div class="text-right">
    <button id="btnAdd" class="btn btn-primary">Add Invoice</button>
  </div>

  <table id="table" class="table table-bordered table-striped mt-2">
    <thead>
      <tr>
        <th>No</th>
        <th>Date</th>
        <th>Customer</th>
        <th>Amount</th>
        <th>Tax</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      {{-- DataTable AJAX --}}
    </tbody>
  </table>
</div>

{{-- === Add/Edit Invoice Modal === --}}
<div id="modal" class="modal fade">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Invoice</h4>
      </div>
      <div class="modal-body">
        <form id="form">
          <input type="hidden" id="id">
          <div class="form-group">
            <label>No</label>
            <input id="invoice_no" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Date</label>
            <input id="invoice_date" type="date" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Customer</label>
            <input id="customer" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Amount</label>
            <input id="amount" type="number" step="0.01" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Tax</label>
            <input id="tax_amount" type="number" step="0.01" class="form-control" value="0">
          </div>
          <div class="form-group">
            <label>Status</label>
            <select id="status" class="form-control">
              <option>open</option>
              <option>partial</option>
              <option>paid</option>
            </select>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-default" data-dismiss="modal">Cancel</button>
        <button id="btnSave" class="btn btn-primary">Save</button>
      </div>
    </div>
  </div>
</div>

{{-- === Detail Invoice Modal === --}}
<div id="detailModal" class="modal fade">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Invoice Detail</h4>
      </div>
      <div class="modal-body">
        <p><b>No:</b> <span id="detail_no"></span></p>
        <p><b>Date:</b> <span id="detail_date"></span></p>
        <p><b>Customer:</b> <span id="detail_customer"></span></p>
        <p><b>Amount:</b> <span id="detail_amount"></span></p>
        <p><b>Tax:</b> <span id="detail_tax"></span></p>
        <p><b>Status:</b> <span id="detail_status"></span></p>

        <h5>Payment History</h5>
        <table class="table table-bordered" id="payment_history">
          <thead>
            <tr>
              <th>Payment Ref</th>
              <th>Method</th>
              <th>Date</th>
              <th>Amount</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

{{-- === Payment Modal === --}}
<div id="paymentModal" class="modal fade">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Add Payment</h4>
      </div>
      <div class="modal-body">
        <form id="paymentForm">
          <input type="hidden" id="payment_invoice_id">
          <div class="form-group">
            <label>Payment Date</label>
            <input type="date" id="payment_date" class="form-control" required>
          </div>

          <div class="form-group mb-3">
            <label for="payment_ref" class="form-label">Payment Reference</label>
            <input type="text" class="form-control" name="payment_ref" id="payment_ref" placeholder="">
          </div>

          <div class="form-group mb-3">
            <label for="method" class="form-label">Payment Method</label>
            <select class="form-select form-control" name="method" id="method" required>
              <option value="">-- Select Method --</option>
              <option value="cash">Cash</option>
              <option value="transfer">Bank Transfer</option>
              <option value="credit_card">Credit Card</option>
              <option value="ewallet">E-Wallet</option>
            </select>
          </div>

          <div class="form-group">
            <label>Amount</label>
            <input type="number" step="0.01" id="payment_amount" class="form-control" required>
            <small class="text-muted">Tidak bisa lebih dari total invoice</small>
          </div>
        </form>
        <div id="payment-message" class="text-danger"></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-default" data-dismiss="modal">Cancel</button>
        <button id="btnPaymentSave" class="btn btn-primary">Save Payment</button>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
$(function () {
  var table = $('#table').DataTable({
    ajax: { url: '/api/invoices', dataSrc: '' },
    columns: [
      { data: 'invoice_no' },
      { data: 'invoice_date' },
      { data: 'customer' },
      { 
        data: 'amount',
        render: function (data) {
          return `<span class="text-right">${formatNumber(data)}</span>`;
        }
      },
      { 
        data: 'tax_amount',
        render: function (data) {
          return `<span class="text-right">${formatNumber(data)}</span>`;
        }
      },
      { data: 'status' },
      {
        data: 'id',
        render: function (id) {
          return `
            <button class="btn btn-xs btn-info detail" data-id="${id}">Detail</button>
            <button class="btn btn-xs btn-success payment" data-id="${id}">Payment</button>
          `;
        },
      },
    ],
  });

  // Add Invoice
  $('#btnAdd').click(function () {
    $('#id').val('');
    $('#form')[0].reset();
    $('#modal').modal('show');
  });

  // Save Invoice
  $('#btnSave').click(function () {
    var payload = {
      invoice_no: $('#invoice_no').val(),
      invoice_date: $('#invoice_date').val(),
      customer: $('#customer').val(),
      amount: $('#amount').val(),
      tax_amount: $('#tax_amount').val(),
      status: $('#status').val(),
    };
    var id = $('#id').val();
    var ajaxOptions = id
      ? { url: '/api/invoices/' + id, type: 'PUT', data: payload }
      : { url: '/api/invoices', type: 'POST', data: payload };

    $.ajax(ajaxOptions).done(function () {
      $('#modal').modal('hide');
      table.ajax.reload();
    });
  });

  // Show Detail
  $('#table').on('click', '.detail', function () {
    var id = $(this).data('id');
    $.get('/api/invoices/' + id, function (res) {
      $('#detail_no').text(res.invoice_no);
      $('#detail_date').text(formatDate(res.invoice_date));
      $('#detail_customer').text(res.customer);
      $('#detail_amount').text(formatNumber(res.amount));
      $('#detail_tax').text(formatNumber(res.tax_amount));
      $('#detail_status').text(res.status);

      $('#payment_history tbody').empty();
      if (res.payments && res.payments.length) {
        res.payments.forEach(function (p) {
          $('#payment_history tbody').append(`
            <tr>
              <td>${p.payment_ref}</td>
              <td>${p.method}</td>
              <td>${formatDate(p.paid_at)}</td>
              <td>${formatNumber(p.amount_paid)}</td>
            </tr>
          `);
        });
      }
      $('#detailModal').modal('show');
    });
  });

  // Payment Modal
  $('#table').on('click', '.payment', function () {
    var id = $(this).data('id');
    $('#payment_invoice_id').val(id);
    $('#paymentForm')[0].reset();
    $('#payment-message').empty();
    $('#paymentModal').modal('show');
  });

  // Save Payment
  $('#btnPaymentSave').click(function () {
    var invoiceId = $('#payment_invoice_id').val();
    var payload = {
      paid_at: $('#payment_date').val(),
      amount_paid: parseFloat($('#payment_amount').val() || 0),
      payment_ref: $('#payment_ref').val(),
      method: $('#method').val(),
    };

    $.get('/api/invoices/' + invoiceId, function (res) {
      var totalPaid = res.payments.reduce((a, p) => a + parseFloat(p.amount), 0);
      var remaining = parseFloat(res.amount) + parseFloat(res.tax_amount) - totalPaid;

      if (payload.amount > remaining) {
        $('#payment-message').text('Payment exceeds remaining balance!');
        return;
      }

      $.post(`/api/invoices/${invoiceId}/payments`, payload).done(function () {
        $('#paymentModal').modal('hide');
        table.ajax.reload();
      });
    });
  });
});
</script>
@endsection
