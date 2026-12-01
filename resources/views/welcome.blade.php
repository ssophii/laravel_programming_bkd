<!DOCTYPE html>

<html>

<head>
    <title>TEST BKD - @yield('title')</title>
</head>

<body>
    @sectionMissing('navigation')
        <div class="pull-right">
            @include('default-navigation')
        </div>
    @endif
    @section('sidebar')
        This is the master sidebar.
    @show

    <div class="container">
        @yield('content')
        <div>
            <table style="">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Role</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ Auth::user()->name }}</td>
                        <td>{{ Auth::user()->role }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        @endpush
    </div>
    
    @stack('scripts')
    @push('scripts')
        <script></script>
    @endpush
</body>

</html>
