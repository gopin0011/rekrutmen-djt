@extends('adminlte::page')

@section('title', 'HR | PT. Dwida Jaya Tama')

@section('content_header')
    <div class="container">
        <div class="row">
            <div class="col float-left">
                <h5><i class="fa fa-list"></i> <strong>Overtimes</strong></h5>
            </div>
        </div>
    </div>
    <div class="modal fade bd-example-modal-xl" id="ModalRevisiMakan" arial-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <form id="formRevisi" name="formRevisi" class="form-horizontal">
                    <div class="modal-header">
                        <h4 class="modal-title" id="">Sembunyikan Menu Makan</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="revisi_tgl_spl">Setting Revisi Untuk SPL Di Tanggal</label>
                            <input placeholder='SPL date' type="date" class="form-control" aria-label="date" id="revisi_tgl_spl" name="revisi_tgl_spl" aria-describedby="basic-addon1">
                        </div>
                        <div class="form-group">
                            <div>
                                <label for="revisi_menu_makan">Menu Makanan Yang Ingin Di Sembunyikan</label>
                            </div>
                            <div class="mb-2">
                                <span>[Padang, Pecel, Mie Goreng, Nasi Goreng, Kwetiau, Ayam Geprek]</span>
                            </div>
                            <input type="text" class="typeahead form-control" value="" id="revisi_menu_makan" name="revisi_menu_makan" width="100%" />
                        </div>
                        <button type="button" class="btn btn-primary" id="btnSimpanRevisi">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="ajaxModal" arial-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modalHeading"></h4>
                </div>
                <div class="modal-body">
                    <form id="dataForm" name="dataForm" class="form-horizontal">
                        <input type="hidden" name="data_id" id="data_id">
                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon1"><i class="fa fa-hashtag"></i></span>
                                </div>
                                <input type="text" class="form-control" placeholder="Kode departemen" aria-label="kode"
                                    id="kode" name="kode" aria-describedby="basic-addon1">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon1"><i class="fa fa-building"></i></span>
                                </div>
                                <input type="text" class="form-control" placeholder="Nama departemen" aria-label="nama"
                                    id="nama" name="nama" aria-describedby="basic-addon1">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary" id="btnSave" value="create">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

@section('content')
<div class="row mb-3">
    <div class="col-lg-6">
        <table>
            <tr>
                <td>
                        <input placeholder='From date' type="date" class="form-control" aria-label="date" id="search_fromdate" name="search_fromdate" aria-describedby="basic-addon1">
                </td>
                <td>
                        <input placeholder='To date' type="date" class="form-control" aria-label="date" id="search_todate" name="search_todate" aria-describedby="basic-addon1">
                </td>
                <td>
                    <input type='button' id="btn_search" value="Search" class="form-control">
                </td>
            </tr>
        </table>
    </div>
    <div class="col-lg-6">
    @if(Route::currentRouteName() === 'overtimes.man' && Auth::user()->div->id == '3')
        <table style="float: right;">
            <tr>
                <td>
                    <input type='button' id="btnRevisiMakan" value="Set Revisi Makan" class="form-control">
                </td>
            </tr>
        </table>
    @endif
    </div>
</div>
<div class="row">
    <div class="col-lg-12">
        <table class="table table-striped data-table display nowrap" width="100%">
            <thead>
                <tr>
                    <th width="50px">#</th>
                    <th>Nomor</th>
                    <th>Hari, Tanggal</th>
                    <th>Unit Kerja</th>
                    <th>Divisi</th>
                    <th>Shift</th>
                    <th width="60px"></th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>    
@stop

