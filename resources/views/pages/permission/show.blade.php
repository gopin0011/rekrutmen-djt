@extends('adminlte::page')

@section('title', 'HR | PT. Dwida Jaya Tama')

@section('content_header')
    <div class="container">
        <div class="row">
            <div class="col float-left">
                <h5><i class="fa fa-list"></i> <strong>Permission</strong></h5>
            </div>
        </div>
    </div>
    <div class="modal fade bd-example-modal-xl" id="ModalSearch" arial-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <form id="formRevisi" name="formRevisi" class="form-horizontal">
                    <div class="modal-header">
                        <h4 class="modal-title" id="">Pencarian Permission</h4>
                    </div>
                    <div class="modal-body">
                        <table width="100%" class="table table-striped">
                            <tr>
                                <td>Tanggal</td>
                                <td><input placeholder='From date' type="date" class="form-control" aria-label="date" id="search_fromdate" name="search_fromdate" aria-describedby="basic-addon1" val=""></td>
                                <td align="center">S/D</td>
                                <td><input placeholder='To date' type="date" class="form-control" aria-label="date" id="search_todate" name="search_todate" aria-describedby="basic-addon1" val=""></td>
                            </tr>
                            <tr>
                                <td>Unit Bisnis</td>
                                <td colspan="3">
                                    <select class="form-control" id="corp">
                                        <option value="1">Alper</option>
                                        <option value="2">Legano</option>
                                        <option value="3">Legano 3</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td>Type</td>
                                <td colspan="3">
                                    <select class="form-control" id="type">
                                        <option value="Izin">Izin</option>
                                        <option value="Cuti">Cuti</option>
                                        <option value="Keluar">Izin Keluar</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td>Disetujui</td>
                                <td>
                                    <div class="form-inline">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="atasan" value="1">
                                            <label class="custom-control-label" for="atasan">Atasan</label>
                                        </div>
                                        &nbsp;
                                        &nbsp;
                                        &nbsp;
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="hr" value="1">
                                            <label class="custom-control-label" for="hr">HR</label>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    
                                </td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>Selesai</td>
                                <td>
                                    <div class="form-inline">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="is_done" value="1">
                                            <label class="custom-control-label" for="is_done"></label>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    
                                </td>
                                <td></td>
                            </tr>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" id="btnSearch">Search</button>
                        <button type="button" class="btn btn-default" id="" onClick="$('#ModalSearch').modal('hide');">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="ajaxModal" data-bs-backdrop="static" arial-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modalHeading">Detail</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">X</button>
                </div>
                <div class="modal-body">
                    <swiper-container class="mySwiper" init="false">
                        <swiper-slide>
                            <div class="acc">
                                <form action="" method="post" id="form_acc">
                                    @csrf
                                    <table width="100%" class="table table-striped">
                                        <tr>
                                            <td width="15%">Acc. HR</td>
                                            <td>
                                                <select name="acc_hr" id="acc_hr" class="form-control">
                                                    <option value="">--Pilih--</option>
                                                    <option value="2">Ditolak</option>
                                                    <option value="1">Diterima</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr class="row_reason">
                                            <td>Keterangan</td>
                                            <td>
                                                <input type="text" class="form-control" name="reason" id="reason" placeholder="Keterangan ditolak">
                                            </td>
                                        </tr>
                                        <tr><td></td><td><button type="submit" class="btn btn-primary btn-block">Simpan</button></td></tr>
                                    </table>
                                </form>
                                <hr>
                            </div>
                            <div class="assign"></div>
                        </swiper-slide>
                        <swiper-slide><div class="attach"></div></swiper-slide>
                        <swiper-slide><embed class="permission-pdf" src="pdfFiles/interfaces.pdf" width="600" height="500" alt="pdf" pluginspage="http://www.adobe.com/products/acrobat/readstep2.html" style="width: 100%; margin-bottom: 50px;"></swiper-slide>
                    </swiper-container>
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
                    <input type='button' id="btn_search" value="Search" class="form-control">
                </td>
            </tr>
        </table>
    </div>
    <div class="col-lg-6">
        <table style="float: right;">
            <tr>
                <td>
                    <!-- <input type='button' id="btnRevisiMakan" value="Set Revisi Makan" class="form-control"> -->
                </td>
            </tr>
        </table>
    </div>
</div>
<div class="row">
    <div class="col-lg-12">
        <table class="table table-striped data-table display nowrap" width="100%">
            <thead>
                <tr>
                    <th width="50px">#</th>
                    <th>Type</th>
                    <th>NIK / Nama / Jabatan</th>
                    <th>Hari, Tanggal</th>
                    <th>S/D</th>
                    <th>Unit Kerja</th>
                    <th>Divisi</th>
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
<link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
/>
<style>
    .img-izin {
        margin-bottom: 50px;
        width: 100%;
    }
    .permission-pdf {
        height: calc(100vh - 13em);
    }
    .disabledbutton {
        pointer-events: none;
        opacity: 0.6;
    }
    .attach {
        overflow-y: scroll;
        height: calc(100vh - 13em);
        text-align: center;
        margin: 0 auto;
    }
</style>
@stop

