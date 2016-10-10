<!DOCTYPE html>
<html lang="en">
<head>
    @include('layouts.head')
</head>
    <body>
        @include('main.menu')
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-1">
                    <div class="content">@yield('sidebar')</div>
                </div>
                <div class="col-sm-4">
                    <div class="content">@yield('left-content')</div>
                </div>
                <div class="col-sm-7">
                    <div class="content">@yield('right-content')</div>
                </div>
            </div>
        </div>
    </body>
</html>