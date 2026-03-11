@if(session()->has('error'))
    <div id="success-error" class="alert alert-danger">
        {{ session('error') }}
    </div>

    <script>
        // Add a delay (e.g., 3000 milliseconds = 3 seconds) before hiding the success message
        setTimeout(function() {
            document.getElementById('success-error').style.display = 'none';
        }, 3000);
    </script>
@endif
@if(session()->has('success'))
    <div id="success-message" class="alert alert-success" style="background-color: darkgreen; color: white;">
        {{ session('success') }}
    </div>

    <script>
        // Add a delay (e.g., 5000 milliseconds = 5 seconds) before hiding the success message
        setTimeout(function() {
            document.getElementById('success-message').style.display = 'none';
        }, 3000);
    </script>
@endif
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Vidhyaarsh Public School</title>
  <link rel="icon" type="image/png" href="{{asset('public/assets/images/favicon.png')}}" sizes="16x16">
  <!-- remix icon font css  -->
  <link rel="stylesheet" href="{{asset('public/assets/css/remixicon.css')}}">
  <!-- BootStrap css -->
  <link rel="stylesheet" href="{{asset('public/assets/css/lib/bootstrap.min.css')}}">
  <!-- Apex Chart css -->
  <link rel="stylesheet" href="{{asset('public/assets/css/lib/apexcharts.css')}}">
  <!-- Data Table css -->
  <link rel="stylesheet" href="{{asset('public/assets/css/lib/dataTables.min.css')}}">
  <!-- Text Editor css -->
  <link rel="stylesheet" href="{{asset('public/assets/css/lib/editor-katex.min.css')}}">
  <link rel="stylesheet" href="{{asset('public/assets/css/lib/editor.atom-one-dark.min.css')}}">
  <link rel="stylesheet" href="{{asset('public/assets/css/lib/editor.quill.snow.css')}}">
  <!-- Date picker css -->
  <link rel="stylesheet" href="{{asset('public/assets/css/lib/flatpickr.min.css')}}">
  <!-- Calendar css -->
  <link rel="stylesheet" href="{{asset('public/assets/css/lib/full-calendar.css')}}">
  <!-- Vector Map css -->
  <link rel="stylesheet" href="{{asset('publicassets/css/lib/jquery-jvectormap-2.0.5.css')}}">
  <!-- Popup css -->
  <link rel="stylesheet" href="{{asset('public/assets/css/lib/magnific-popup.css')}}">
  <!-- Slick Slider css -->
  <link rel="stylesheet" href="{{asset('public/assets/css/lib/slick.css')}}">
  <!-- main css -->
  <link rel="stylesheet" href="{{asset('public/assets/css/style.css')}}">
  <link rel="stylesheet" href="{{asset('public/assets/css/all.min.css')}}">

<!-- Include Flatpickr CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">


</head>