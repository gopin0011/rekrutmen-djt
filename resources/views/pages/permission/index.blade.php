@extends('layouts.guest')

@section('title', 'HR | PT. Dwida Jaya Tama')

@section('content')
<div id="div_loading"></div>
{{ Breadcrumbs::render() }}
            <section id="basic-form">
                <h2 class="page-header">Permohonan Tidak Masuk/Pulang</h2>
                    <div>
                        <h3>Pilih Keperluan</h3>
                        <section class="cc-selector">
                            <div>
                                <input type="radio" id="izin" name="type" value="Izin">
                                <label for="izin">
                                    <h2>Izin</h2>
                                    <p><img src="{{asset('img/izin.png')}}" width="100%"></p>
                                </label>
                            </div>
                            <div>
                                <input type="radio" id="cuti" name="type" value="Cuti">
                                <label for="cuti">
                                    <h2>Cuti</h2>
                                    <p><img src="{{asset('img/cuti.png')}}" width="100%"></p>
                                </label>
                            </div>
                            <div>
                                <input type="radio" id="keluar" name="type" value="Keluar">
                                <label for="keluar">
                                    <h2>Izin Keluar</h2>
                                    <p><img src="{{asset('img/keluar.png')}}" width="100%"></p>
                                </label>
                            </div>
                        </section>
                        <h3>Pilih Karyawan</h3>
                        <section>
                            <input type="hidden" name="staffId" value="" id="staffId">
                            <input type="hidden" name="nama" value="" id="nama">
                            <input type="hidden" name="nik" value="" id="nik">
                            <input id="corp" name="corp" type="hidden" value="">
                            <input id="dept" name="dept" type="hidden" value="">
                            <div class="form-group">
                                <label class="form-label">Nik / Nama Karyawan</label>
                                <select class="form-control select2" id="staff" name="staff" style="width: 100%;">
                                    <option value="-1">--Pilih Nik / Nama Karyawan--</option>
                                    @foreach($employee as $row)
                                    <option value="{{$row->id}}" data_divisi="{{$row->divisi}}" data_dept="{{$row->dept}}" data_corp="{{$row->corp}}" data_nik="{{$row->nik}}" data_name="{{$row->name}}" data_jabatan="{{$row->position}}" data_email="{{$row->email}}">{{$row->nik}} - {{$row->name}}</option>
                                    @endforeach
                                </select>
                                <div class="text-danger" for="staff">This is an error</div>
                            </div>
                            <div class="divStaff">
                                <div class="form-group">
                                    <label for="dept" class="form-label">Divisi</label>
                                    <input id="divisi" name="divisi" type="text" class="required form-control" value="" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="jabatan" class="form-label">Jabatan</label>
                                    <input id="jabatan" name="jabatan" type="text" class="required form-control" value="" readonly>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Email</label>
                                    <input id="email" name="email" type="text" class="required form-control" value="" readonly>
                                    <div class="text-danger" for="email">This is an error</div>
                                </div>
                            </div>
                        </section>
                        <h3>Kirim OTP</h3>
                        <section>
                            <div class="form-group">
                                <label for="confirm">Verifikasi OTP (Email/Whatsapp)</label>
                                <input type="text" class="form-control" name="otp" id="otp">
                                <br>
                                <a href="#" id="resend_otp">Resend OTP</a>
                            </div>
                        </section>
                        <h3>Submit Izin / Cuti</h3>
                        <section>
                            
                        </section>
                    </div>
</section>                
@endsection

@section('css')
    <link rel="stylesheet" href="{{asset('vendor/adminlte/dist/css/adminlte.min.css')}}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
    <link href="{{asset('css/Examples.css')}}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.0.1/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{asset('dateTimePicker/jquery.datetimepicker.min.css')}}">
    <style>
        .select2-container .select2-selection--single {
            height: 41px;
        }

        .text-danger {
            margin-bottom: 0.5em;
            font-size: 13px;
        }
        /* @media (max-width: 600px) {
            .toast {
                width: 100%;
            }
        }
        @media (max-width: 480px) {
            .toast {
                width: 100%;
            }
        } */
    </style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{asset('vendor/adminlte/dist/js/adminlte.min.js')}}"></script>
