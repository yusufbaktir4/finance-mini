@extends('layouts.app')

@section('content')
<div class="container">
  <h3>Trial Balance</h3>

  <div class="row" style="margin-bottom:15px;">
    <div class="col-sm-3">
      <input id="from" type="date" class="form-control" value="2025-07-01">
    </div>
    <div class="col-sm-3">
      <input id="to" type="date" class="form-control" value="2025-07-31">
    </div>
    <div class="col-sm-3">
      <button id="btnLoad" class="btn btn-primary">Load</button>
      <a id="btnExport" class="btn btn-default" target="_blank">Export Excel</a>
    </div>
  </div>

  <table id="table" class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>Account Code</th>
        <th>Account Name</th>
        <th>Opening Balance</th>
        <th>Debit</th>
        <th>Credit</th>
        <th>Closing Balance</th>
      </tr>
    </thead>
    <tbody></tbody>
    <tfoot>
      <tr>
        <th colspan="2">TOTAL</th>
        <th id="t_opening"></th>
        <th id="t_debit"></th>
        <th id="t_credit"></th>
        <th id="t_closing"></th>
      </tr>
    </tfoot>
  </table>
</div>
@endsection

@section('scripts')
<script>
  function loadTB() {
    var from = $('#from').val(),
        to   = $('#to').val();

    $('#btnExport').attr('href', '/api/trial-balance/export?from=' + from + '&to=' + to);

    $.get('/api/trial-balance', { from: from, to: to }, function(rows) {
      $('#table').DataTable({
        destroy: true,
        data: rows,
        columns: [
          { data: 'code' },
          { data: 'name' },
          { 
            data: 'opening',
            render: function (data) {
              return `<span class="text-right">${formatNumber(data)}</span>`;
            }
          },
          { 
            data: 'debit',
            render: function (data) {
              return `<span class="text-right">${formatNumber(data)}</span>`;
            }
          },
          { 
            data: 'credit',
            render: function (data) {
              return `<span class="text-right">${formatNumber(data)}</span>`;
            }
          },
          { 
            data: 'closing',
            render: function (data) {
              return `<span class="text-right">${formatNumber(data)}</span>`;
            }
          },
        ]
      });

      var t_open = 0, t_deb = 0, t_cre = 0, t_close = 0;
      rows.forEach(function(r) {
        t_open  += r.opening;
        t_deb   += r.debit;
        t_cre   += r.credit;
        t_close += r.closing;
      });

      $('#t_opening').text(formatNumber(t_open.toFixed(2)));
      $('#t_debit').text(formatNumber(t_deb.toFixed(2)));
      $('#t_credit').text(formatNumber(t_cre.toFixed(2)));
      $('#t_closing').text(formatNumber(t_close.toFixed(2)));
    });
  }

  $(function() {
    $('#btnLoad').click(loadTB);
    loadTB();
  });
</script>
@endsection
