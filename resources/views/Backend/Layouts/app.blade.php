<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Dashboard | @yield('title', 'This is Default Title')</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="{{ asset('logo/logo.png') }}">

	<!-- Boxicons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


  <link rel="stylesheet" href="{{ asset('Backend') }}/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="{{ asset('Backend/css/color.css') }}"> 

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


	<title>AdminHub</title>
</head>
<body>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: @json(session('success')),
                confirmButtonColor: '#0B6790'
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: @json(session('error')),
                confirmButtonColor: '#0B6790'
            });
        @endif

        @if(session('warning'))
            Swal.fire({
                icon: 'warning',
                title: 'Warning!',
                text: @json(session('warning')),
                confirmButtonColor: '#0B6790'
            });
        @endif

        @if(session('info'))
            Swal.fire({
                icon: 'info',
                title: 'Info',
                text: @json(session('info')),
                confirmButtonColor: '#0B6790'
            });
        @endif
    });
  </script>

<!-- ./wrapper -->
 	<!-- CONTENT -->
  @yield('app-content')
	<!-- CONTENT -->
	
<!-- ./wrapper end-->

    <script>
  // <![CDATA[  <-- For SVG support
  if ("WebSocket" in window) {
    (function () {
      function refreshCSS() {
        var sheets = [].slice.call(document.getElementsByTagName("link"));
        var head = document.getElementsByTagName("head")[0];
        for (var i = 0; i < sheets.length; ++i) {
          var elem = sheets[i];
          var parent = elem.parentElement || head;
          parent.removeChild(elem);
          var rel = elem.rel;
          if (
            (elem.href && typeof rel != "string") ||
            rel.length == 0 ||
            rel.toLowerCase() == "stylesheet"
          ) {
            var url = elem.href.replace(/(&|\?)_cacheOverride=\d+/, "");
            elem.href =
              url +
              (url.indexOf("?") >= 0 ? "&" : "?") +
              "_cacheOverride=" +
              new Date().valueOf();
          }
          parent.appendChild(elem);
        }
      }
      var protocol = window.location.protocol === "http:" ? "ws://" : "wss://";
      var address =
        protocol + window.location.host + window.location.pathname + "/ws";
      var socket = new WebSocket(address);
      socket.onmessage = function (msg) {
        if (msg.data == "reload") window.location.reload();
        else if (msg.data == "refreshcss") refreshCSS();
      };
      if (
        sessionStorage &&
        !sessionStorage.getItem("IsThisFirstTime_Log_From_LiveServer")
      ) {
        console.log("Live reload enabled.");
        sessionStorage.setItem("IsThisFirstTime_Log_From_LiveServer", true);
      }
    })();
  } else {
    console.error(
      "Upgrade your browser. This Browser is NOT supported WebSocket for Live-Reloading."
    );
  }
// ]]>


    </script>
    @stack('script')
	<script src="script.js"></script>
</body>
</html>