<script src="{{asset('js/jquery.steps.min.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{asset('dateTimePicker/jquery.datetimepicker.full.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<script>
        
    $(document).ready(function () {
        function validateEmail(email) {
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (emailRegex.test(email)) {
                return true;
            } 
            
            return false;
        }

        function toastMsg(type, field, msg) {
            $(document).Toasts('create', {
                class: 'bg-'+type,
                title: field,
                subtitle: 'Error',
                body: msg,
                autohide: true,
                delay: 3000
            });
        }
        // var viewportWidth = $(window).width();

        var form = $(".example-form");

        var permission;

        // const getUrl = async (method, url, data) => {
        //     const request = await fetch(url, 
        //     {
        //         method: method,
        //         // headers: {
        //         //     'Accept': 'application/json',
        //         //     'Content-Type': 'application/json',
        //         //     'X-CSRF-TOKEN': '{{ csrf_token() }}',
        //         // },
        //         body: data
        //     });
        //     const d = await request.json();
        //     return d;
        // };

        async function getUrl(method, url, data) {
            const res = await fetch(url, {
                method: method,
                body: data
            });
            return await res.json()
        }

        var section = $("#basic-form");

        var next = true;
        
        section.children("div").steps({
            headerTag: "h3",
            bodyTag: "section",
            transitionEffect: "slideLeft",
            onStepChanged: function (event, currentIndex, priorIndex) { 
                console.log(currentIndex);
                if(currentIndex != 2) {
                    // $('#div_loading').hide();
                }
            },
            onStepChanging: function (event, currentIndex, newIndex)
            {
                // $('#div_loading').show();

                // console.log(currentIndex, newIndex);

                var formData = new FormData();
                formData.append('type', $("input[name=type]:checked").val());
                formData.append('_token', "{{ csrf_token() }}");
                formData.append('email', $('input[name=email]').val());

                if(currentIndex == 1 && newIndex == 2) {
                    getUrl("post","{{route('app.izin.otp.create')}}",formData).then(result => { $('#div_loading').hide(); });
                }

                else if(currentIndex == 2 && newIndex == 3) {
                    formData.append('otp', $('input[name=otp]').val());
                    // let search = getUrl("post","{{route('app.izin.otp.search')}}",formData);
                    
                    // Promise.all([search]).then(res => {
                    //     console.log(res[0]);
                    //     next = res[0].status;
                    // });

                    (async () => {
                        let search = await getUrl("post","{{route('app.izin.otp.search')}}",formData);
                        // use them here
                        console.log(search);
                        next = false;
                    })();
                    
                    console.log(next); 
                }

                if ($('input[name=type]:checked').length < 1) {
                    next = false;
                }
                else {
                    next = true;
                }

                return next;
            },
            onContentLoaded: function(event, currentIndex){
                // $('#div_loading').hide();
            },
            onFinishing: function (event, currentIndex)
            {
                
            },
            onFinished: function (event, currentIndex)
            {
            }
        });

        $('#resend_otp').on('click', function(){
            
        });

        $('#staff').on('select2:select', function(evt){
            var data = evt.params.data.element;
            $("#staffId").val($(data).val());
            $("#nama").val($(data).attr('data_name'));
            $("#nik").val($(data).attr('data_nik'));
            $("#corp").val($(data).attr('data_corp'));
            $("#dept").val($(data).attr('data_dept'));
            $("#jabatan").val($(data).attr('data_jabatan'));
            $("#divisi").val($(data).attr('data_divisi'));
            $("#email").val($(data).attr('data_email'));

            $(".divStaff").show();
            if($(data).val() < 0) {
                $(".divStaff").hide();
            }
        });

        $(".divStaff").hide();

        // $('ul[role="tablist"] > li').hide();

        $('.select2').select2();

    });
</script>
@endsection