@section('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.0.1/css/bootstrap.min.css" rel="stylesheet"> --}}
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs5/dt-1.12.1/datatables.min.css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css" />
    <link rel="stylesheet" type="text/css"
        href="https://cdn.datatables.net/rowreorder/1.2.8/css/rowReorder.dataTables.min.css" />
    <link rel="stylesheet" type="text/css"
        href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.dataTables.min.css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css" />
<link rel="stylesheet" type="text/css" href="{{asset('bootstrap-tagsinput/bootstrap-tagsinput.css')}}" />
<link rel="stylesheet" type="text/css" href="https://bootstrap-tagsinput.github.io/bootstrap-tagsinput/examples/assets/app.css" />
<style>
    .label-info {
        background-color: #5bc0de;
    }
    .label {
        display: inline;
        padding: 0.2em 0.6em 0.3em;
        font-size: 75%;
        font-weight: 700;
        line-height: 1;
        color: #fff;
        text-align: center;
        white-space: nowrap;
        vertical-align: baseline;
        border-radius: 0.25em;
    }

    .bootstrap-tagsinput {
        width: 100%;
    }
</style>
@stop

@section('js')
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
    <script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
    <script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/v/bs5/dt-1.12.1/datatables.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/rowreorder/1.2.8/js/dataTables.rowReorder.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script> --}}
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
    <script src="{{asset('bootstrap-tagsinput/bootstrap-tagsinput.js')}}"></script>
