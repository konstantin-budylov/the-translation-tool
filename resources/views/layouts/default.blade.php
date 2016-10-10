<!DOCTYPE html>
<html lang="en">
<head>
    @include('layouts.head')
</head>
    <body ng-app="tibetan">
        @include('main.menu')
        <div class="container">
            <div class="jumbotron">
            @yield('content')
            <div>@include('layouts.footer')</div>
            </div>
            <!--@yield('subheading')-->
        </div>
    </body>
</html>