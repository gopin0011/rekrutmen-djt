onStepChanged: function (event, currentIndex, priorIndex) { 
                if(currentIndex != 2 || (currentIndex == 2 && priorIndex == 3)) {
                    $('#div_loading').hide();
                }

                $('h2.page-header').html($("input[name=type]:checked").val());
                if (currentIndex < 1) {
                    $('h2.page-header').html('Permohonan Tidak Masuk/Pulang');
                }
            },

            onStepChanging: function (event, currentIndex, newIndex)
            {
                $('#div_loading').show();

                section.find('section:eq('+currentIndex+') .text-danger').hide();

                if (newIndex < currentIndex) return true;
                
                if(currentIndex == 1) {
                    if($('input[name=email]').val() == '') { 
                        $('div .text-danger[for=staff]').html("Pilih nama anda terlebih dahulu.").show();
                        $('#div_loading').hide();
                        return false;
                    }

                    if(validateEmail($('input[name=email]').val()) == false) { 
                        $('div .text-danger[for=email]').html("Format email salah.").show();
                        $('#div_loading').hide();
                        return false;
                    }

                    var formData = new FormData();

                    formData.append('_token', "{{ csrf_token() }}");
                    formData.append('email', $('input[name=email]').val());
                    formData.append('type', $("input[name=type]:checked").val());

                    $.ajax({
                        type: "POST",
                        url: "{{route('app.izin.otp.create')}}",
                        data: formData,
                        dataType: 'json',
                        // async: false,
                        processData: false, 
                        contentType: false, 
                        success: function(data) {
                            // otp_submition = false;
                            // email_submition = null;

                            // if(data.status) {
                            //     otp_submition = true;
                            //     email_submition = data.otp.email;
                            // }
                            $('#div_loading').hide();
                        },
                        error: function(data) {
                            console.log(data);
                            $('#div_loading').hide();
                        }
                    });
                    // }
                    
                    return true; //email_submition != null;
                }
                else if(currentIndex == 2) {
                    section.children("div").steps("remove", 3);

                    section.children("div").steps("insert", 3, {
                        title: "Submit " + $("input[name=type]:checked").val(),
                        contentMode: "async",
                        contentUrl: "{{url('/izin')}}?type="+$("input[name=type]:checked").val(),
                    });

                    $('ul[role="tablist"] > li').hide();
                    
                    var next = false;
                    var formData = new FormData();

                    formData.append('_token', "{{ csrf_token() }}");
                    formData.append('otp', $('input[name=otp]').val());
                    formData.append('email', $('input[name=email]').val());

                    $.ajax({
                        type: "POST",
                        url: "{{route('app.izin.otp.search')}}",
                        data: formData,
                        dataType: 'json',
                        async: false,
                        processData: false, 
                        contentType: false, 
                        success: function(data) {
                            if(data.status) {
                                next = true;
                                return next;
                            }

                            $(document).Toasts('create', {
                                class: 'bg-danger',
                                title: 'Message',
                                subtitle: 'Error',
                                body: data.error,
                                autohide: true,
                                delay: 3000
                            });
                            return next = false;
                        },
                        error: function(data) {
                            console.log(data);
                        }
                    });

                    $('#div_loading').hide();

                    return next;
                }

                if ($('input[name=type]:checked').length < 1) {
                    $('#div_loading').hide();
                    return false;
                }
                
                return true;
            },            

            onContentLoaded: function(event, currentIndex){
                if(currentIndex == 3) { 
                    if ($("input[name=type]:checked").val() == 'Izin') {
                        $('#fromdate').datetimepicker({timepicker:false,format:'d-m-Y'});
                        $('#todate').datetimepicker({timepicker:false,format:'d-m-Y'});

                        $('#fromtime').datetimepicker({datepicker:false,format:'H:i'});
                        $('#totime').datetimepicker({datepicker:false,format:'H:i'});
                        
                        $('.divUpload').hide();
                        $('input[name=izin]').on('change', function(){
                            var type = $(this).val();
                            $('.divUpload').hide();
                            if(type == '4') {
                                $('.divUpload').show();
                            }
                        });
                        $('input[name=ket]').on('change', function(){
                            var ket = $(this).val();
                            if(ket == 'Lainnya') {
                                $('#ket_lainnya').focus();
                            }
                        });
                    }
                    else if ($("input[name=type]:checked").val() == 'Cuti') {
                        $('#fromdate').datetimepicker({timepicker:false,format:'d-m-Y'});
                        $('#todate').datetimepicker({timepicker:false,format:'d-m-Y'});
                        $('#date_enter').datetimepicker({timepicker:false,format:'d-m-Y'});
                    }
                    else if ($("input[name=type]:checked").val() == 'Keluar') {
                        $('#fromdate').datetimepicker({timepicker:false,format:'d-m-Y'});
                        $('#fromtime').datetimepicker({datepicker:false,format:'H:i'});
                        $('#totime').datetimepicker({datepicker:false,format:'H:i'});
                    }
                }
            },            

            onFinishing: function (event, currentIndex)
            {
                $('div .text-danger').hide();

                $('#div_loading').show();

                var formData = new FormData();

                var thisForm = form.eq(currentIndex);
                var permission;

                formData.append('_token', "{{ csrf_token() }}");
                formData.append('step', currentIndex++);
                formData.append('id', $('input[id=staffId]').val());
                formData.append('nama', $('input[id=nama]').val());
                formData.append('nik', $('input[id=nik]').val());
                formData.append('jabatan', $('input[name=jabatan]').val());
                formData.append('corp', $('input[name=corp]').val());
                formData.append('dept', $('input[name=dept]').val());
                formData.append('divisi', $('input[name=divisi]').val());
                formData.append('email', $('input[name=email]').val());
                formData.append('otp', $('input[name=otp]').val());

                if ($("input[name=type]:checked").val() == 'Izin') {
                    if ($('input[name=izin]:checked').length > 0)
                        formData.append('izin', $('input[name=izin]:checked').val());
                    else
                        formData.append('izin', '');

                    formData.append('from', $('input[name=fromdate]').val());
                    formData.append('to', $('input[name=todate]').val());
                    formData.append('time_from', $('input[name=fromtime]').val());
                    formData.append('time_to', $('input[name=totime]').val());

                    if ($('input[name=ket]:checked').length > 0)
                        formData.append('ket', $('input[name=ket]:checked').val());
                    else 
                        formData.append('ket', '');

                    formData.append('ket_lainnya', $('input[name=ket_lainnya]').val());

                    var fileInput = document.getElementById('file');
                    if (fileInput.files[0] == undefined) {
                        formData.append('file', '');
                    }
                    else {
                        formData.append('file', fileInput.files[0]);
                    }
                    
                    if($('input[name=ket]:checked').val() == 'Sakit' && fileInput.files[0] == undefined) {
                        // $(document).Toasts('create', {
                        //     class: 'bg-danger',
                        //     title: 'Message',
                        //     subtitle: 'Error',
                        //     body: 'Pilih berkas untuk diupload',
                        //     autohide: true,
                        //     delay: 3000
                        // });

                        // $('div .text-danger[for=file]').html('Pilih berkas untuk diupload').show();

                        // $('#div_loading').hide();
                        // return false;
                    }
                }
                else if ($("input[name=type]:checked").val() == 'Cuti') {
                    formData.append('from', $('input[name=fromdate]').val());
                    formData.append('to', $('input[name=todate]').val());
                    formData.append('date_enter', $('input[name=date_enter]').val());
                    formData.append('days', $('input[name=days]').val());
                    formData.append('ket', $('input[name=ket]').val());
                    formData.append('work1', $('input[name=work1]').val());
                    formData.append('work2', $('input[name=work2]').val());
                    formData.append('work3', $('input[name=work3]').val());
                    formData.append('work4', $('input[name=work4]').val());
                    formData.append('work_replacement', $('input[name=work_replacement]').val());
                }
                else {
                    formData.append('from', $('input[name=fromdate]').val());
                    formData.append('to', $('input[name=fromdate]').val());
                    formData.append('ket', $('textarea[name=ket]').val());
                    formData.append('time_from', $('input[name=fromtime]').val());
                    formData.append('time_to', $('input[name=totime]').val());
                }

                $.ajax({
                    type: "POST",
                    url: "{{route('app.izin.save')}}?type="+$("input[name=type]:checked").val(),
                    data: formData,
                    dataType: 'json',
                    // async: false,
                    processData: false, 
                    contentType: false, 
                    success: function(data) {
                        permission = data.status;
                        email_submition = (permission) ? data.data.email : null;
                        if (!permission && data.error) {
                            Object.keys(data.error).forEach(function(field) {
                                var errorMessage = data.error[field][0];
                            //     console.log(errorMessage);
                            //     toastMsg('danger', field, errorMessage);
                                var divError = $('div .text-danger[for='+field+']').html(errorMessage);
                                divError.show();
                            });
                            

                            // var fields = Object.keys(data.error);

                            // var index = 0;
                            // var intervalId = setInterval(function() {
                            //     if (index < fields.length) {
                            //         var field = fields[index];
                            //         var errorMessage = data.error[field][0];
                            //         toastMsg('danger', field, errorMessage);
                            //         var divError = $('div .text-danger[for='+field+']').html(errorMessage);
                            //         divError.show();
                            //         index++;
                            //     } else {
                            //         clearInterval(intervalId); 
                            //     }
                            // }, 1000);
                        }
                        else {
                            alert("Submitted!");
                            return window.location.href = "{{route('app.izin.home')}}";
                        }
                        $('#div_loading').hide();
                    },
                    error: function(data) {
                        permission = false;
                        $('#div_loading').hide();
                    }
                });

                // console.log(permission,email_submition);

                return permission;
            },
            onFinished: function (event, currentIndex)
            {
                alert("Submitted!");
                $('#div_loading').hide();
                return window.location.href = "{{route('app.izin.home')}}";
            }            


            $('#resend_otp').on('click', function(){
                $('#div_loading').show();
                var formData = new FormData();
    
                formData.append('_token', "{{ csrf_token() }}");
                formData.append('email', $('input[name=email]').val());
                formData.append('type', $("input[name=type]:checked").val());
    
                $.ajax({
                    type: "POST",
                    url: "{{route('app.izin.otp.create', ['resend' => '1'])}}",
                    data: formData,
                    dataType: 'json',
                    processData: false, 
                    contentType: false, 
                    success: function(data) {
                        otp_submition = false;
                        email_submition = null;
    
                        $(document).Toasts('create', {
                            class: 'bg-success',
                            title: 'Message',
                            subtitle: 'Ok',
                            body: 'Kode akses OTP telah dikirim',
                            autohide: true,
                            delay: 3000
                        });
                        $('#div_loading').hide();
                        return false;
                    },
                    error: function(data) {
                        otp_submition = false;
                        email_submition = null;
                        $('#div_loading').hide();
                    }
                });
            });            