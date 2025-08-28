@extends('layouts.app')

@section('content')
<h2>Journals</h2>
<div class="text-right">
  <button id="btnAdd" class="btn btn-primary">Add Journal</button>
</div>
<table id="table" class="table table-bordered">
  <thead>
    <tr>
      <th>Date</th>
      <th>Ref No</th>
      <th>Memo</th>
      <th>Debit</th>
      <th>Credit</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
    {{-- DataTable AJAX --}}
  </tbody>
</table>

{{-- === Edit/Add Modal === --}}
<div id="modal" class="modal fade">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Journal</h4>
      </div>
      <div class="modal-body">
        <form id="form">
          <input type="hidden" id="id">
          <div class="row">
            <div class="col-sm-3">
              <div class="form-group">
                <label>Date</label>
                <input id="posting_date" type="date" class="form-control" required>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="form-group">
                <label>Ref No</label>
                <input id="ref_no" class="form-control" required>
              </div>
            </div>
            <div class="col-sm-5">
              <div class="form-group">
                <label>Memo</label>
                <input id="memo" class="form-control">
              </div>
            </div>
          </div>
          <table class="table table-bordered" id="lines">
            <thead>
              <tr>
                <th>Account ID</th>
                <th>Debit</th>
                <th>Credit</th>
                <th></th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
          <button type="button" id="addLine" class="btn btn-default">Add Line</button>
        </form>
      </div>
      <div id="form-message" class="text-danger text-center me-auto"></div>
      <div class="modal-footer">
        <button class="btn btn-default" data-dismiss="modal">Cancel</button>
        <button id="btnSave" class="btn btn-primary">Save</button>
      </div>
    </div>
  </div>
</div>

{{-- === View Detail Modal === --}}
<div id="detailModal" class="modal fade">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Journal Detail</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-sm-3">
            <div class="form-group">
              <label>Date</label>
              <input id="detail_posting_date" type="date" class="form-control" readonly>
            </div>
          </div>
          <div class="col-sm-4">
            <div class="form-group">
              <label>Ref No</label>
              <input id="detail_ref_no" class="form-control" readonly>
            </div>
          </div>
          <div class="col-sm-5">
            <div class="form-group">
              <label>Memo</label>
              <input id="detail_memo" class="form-control" readonly>
            </div>
          </div>
        </div>
        <table class="table table-bordered" id="detail_lines">
          <thead>
            <tr>
              <th>Account ID</th>
              <th>Debit</th>
              <th>Credit</th>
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
@endsection

@section('scripts')
<script>
function addRow(line) {
  const row = $(`
    <tr>
      <td>
        <select class="form-control acct" style="width:100%"></select>
      </td>
      <td><input class="form-control debit" type="number" step="0.01" value="${(line && line.debit) || 0}"></td>
      <td><input class="form-control credit" type="number" step="0.01" value="${(line && line.credit) || 0}"></td>
      <td><button type="button" class="btn btn-xs btn-danger del">x</button></td>
    </tr>
  `);

  $('#lines tbody').append(row);

  // aktifkan select2 dengan ajax
  row.find('.acct').select2({
    ajax: {
      url: '/api/chart-of-accounts',
      dataType: 'json',
      delay: 250,
      processResults: function (data) {
        return {
          results: data.map(function (acct) {
            return { id: acct.id, text: acct.code + ' - ' + acct.name };
          })
        };
      },
      cache: true
    },
    placeholder: 'Select Account',
    allowClear: true
  });

  // kalau ada value dari line (edit mode), set selected
  if (line && line.account_id) {
    $.ajax({
      url: '/api/chart-of-accounts/' + line.account_id,
      dataType: 'json'
    }).then(function (acct) {
      const option = new Option(acct.code + ' - ' + acct.name, acct.id, true, true);
      row.find('.acct').append(option).trigger('change');
    });
  }
}


