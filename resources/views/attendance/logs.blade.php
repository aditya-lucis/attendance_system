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
    <h1 class="h3 mb-2 text-gray-800">Log Absensi</h1>

    <div class="row mb-3">
        <div class="col-md-3">
            <input type="date" id="filter_date" class="form-control" value="{{ now()->format('Y-m-d') }}">
        </div>
        <div class="col-md-3">
            <select id="filter_departement" class="form-control">
                <option value="">-- Semua Departemen --</option>
                @foreach($departements as $dept)
                    <option value="{{ $dept->id }}">{{ $dept->departement_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button id="btnFilter" class="btn btn-primary">Filter</button>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table id="attendanceTable" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No. </th>
                            <th>Nama</th>
                            <th>Departemen</th>
                            <th>Clock In</th>
                            <th>Status In</th>
                            <th>Clock Out</th>
                            <th>Status Out</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script-bottom')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.19.1/moment.min.js"></script>

<script src="{{ asset('assets/master/vendor/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{ asset('assets/master/vendor/datatables/dataTables.bootstrap4.min.js')}}"></script>

<script>
    $(document).ready(function(){
        let table = $('#attendanceTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ordering: true,
            ajax: {
                url: '{!! url()->current() !!}',
                data: function(d){
                    d.date = $('#filter_date').val();
                    d.departement_id = $('#filter_departement').val();
                }
            },
             columns: [
                { "data": 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'employee', name: 'employee' },
                { data: 'departement', name: 'departement' },
                { data: 'clock_in', name: 'clock_in' },
                { data: 'ontime_in', name: 'ontime_in', orderable: false, searchable: false },
                { data: 'clock_out', name: 'clock_out' },
                { data: 'ontime_out', name: 'ontime_out', orderable: false, searchable: false },
            ]
        })

        $('#btnFilter').click(function(){
            table.ajax.reload();
        })
    })
</script>
@endsection