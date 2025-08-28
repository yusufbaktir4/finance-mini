@extends('layouts.app')

@section('content')
    <h2>Chart of Accounts</h2>
    <div class="text-right">
      <button id="btnAdd" class="btn btn-primary">Add Account</button>
    </div>
    <table id="coaTable" class="table table-bordered">
        <thead>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Normal Balance</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            {{-- DataTable AJAX --}}
        </tbody>
    </table>

<div id="modal" class="modal fade" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Account</h4>
      </div>
      <div class="modal-body">
        <form id="form">
          <input type="hidden" id="id">
          <div class="form-group">
            <label>Code</label>
            <input class="form-control" id="code" required maxlength="10">
            <div class="text-danger small" id="error_code"></div>
          </div>
          <div class="form-group">
            <label>Name</label>
            <input class="form-control" id="name" required maxlength="100">
            <div class="text-danger small" id="error_name"></div>
          </div>
          <div class="form-group">
            <label>Normal Balance</label>
            <select class="form-control" id="normal_balance">
              <option>DR</option>
              <option>CR</option>
            </select>
            <div class="text-danger small" id="error_normal_balance"></div>
          </div>
          <div class="form-group">
            <label>Status</label>
            <select class="form-control" id="is_active">
              <option value="1">Aktif</option>
              <option value="0">Nonaktif</option>
            </select>
            <div class="text-danger small" id="error_is_active"></div>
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
@endsection

@section('scripts')
<script>
$(function(){
  var table = $('#coaTable').DataTable({
    ajax: { url:'/api/chart-of-accounts', dataSrc:'' },
    columns: [
      {data:'code'},
      {data:'name'},
      {data:'normal_balance'},
      {data:'is_active', render: function(d){ return d ? 'Aktif':'Nonaktif'; }},
      {data:'id', render: function(id){ return '\
        <button class="btn btn-xs btn-warning edit" data-id="'+id+'">Edit</button> \
        <button class="btn btn-xs btn-danger delete" data-id="'+id+'">Delete</button>'; }}
    ]
  });

  $('#btnAdd').click(function(){
    $('#id').val(''); 
    $('#code').val(''); 
    $('#name').val(''); 
    $('#normal_balance').val('DR'); 
    $('#is_active').val('1');
    $('#modal').modal('show');
  });

  $('#coaTable').on('click','.edit', function(){
    var id = $(this).data('id');
    $.get('/api/chart-of-accounts/'+id, function(res){
      $('#id').val(res.id); 
      $('#code').val(res.code); 
      $('#name').val(res.name);
      $('#normal_balance').val(res.normal_balance); 
      $('#is_active').val(res.is_active?1:0);
      $('#modal').modal('show');
    });
  });

  $('#btnSave').click(function(){
    // clear error setiap kali submit
    $('.text-danger').text('');

    var payload = {
      code: $('#code').val(), 
      name: $('#name').val(),
      normal_balance: $('#normal_balance').val(), 
      is_active: $('#is_active').val()
    };
    
    var id = $('#id').val();
    var method = id ? 'PUT' : 'POST';
    var url = id ? '/api/chart-of-accounts/'+id : '/api/chart-of-accounts';

    $.ajax({
      url: url,
      type: method,
      data: payload
    })
    .done(function(){
      $('#modal').modal('hide');
      table.ajax.reload();
    })
    .fail(function(xhr){
      if(xhr.status === 422){ // validasi gagal
        var errors = xhr.responseJSON.errors;
        if(errors.code){ $('#error_code').text(errors.code[0]); }
        if(errors.name){ $('#error_name').text(errors.name[0]); }
        if(errors.normal_balance){ $('#error_normal_balance').text(errors.normal_balance[0]); }
        if(errors.is_active){ $('#error_is_active').text(errors.is_active[0]); }
      }
    });
  });


  $('#coaTable').on('click','.delete', function(){
    if(!confirm('Delete this account?')) return;
    var id = $(this).data('id');
    $.ajax({url:'/api/chart-of-accounts/'+id, type:'DELETE'}).done(function(){ table.ajax.reload(); });
  });
});
</script>
@endsection
