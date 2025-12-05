<!DOCTYPE html>
<html lang="en">

@include('main.components.head')

<body id="body">
    <div id="app">
        @include('main.components.sidebar')
        <div id="main">
            @include('main.components.nav')
            <div class="main-content container-fluid " >
                @yield('content')
            </div>

            @include('main.components.footer')
        </div>
    </div>
    @include('main.components.scripts')
</body>

</html>