$(function () {
  var table = $('#table').DataTable({
    ajax: { url: '/api/journals', dataSrc: '' },
    columns: [
      { data: 'posting_date' },
      { data: 'ref_no' },
      { data: 'memo' },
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
        data: 'id',
        render: function (id) {
          return `
            <button class="btn btn-xs btn-info view" data-id="${id}">Detail</button>
            <button class="btn btn-xs btn-warning edit" data-id="${id}">Edit</button>
            <button class="btn btn-xs btn-danger delete" data-id="${id}">Delete</button>
          `;
        },
      },
    ],
  });

  $('#btnAdd').click(function () {
    $('#form-message').empty();
    $('#id').val('');
    $('#posting_date').val('');
    $('#ref_no').val('');
    $('#memo').val('');
    $('#lines tbody').empty();
    addRow();
    $('#modal').modal('show');
  });

  $('#addLine').click(function () { addRow(); });

  $('#table').on('click', '.edit', function () {
    $('#form-message').empty();
    var id = $(this).data('id');
    $.get('/api/journals/' + id, function (res) {
      $('#id').val(res.id);
      $('#posting_date').val(formatDate(res.posting_date));
      $('#ref_no').val(res.ref_no);
      $('#memo').val(res.memo || '');
      $('#lines tbody').empty();
      res.lines.forEach(function (l) { addRow(l); });
      $('#modal').modal('show');
    });
  });

  $('#btnSave').click(function () {
    var payload = {
      posting_date: $('#posting_date').val(),
      ref_no: $('#ref_no').val(),
      memo: $('#memo').val(),
      status: 'posted',
      lines: []
    };

    let totalDebit = 0;
    let totalCredit = 0;

    $('#lines tbody tr').each(function () {
      let debit = parseFloat($(this).find('.debit').val() || 0);
      let credit = parseFloat($(this).find('.credit').val() || 0);

      payload.lines.push({
        account_id: parseInt($(this).find('.acct').val() || 0),
        debit: debit,
        credit: credit,
      });

      totalDebit += debit;
      totalCredit += credit;
    });

    if (totalDebit !== totalCredit) {
      $('#form-message')
        .removeClass('text-success')
        .addClass('text-danger')
        .text('Total Debit dan Kredit harus seimbang!');
      return;
    }

    $('#form-message').empty();

    var id = $('#id').val();
    var ajaxOptions = {
      url: id ? '/api/journals/' + id : '/api/journals',
      type: id ? 'PUT' : 'POST',
      data: payload,
    };
    $.ajax(ajaxOptions).done(function () {
      $('#modal').modal('hide');
      table.ajax.reload();
    });
  });


  $('#table').on('click', '.delete', function () {
    if (!confirm('Delete this journal?')) return;
    var id = $(this).data('id');
    $.ajax({ url: '/api/journals/' + id, type: 'DELETE' }).done(function () {
      table.ajax.reload();
    });
  });

  $('#table').on('click', '.view', function () {
    var id = $(this).data('id');
    $.get('/api/journals/' + id, function (res) {
      $('#detail_posting_date').val(formatDate(res.posting_date));
      $('#detail_ref_no').val(res.ref_no);
      $('#detail_memo').val(res.memo || '');
      $('#detail_lines tbody').empty();

      let debit = 0;
      let credit = 0;

      res.lines.forEach(function (l) {
        $('#detail_lines tbody').append(`
          <tr>
            <td>${l.account?.name ?? ''}</td>
            <td class="text-right">${formatNumber(l.debit)}</td>
            <td class="text-right">${formatNumber(l.credit)}</td>
          </tr>
        `);
        debit += parseFloat(l.debit);
        credit += parseFloat(l.credit);
      });

      // Tambahkan total
      $('#detail_lines tbody').append(`
        <tr>
          <td class="fw-bold text-right">Total</td>
          <td class="fw-bold text-right">${formatNumber(debit)}</td>
          <td class="fw-bold text-right">${formatNumber(credit)}</td>
        </tr>
      `);

      $('#detailModal').modal('show');
    });
  });


  $('#lines').on('click', '.del', function () { $(this).closest('tr').remove(); });
});
</script>
@endsection
