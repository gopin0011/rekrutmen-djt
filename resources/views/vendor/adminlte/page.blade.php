@extends('adminlte::master')

@inject('layoutHelper', 'JeroenNoten\LaravelAdminLte\Helpers\LayoutHelper')

@section('adminlte_css')
    @stack('css')
    @yield('css')
@stop

@section('classes_body', $layoutHelper->makeBodyClasses())

@section('body_data', $layoutHelper->makeBodyData())

@section('body')
    <div class="wrapper">

        {{-- Preloader Animation --}}
        @if($layoutHelper->isPreloaderEnabled())
            @include('adminlte::partials.common.preloader')
        @endif

        {{-- Top Navbar --}}
        @if($layoutHelper->isLayoutTopnavEnabled())
            @include('adminlte::partials.navbar.navbar-layout-topnav')
        @else
            @include('adminlte::partials.navbar.navbar')
        @endif

        {{-- Left Main Sidebar --}}
        @if(!$layoutHelper->isLayoutTopnavEnabled())
            @include('adminlte::partials.sidebar.left-sidebar')
        @endif

        {{-- Content Wrapper --}}
        @empty($iFrameEnabled)
            @include('adminlte::partials.cwrapper.cwrapper-default')
        @else
            @include('adminlte::partials.cwrapper.cwrapper-iframe')
        @endempty

        {{-- Footer --}}
        @hasSection('footer')
            @include('adminlte::partials.footer.footer')
        @endif

        {{-- Right Control Sidebar --}}
        @if(config('adminlte.right_sidebar'))
            @include('adminlte::partials.sidebar.right-sidebar')
        @endif

    </div>

    <script>
        window.onload=function(){
            function newNotification(msg, id, type)
            {
                var badges = $('#my-notification').find('span.badge');
                var count = parseInt(badges.text());
                count++;

                badges.text(count);

                var ele = (msg, id) => $('<a/>', {
                    'href': '#',
                    'class': 'dropdown-item',
                    'text': msg,
                    'data-id': id,
                    'html': ` ${msg} <span class="float-right text-muted text-sm">now</span>`
                });

                newEle = ele(msg, id);
                $('.adminlte-dropdown-content').prepend(newEle);
                newEle.after('<hr>');

                if(count > 15) {
                    $('.adminlte-dropdown-content hr:last, .adminlte-dropdown-content a:last').remove();
                }

                if (type == 'App\\Notifications\\PermissionNotification') {
                    var izin = $('.notif-daftar_izin');
                    var count = parseInt(izin.text());
                    count++;

                    izin.text(count);
                }
            }

            // Listen for broadcast notification on private channel
            var urlChannel = 'App.Models.User.' + "{{Auth::user()->id}}";
            Echo.private(urlChannel)
                .notification((notification) => {
                    console.log(notification.id);
                    // window.dispatchEvent(new CustomEvent('flash', { detail: notification.message }));
                    newNotification(notification.message, notification.id, notification.type);
                    toastr.info(notification.message);
                });

                const getNotification = async (url) => {
                    const request = await fetch(url, 
                    {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                    });
                    const d = await request.json();
                    return d;
                };

                getNotification("{{route('all.notifications')}}").then(result => { 
                    var izin = $('.notif-permission');
                    izin.text(result.data.izin);
                });
            };

    </script>
@stop

@section('adminlte_js')
    @stack('js')
    <script src="{{ asset('js/file.js') }}"></script>
    <script type="text/javascript">
    getNotifications();
    const role = ["1", "2", "3", "5"];
        var user = {!! json_encode(Auth::user()) !!};
        if(role.includes(user.admin)) {
            setInterval(async () => {
            await getNotifications();
            }, 10000);
        }
    </script>
    @yield('js')
@stop
