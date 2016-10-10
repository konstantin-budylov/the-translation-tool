<!DOCTYPE html>
<html lang="en">
<head>
    @include('layouts.head')
</head>
    <body ng-app="tibetan">
        @include('main.menu')
        <div class="container-fluid" style="margin-top: 20px;">
            @yield('content')
        </div>
    </body>
</html>