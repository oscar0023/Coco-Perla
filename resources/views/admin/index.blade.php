<!DOCTYPE html>
<html>
  <head> 
    @include('admin.css')
    <link rel="shortcut icon" href="admin/img/favi.png">
  </head>
  <body>
    @include('admin.header')
    @include('admin.sidebar')

      <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">
            @include('admin.body')
          </div>
        </div>
      </div>
    <!-- JavaScript files-->
    @include('admin.js')
  </body>
</html>