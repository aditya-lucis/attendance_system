@extends('layout.master')

@section('css')
<!-- Bootstrap CSS & JS (sesuai versi yang Anda pakai) -->
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<!-- Bootstrap Timepicker CSS & JS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-timepicker/0.5.2/css/bootstrap-timepicker.min.css">
<link href="{{ asset('assets/master/vendor/datatables/dataTables.bootstrap4.min.css')}}" rel="stylesheet">
@endsection
@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">List of Department</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <button type="button" class="btn btn-primary" id="btn-add"><i class="typcn typcn-plus"></i> New Department </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No. </th>
                            <th>Name</th>
                            <th>Clock In</th>
                            <th>Clock Out</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">New Department</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="addForm">
            @csrf
            <div class="form-group">
                <label for="name">Nama Department</label>
                <input type="text" class="form-control" id="departement_name" name="departement_name" required>
            </div>
            <div class="form-group">
                <label for="clockin">Maximal Clock In</label>
                <input type="text" class="form-control" id="clockin" name="clockin" required>
            </div>
            <div class="form-group">
                <label for="clockout">Maximal Clock Out</label>
                <input type="text" class="form-control" id="clockout" name="clockout" required>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" id="btn-save" style="display: none;">Save changes</button>
        <button type="button" class="btn btn-primary" id="btn-update" style="display: none;">Save changes</button>
      </div>
    </div>
  </div>
</div>
@endsection
@section('script-bottom')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.19.1/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-timepicker/0.5.2/js/bootstrap-timepicker.min.js"></script>
<script src="{{ asset('assets/master/vendor/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{ asset('assets/master/vendor/datatables/dataTables.bootstrap4.min.js')}}"></script>

<script>
    $(document).ready(function () {

        var datatable = $('#dataTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ordering: true,
            ajax: {
                url: '{!! url()->current() !!}',
                    data: function (d) {
                        d.role = $('#filterrole').val() || 'adm'; // Default role 'adm'
                    }
            },
            columns:[
                { "data": 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'departement_name', name: 'departement_name' },
                { data: 'max_clock_in_time', name: 'max_clock_in_time' },
                { data: 'max_clock_out_time', name: 'max_clock_out_time' },
                { data: 'action', name: 'action', orderable: false, searchable: false, width: '15%' }
            ]
        })
    })
</script>

<script>
    // Inisialisasi timepicker 12 jam
    $('#clockin, #clockout').timepicker({
        showMeridian: false,    // AM/PM
        minuteStep: 1,
        defaultTime: false     // kita set manual nanti
    });

    $('body').on('click', '#btn-add', function() {
        console.log("Tombol Tambah diklik");

        let now = new Date();
        let hours = now.getHours();
        let minutes = now.getMinutes();
        let ampm = hours >= 12 ? 'PM' : 'AM';

        hours = hours % 12;
        hours = hours ? hours : 12; // Jam 0 jadi 12
        minutes = String(minutes).padStart(2, '0');

        let currentTime = `${hours}:${minutes} ${ampm}`;

        $('#clockin').timepicker('setTime', currentTime);
        $('#clockout').timepicker('setTime', currentTime);

        $('#btn-save').show();   // Tampilkan tombol Simpan
        $('#btn-update').hide(); // Sembunyikan tombol Update

        $('#addModal').modal('show');
    });

    $('#btn-save').on('click', function(e) {
        e.preventDefault();

        clockin = $('#clockin').val()
        clockout = $('#clockout').val()

        $.ajax({
            url: "{{ route('department.store') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                departement_name: $('#departement_name').val(),
                max_clock_in_time: $('#clockin').val(),
                max_clock_out_time: $('#clockout').val(),
            },
                success: function(response){
                    if (response.success) {
                        Swal.fire("Berhasil!", response.message, "success");
                        $('#addModal').modal('hide');
                        $('#dataTable').DataTable().ajax.reload();
                    } else {
                        Swal.fire("Gagal!", response.message || "Terjadi kesalahan!", "error");
                    }
                },
                error: function(xhr) {
                    Swal.fire("Error!", "Terjadi kesalahan pada server!", "error");
                }
        })
    })

    $('body').on('click', '#delete', function(e){
        e.preventDefault();
        
        let id = $(this).data('id');

        if (confirm("Yakin ingin menghapus data ini?")) {
            $.ajax({
                url: "{{ route('department.destroy', ':id') }}".replace(':id', id),
                type: "DELETE",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response){
                    if (response.success) {
                        Swal.fire("Berhasil!", response.message, "success");
                        $('#addModal').modal('hide');
                        $('#dataTable').DataTable().ajax.reload();
                    } else {
                        Swal.fire("Gagal!", response.message || "Terjadi kesalahan!", "error");
                    }
                },
                error: function(xhr) {
                    Swal.fire("Error!", "Terjadi kesalahan pada server!", "error");
                }
            })
        }
    })

    $('body').on('click', '#edit', function(e){
        e.preventDefault();
        
        let id = $(this).data('id');

        $.ajax({
            url: "{{ route('department.edit', ':id') }}".replace(':id', id),
            type: "GET",
            success: function(response){
                $('#departement_name').val(response.departement_name);
                $('#clockin').timepicker('setTime', response.max_clock_in_time);
                $('#clockout').timepicker('setTime', response.max_clock_out_time);

                $('#btn-save').hide();   // Sembunyikan tombol Simpan
                $('#btn-update').show(); // Tampilkan tombol Update

                // Tambahkan input hidden untuk id_department jika belum ada
                if ($('#id_department').length === 0) {
                    $('#addForm').prepend('<input type="hidden" id="id_department" name="id_department" value="' + response.id + '">');
                } else {
                    $('#id_department').val(response.id);
                }

                $('#addModal').modal('show');
            }
        })
    })

    $('#btn-update').on('click', function(e){
        e.preventDefault();

        var id = $('#id_department').val();

        $.ajax({
            url: "{{ route('department.update', ':id') }}".replace(':id', id),
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                _method: "PUT",
                departement_name: $('#departement_name').val(),
                max_clock_in_time: $('#clockin').val(),
                max_clock_out_time: $('#clockout').val(),
            },
                success: function(response){
                    if (response.success) {
                        Swal.fire("Berhasil!", response.message, "success");
                        $('#addModal').modal('hide');
                        $('#dataTable').DataTable().ajax.reload();
                    } else {
                        Swal.fire("Gagal!", response.message || "Terjadi kesalahan!", "error");
                    }
                },
                error: function(xhr) {
                    Swal.fire("Error!", "Terjadi kesalahan pada server!", "error");
                    console.log(xhr.responseText); // Debugging
                }
        })
    })

</script>
@endsection