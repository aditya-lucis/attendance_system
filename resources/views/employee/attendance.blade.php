@extends('layout.master')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Hello {{$employee->name}}</h1>
    <p>Hari ini Department <b>{{$employee->departement->departement_name}}</b> terdapat jadwal di <b>{{$employee->departement->max_clock_in_time}}</b> s/d <b>{{$employee->departement->max_clock_out_time}}</b></p>

    <div class="card shadow mb-4">
        <div class="card-header py-3"></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th style="text-align: center;" colspan="2">Attendance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="text-align: center;">Clock In</td>
                            <td style="text-align: center;">Clock Out</td>
                        </tr>
                        <tr>
                            <td style="text-align: center;">
                                <div class="my-2"></div>
                                <button id="clockin" type="button" class="btn btn-secondary btn-icon-split" data-id="{{$employee->id}}">
                                    <span class="icon text-white-50">
                                        <i class="fas fa-arrow-right"></i>
                                    </span>
                                    <span class="text">Clock In</span>
                                </button>
                            </td>
                            <td style="text-align: center;">
                                <div class="my-2"></div>
                                <button id="clocout" type="button" class="btn btn-secondary btn-icon-split" data-id="{{$employee->id}}">
                                    <span class="icon text-white-50">
                                        <i class="fas fa-arrow-left"></i>
                                    </span>
                                    <span class="text">Clock Out</span>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script-bottom')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $('body').on('click', '#clockin', function(e){
        e.preventDefault();
        
        let id = $(this).data('id');

        $.ajax({
            url: "{{ url('/attendance/in') }}/" + id,
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}" // Laravel CSRF token wajib
            },
            success: function(res){
                Swal.fire('Berhasil!', res.message, 'success');
            },
            error: function(err){
                Swal.fire('Gagal!', 'Terjadi kesalahan saat Clock In', 'error');
            }
        })
    })

    $('body').on('click', '#clocout', function(e){
        e.preventDefault();
        
        let id = $(this).data('id');

        $.ajax({
            url: "{{ url('/attendance/out') }}/" + id,
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(res){
                Swal.fire('Berhasil!', res.message, 'success');
            },
            error: function(err){
                Swal.fire('Gagal!', 'Terjadi kesalahan saat Clock Out', 'error');
            }
        })
    })
</script>
@endsection