@section('js')
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
    <script src="https://cdn.datatables.net/v/bs5/dt-1.12.1/datatables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/rowreorder/1.2.8/js/dataTables.rowReorder.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script> -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-element-bundle.min.js"></script>
    <script type="text/javascript">
        $(function() {
            var table = $(".data-table").DataTable({
                dom: 'Bfrtip',
                responsive: true,
                serverSide: true,
                processing: true,
                // 'serverMethod': 'post',
                'searching': true,
                ajax: {
                    'url' : "{{route('permission.home',['data' => 'all'])}}",
                    'data': function(data){
                        // Read values
                        var from_date = $('#search_fromdate').val();
                        var to_date = $('#search_todate').val();
                        var type = $('#type').val();
                        var corp = $('#corp').val();
                        var atasan = $('#atasan:checked').val() ?? 0;
                        var hr = $('#hr:checked').val() ?? 0;
                        var is_done = $('#is_done:checked').val() ?? 0;

                        // Append to data
                        data.searchByFromdate = from_date;
                        data.searchByTodate = to_date;
                        data.type = type;
                        data.corp = corp;
                        data.atasan = atasan;
                        data.hr = hr;
                        data.is_done = is_done;
                    }
                }, 
                // buttons: [{
                //     extend: 'excel',
                //     text: 'Cetak ke Excel',
                //     action: newexportaction
                // }, ],
                buttons: [],
                columnDefs: [{
                    searchable: true,
                    orderable: false,
                    targets: 0,
                }, ],
                // order: [
                //     [1, 'asc']
                // ],
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        searchable: false,
                    },
                    {
                        data: 'type',
                        name: 'type',
                        searchable: false,
                    },
                    {
                        data: 'name',
                        name: 'name',
                        searchable: true,
                    },
                    {
                        data: 'from',
                        name: 'from',
                        searchable: false,
                    },
                    {
                        data: 'to',
                        name: 'to',
                        searchable: false,
                    },
                    {
                        data: 'bisnis.name',
                        name: 'bisnis',
                        searchable: false,
                    },
                    {
                        data: 'div.nama',
                        name: 'divisi',
                        searchable: true,
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                    },
                ],
            });

            $("#btn_search").click(function(){
                $("#ModalSearch").modal("show");
            });

            $("#btnSearch").click(function(){
                table.draw();
                $("#ModalSearch").modal("hide");
            });

            // var currentDate = moment().format("YYYY-MM-DD");
            // $('#search_fromdate, #search_todate').val(currentDate);

            const swiperEl = document.querySelector('swiper-container');

            const params = {
                injectStyles: [`
                .swiper-pagination-bullet {
                    width: 20px;
                    height: 20px;
                    text-align: center;
                    line-height: 20px;
                    font-size: 12px;
                    color: #000;
                    opacity: 1;
                    background: rgba(0, 0, 0, 0.2);
                }

                .swiper-pagination-bullet-active {
                    color: #fff;
                    background: #007aff;
                }
                `],
                pagination: {
                    clickable: true,
                    renderBullet: function (index, className) {
                        return '<span class="' + className + '">' + (index + 1) + "</span>";
                    },
                },
            };

            Object.assign(swiperEl, params);

            swiperEl.initialize();

            const getTemplate = async (url) => {
                const request = await fetch(url, 
                {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                });
                const d = await request.json();
                // myRows = d.data;
                return d;
            };

            $('.data-table tbody').off('click').on('click', 'a.permission-detail', function () { // Delete token
                var data = $(this).data();
                var mySwiper = $('.mySwiper').find('swiper-slide');

                if(data.img == 0) {
                    mySwiper.eq(1).hide();
                    //$('.attach').closest('swiper-slide').hide();
                }
                else {
                    var src = data.img;
                    var img = $('<img>', {'src' : JSON.parse(src.src), 'class' : 'img-izin'});
                    mySwiper.eq(1).show();
                    mySwiper.eq(1).find('.attach').html(img);
                }

                var pdf = JSON.parse(data.pdf);
                $('.permission-pdf').attr('src', 'data:application/pdf;base64,'+pdf);

                getTemplate("{{route('app.izin.home')}}?tovar=1&type="+data.row.type).then(result => { 
                    mySwiper.eq(0).find('.assign').html(result.data);
                    $('input[name=fromdate]').val(data.row.from);
                    $('input[name=todate]').val(data.row.to);
                    $('input[name=fromtime]').val(data.row.time_from);
                    $('input[name=totime]').val(data.row.time_to);
                    if(data.row.type == 'Izin') {
                        $('input[name=ket][value='+data.row.ket+']').prop('checked', true);
                    }
                    else if(data.row.type == 'Cuti') {
                        $('input[name=ket]').val(data.row.ket);
                    }
                    else {
                        $('textarea[name=ket]').val(data.row.ket);
                    }
                    $('input[name=izin][value='+data.row.id_permission_type+']').prop('checked', true);

                    $('input[name=date_enter]').val(data.row.date_enter);
                    $('input[name=days]').val(data.row.days);
                    $('input[name=work1]').val(data.row.work1);
                    $('input[name=work2]').val(data.row.work2);
                    $('input[name=work3]').val(data.row.work3);
                    $('input[name=work4]').val(data.row.work4);
                    $('input[name=work_replacement]').val(data.row.work_replacement);
                    
                    $('.divUpload').hide();

                    $("section").find('div.text-danger').hide();
                    $("section").addClass("disabledbutton");

                    var url = "{{ route('permission.acc', [':id']) }}".replace(':id', data.row.id);
                    $('#form_acc').attr('action', url);
                });

                $("#ajaxModal").modal('show');
            });

            $('#acc_hr').on('change', function(){
                if($(this).val() == '2') {
                    $('.row_reason').show();
                }
                else {
                    $('.row_reason').hide();
                }
            });

            $('.row_reason').hide();

            $('#form_acc').on('submit', function(event){
                console.log($(this).attr('action'));
                event.preventDefault();
            });
        });
    </script>

@stop
