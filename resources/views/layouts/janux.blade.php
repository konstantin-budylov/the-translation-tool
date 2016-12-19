<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Tibetan Translation Tool</title>
    <!-- start: Mobile Specific -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- end: Mobile Specific -->
    <!-- The HTML5 shim, for IE6-8 support of HTML5 elements -->
    <!--[if lt IE 9]>
    <script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
    <link id="ie-style" href="css/ie.css" rel="stylesheet">
    <![endif]-->

    <!--[if IE 9]>
    <link id="ie9style" href="css/ie9.css" rel="stylesheet">
    <![endif]-->
    <!-- start: Favicon -->
    <link rel="shortcut icon" href="/favicon.ico">
    <!-- end: Favicon -->


    <!-- start: CSS -->
    <link id="bootstrap-style" rel="stylesheet" href="/css/theme/bootstrap.css">
    <link href="/css/theme/bootstrap-responsive.css" rel="stylesheet">
    <link id="base-style" href="/css/theme/style.css" rel="stylesheet">
    <link id="base-style-responsive" href="/css/theme/style-responsive.css" rel="stylesheet">
    <link href="/css/theme/css.css" rel="stylesheet" type="text/css">
    <!-- end: CSS -->
    <style type="text/css">.jqstooltip { position: absolute;left: 0px;top: 0px;visibility: hidden;background: rgb(0, 0, 0) transparent;background-color: rgba(0,0,0,0.6);filter:progid:DXImageTransform.Microsoft.gradient(startColorstr=#99000000, endColorstr=#99000000);-ms-filter: "progid:DXImageTransform.Microsoft.gradient(startColorstr=#99000000, endColorstr=#99000000)";color: white;font: 10px arial, san serif;text-align: left;white-space: nowrap;padding: 5px;border: 1px solid white;z-index: 10000;}.jqsfield { color: white;font: 10px arial, san serif;text-align: left;}</style>

    @yield('customhead')

</head>
<body ng-app="tibetan">
<div class="navbar">
@include('partials.navbar')
</div>
<!-- start: Header -->
<div class="container-fluid-full">
    <div class="row-fluid">
        @include('partials.menu')
        <noscript>
            <div class="alert alert-block span10">
                <h4 class="alert-heading">Warning!</h4>
                <p>You need to have <a href="http://en.wikipedia.org/wiki/JavaScript" target="_blank">JavaScript</a> enabled to use this site.</p>
            </div>
        </noscript>
        <!-- start: Content -->
        <div id="content" class="span10" style="min-height: 587px; background-color: #999999;" ng-controller="@yield('ng-controller')">
            @yield('content')
        </div><!--/.fluid-container-->
        <!-- end: Content -->
    </div><!--/#content.span10-->
</div><!--/fluid-row-->
@include('partials.modal')
<div class="clearfix"></div>
@include('partials.footer')
@include('partials.footscripts')
</body>
</html>