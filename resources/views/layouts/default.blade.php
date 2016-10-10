<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Tibetan Translation Tool</title>
    <!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
    <link rel="stylesheet" href="/css/justified-nav.css" />
    <link rel="stylesheet" href="/css/custom.css" />

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/angular.js/1.5.8/angular.min.js"></script>
    <script type="text/javascript" src="//ajax.googleapis.com/ajax/libs/angularjs/1.5.8/angular-animate.js"></script>
    <script type="text/javascript" src="/js/ng.main.js"></script>
    <script type="text/javascript" src="/js/ng.trans.js"></script>
    <script type="text/javascript" src="/js/ng.dict.js"></script>

</head>
    <body ng-app="tibetan">
        <div class="container">
            @yield('menu')
            <div class="jumbotron">
            @yield('content')
            <div>@include('layouts.footer')</div>
            </div>
            @yield('subheading')
        </div>
    </body>
</html>