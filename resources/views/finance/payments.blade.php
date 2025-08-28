{{-- resources/views/payments/index.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container">
  <h3>Payments</h3>
  <table id="table" class="table table-bordered table-striped" style="margin-top:10px">
    <thead>
      <tr>
        <th>Ref</th>
        <th>Date</th>
        <th>Amount</th>
        <th>Method</th>
        <th>Invoice</th>
        <th>Action</th>
      </tr>
    </thead>
  </table>
</div>

{{-- Modal Detail --}}
<div id="modalDetail" class="modal fade">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Payment Detail</h4>
      </div>
      <div class="modal-body">
        <p><strong>Payment Ref:</strong> <span id="d_payment_ref"></span></p>
        <p><strong>Paid At:</strong> <span id="d_paid_at"></span></p>
        <p><strong>Amount Paid:</strong> <span id="d_amount_paid"></span></p>
        <p><strong>Method:</strong> <span id="d_method"></span></p>
        <hr>
        <h5>Invoice Info</h5>
        <p><strong>Invoice No:</strong> <span id="d_invoice_no"></span></p>
        <p><strong>Invoice Date:</strong> <span id="d_invoice_date"></span></p>
        <p><strong>Customer:</strong> <span id="d_customer"></span></p>
        <p><strong>Amount:</strong> <span id="d_invoice_amount"></span></p>
        <p><strong>Tax Amount:</strong> <span id="d_invoice_tax_amount"></span></p>
        <p><strong>Status:</strong> <span id="d_invoice_status"></span></p>
      </div>
      <div class="modal-footer">
        <button class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
$(function(){
  var table = $('#table').DataTable({
    ajax: { url:'/api/payments', dataSrc:'' },
    columns: [
      {data:'payment_ref'},
      { 
        data: 'paid_at',
        render: function (data) {
          return `<span class="text-right">${formatDate(data)}</span>`;
        }
      },
      { 
        data: 'amount_paid',
        render: function (data) {
          return `<span class="text-right">${formatNumber(data)}</span>`;
        }
      },
      {data:'method'},
      {data:'invoice_no'},
      {
        data:'id',
        render: function(id){
          return `
            <button class="btn btn-xs btn-info detail" data-id="${id}">Detail</button>
            <button class="btn btn-xs btn-danger delete" data-id="${id}">Delete</button>
          `;
        }
      }
    ]
  });

  // detail
  $('#table').on('click','.detail', function(){
    var id=$(this).data('id');
    $.get('/api/payments/'+id, function(res){
      $('#d_payment_ref').text(res.payment_ref);
      $('#d_paid_at').text(formatDate(res.paid_at));
      $('#d_amount_paid').text(formatNumber(res.amount_paid));
      $('#d_method').text(res.method);

      if(res.invoice){
        $('#d_invoice_no').text(res.invoice.invoice_no);
        $('#d_invoice_date').text(formatDate(res.invoice.invoice_date));
        $('#d_customer').text(res.invoice.customer);
        $('#d_invoice_amount').text(formatNumber(res.invoice.amount));
        $('#d_invoice_tax_amount').text(formatNumber(res.invoice.tax_amount));
        $('#d_invoice_status').text(res.invoice.status);
      }
      $('#modalDetail').modal('show');
    });
  });

  // delete
  $('#table').on('click','.delete', function(){
    if(!confirm('Delete this payment?')) return;
    var id=$(this).data('id');
    $.ajax({url:'/api/payments/'+id, type:'DELETE'})
      .done(function(){ table.ajax.reload(); });
  });
});
</script>
@endsection
