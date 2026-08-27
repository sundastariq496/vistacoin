<!doctype html>
<html class="no-js" lang="en">
<head>
   @include('system.client.partials.head')
</head>

<body>
   
    @include('system.client.partials.header')
    @yield('content')
    @include('system.client.partials.script')
    
</body>

</html>