<script src="https://bootstrap-tagsinput.github.io/bootstrap-tagsinput/examples/assets/app.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/typeahead.js/0.11.1/typeahead.bundle.min.js"></script>
    <script type="text/javascript">
        $(function() {
            // $( ".datepicker" ).datepicker({
            //     "dateFormat": "yy-mm-dd",
            //     changeYear: true
            // });

            function newexportaction(e, dt, button, config) {
                var self = this;
                var oldStart = dt.settings()[0]._iDisplayStart;
                dt.one('preXhr', function(e, s, data) {
                    // Just this once, load all data from the server...
                    data.start = 0;
                    data.length = 2147483647;
                    dt.one('preDraw', function(e, settings) {
                        // Call the original action function
                        if (button[0].className.indexOf('buttons-copy') >= 0) {
                            $.fn.dataTable.ext.buttons.copyHtml5.action.call(self, e, dt, button,
                                config);
                        } else if (button[0].className.indexOf('buttons-excel') >= 0) {
                            $.fn.dataTable.ext.buttons.excelHtml5.available(dt, config) ?
                                $.fn.dataTable.ext.buttons.excelHtml5.action.call(self, e, dt,
                                    button, config) :
                                $.fn.dataTable.ext.buttons.excelFlash.action.call(self, e, dt,
                                    button, config);
                        } else if (button[0].className.indexOf('buttons-csv') >= 0) {
                            $.fn.dataTable.ext.buttons.csvHtml5.available(dt, config) ?
                                $.fn.dataTable.ext.buttons.csvHtml5.action.call(self, e, dt, button,
                                    config) :
                                $.fn.dataTable.ext.buttons.csvFlash.action.call(self, e, dt, button,
                                    config);
                        } else if (button[0].className.indexOf('buttons-pdf') >= 0) {
                            $.fn.dataTable.ext.buttons.pdfHtml5.available(dt, config) ?
                                $.fn.dataTable.ext.buttons.pdfHtml5.action.call(self, e, dt, button,
                                    config) :
                                $.fn.dataTable.ext.buttons.pdfFlash.action.call(self, e, dt, button,
                                    config);
                        } else if (button[0].className.indexOf('buttons-print') >= 0) {
                            $.fn.dataTable.ext.buttons.print.action(e, dt, button, config);
                        }
                        dt.one('preXhr', function(e, s, data) {
                            // DataTables thinks the first item displayed is index 0, but we're not drawing that.
                            // Set the property to what it was before exporting.
                            settings._iDisplayStart = oldStart;
                            data.start = oldStart;
                        });
                        // Reload the grid with the original page. Otherwise, API functions like table.cell(this) don't work properly.
                        setTimeout(dt.ajax.reload, 0);
                        // Prevent rendering of the full data to the DOM
                        return false;
                    });
                });
                // Requery the server with the new one-time export settings
                dt.ajax.reload();
            }

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var table = $(".data-table").DataTable({
                dom: 'Bfrtip',
                responsive: true,
                serverSide: true,
                processing: true,
                // 'serverMethod': 'post',
                'searching': true,
                ajax: {
                    'url' : '{{ $x }}',
                    'data': function(data){
                        // Read values
                        var from_date = $('#search_fromdate').val();
                        var to_date = $('#search_todate').val();

                        // Append to data
                        data.searchByFromdate = from_date;
                        data.searchByTodate = to_date;
                    }
                }, 
                buttons: [{
                    extend: 'excel',
                    text: 'Cetak ke Excel',
                    action: newexportaction
                }, ],
                columnDefs: [{
                    searchable: false,
                    orderable: false,
                    targets: 0,
                }, ],
                order: [
                    [1, 'asc']
                ],
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'nomor',
                        name: 'nomor'
                    },
                    {
                        data: 'hari',
                        name: 'hari'
                    },
                    {
                        data: 'bisnis',
                        name: 'bisnis'
                    },
                    {
                        data: 'divisi',
                        name: 'divisi'
                    },
                    {
                        data: 'shift',
                        name: 'shift'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                    },
                ],
            });

            $('#btn_search').click(function(){
                table.draw();
            });

            $("#createNewData").click(function() {
                $("#data_id").val('');
                $("#dataForm").trigger("reset");
                $("#modalHeading").html("Tambah Data");
                $("#ajaxModal").modal('show');
            });

            $("#btnSave").click(function(e) {
                e.preventDefault();
                $(this).html('Simpan');

                $.ajax({
                    type: "POST",
                    url: "{{ route('depts.store') }}",
                    data: $("#dataForm").serialize(),
                    dataType: 'json',
                    success: function(data) {
                        $("#dataForm").trigger("reset");
                        $("#ajaxModal").modal('hide');
                        table.draw();
                    },
                    error: function(data) {
                        console.log('Error', data);
                        $("#btnSave").html('Simpan');
                    }
                });
            });

            $('body').on('click', '.deleteData', function() {
                var data_id = $(this).data("id");
                if (confirm("Apakah Anda yakin?")) {
                    $.ajax({
                        type: "DELETE",
                        url: "{{ route('depts.store') }}" + "/" + data_id,
                        success: function(data) {
                            table.draw();
                        },
                        error: function(data) {
                            console.log('Error', data);
                        }
                    });
                } else {
                    return false;
                }
            });

            $('body').on('click', '.editData', function() {
                var data_id = $(this).data("id");
                $.get("{{ route('depts.index') }}" + "/" + data_id + "/edit", function(data) {
                    $("#modalHeading").html("Ubah Data");
                    $("#ajaxModal").modal('show');
                    $("#data_id").val(data.id);
                    $("#nama").val(data.nama);
                    $("#kode").val(data.kode);
                });
            });


            var makan = new Bloodhound({
                datumTokenizer: Bloodhound.tokenizers.obj.whitespace('name'),
                queryTokenizer: Bloodhound.tokenizers.whitespace,
                prefetch: {
                    url: '{{asset("makan.json")}}',
                    filter: function(list) {
                        return $.map(list, function(menu) {
                            return { name: menu }; 
                        });
                    }
                }
            });
            makan.initialize();

            $('#revisi_menu_makan').tagsinput({
                typeaheadjs: {
                    name: 'makan',
                    displayKey: 'name',
                    valueKey: 'name',
                    source: makan.ttAdapter()
                }
            });

            $("#btnRevisiMakan").on("click", function(){
                $("#ModalRevisiMakan").modal("show");
            });

            $("#btnSimpanRevisi").on("click", function(e){
                if(confirm("Aksi Ini Tidak Dapat Di Batalkan, Lanjutkan?")) {
                    e.preventDefault();

                    $.ajax({
                        type: "POST",
                        url: "{{ route('setRevisiMakan') }}",
                        data: $("#formRevisi").serialize(),
                        dataType: 'json',
                        success: function(data) {
                            $("#formRevisi").trigger("reset");
                            $("#ModalRevisiMakan").modal('hide');
                            table.draw();
                        },
                        error: function(data) {
                            console.log('Error', data);
                        }
                    });
                }
            });
        });
    </script>

@stop
