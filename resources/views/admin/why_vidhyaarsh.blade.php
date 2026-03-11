<!-- meta tags and other links -->
<!DOCTYPE html>
<html lang="en" data-theme="light">
@include('admin.layouts.mainhead')
  <body>
  @include('admin.layouts.header')

<main class="dashboard-main">
@include('admin.layouts.navbar')

  <div class="dashboard-main-body">

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
  <h6 class="fw-semibold mb-0">Why Vidhyaarsh ?</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Why Vidhyaarsh ?
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">Why Vidhyaarsh ?</li>
  </ul>
</div>
    
   <div class="card basic-data-table radius-12 overflow-hidden">
        <form action="{{ route('update_feed_vidhyaarsh', $data->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body p-0">

                <!-- Editor Toolbar Start -->
                <div id="toolbar-container">
                <span class="ql-formats">
                    <select class="ql-font"></select>
                    <select class="ql-size"></select>
                </span>
                <span class="ql-formats">
                    <button class="ql-bold"></button>
                    <button class="ql-italic"></button>
                    <button class="ql-underline"></button>
                    <button class="ql-strike"></button>
                </span>
                <span class="ql-formats">
                    <select class="ql-color"></select>
                    <select class="ql-background"></select>
                </span>
                <span class="ql-formats">
                    <button class="ql-script" value="sub"></button>
                    <button class="ql-script" value="super"></button>
                </span>
                <span class="ql-formats">
                    <button class="ql-header" value="1"></button>
                    <button class="ql-header" value="2"></button>
                    <button class="ql-blockquote"></button>
                    <button class="ql-code-block"></button>
                </span>
                <span class="ql-formats">
                    <button class="ql-list" value="ordered"></button>
                    <button class="ql-list" value="bullet"></button>
                    <button class="ql-indent" value="-1"></button>
                    <button class="ql-indent" value="+1"></button>
                </span>
                <span class="ql-formats">
                    <button class="ql-direction" value="rtl"></button>
                    <select class="ql-align"></select>
                </span>
                <span class="ql-formats">
                    <button class="ql-link"></button>
                    <button class="ql-image"></button>
                    <button class="ql-video"></button>
                    <button class="ql-formula"></button>
                </span>
                <span class="ql-formats">
                    <button class="ql-clean"></button>
                </span>
                </div>
                <!-- Editor Toolbar Start -->

                <!-- Editor start -->
                <div id="editor">
                

            
                    <!-- Quill Editor -->
                    <div id="editor-container">
                    {{$data->description}}
                    </div>

                    <!-- Hidden Input for Submitting Edited Data -->
                    <input type="hidden" name="description" id="description">
                    
                
                
                </div>
                <!-- Edit End -->

            </div>

            <div class="card-footer p-24 bg-base border border-bottom-0 border-end-0 border-start-0">
                <div class="d-flex align-items-center justify-content-center gap-3">
                    
                    <button type="submit" class="btn btn-primary border border-primary-600 text-md px-28 py-12 radius-8"> 
                        Save Changes
                    </button>
                </div>
            </div>
        </form>

    </div>
  </div>

  @include('admin.layouts.footer')
</main>
  
<script src="{{asset('public/assets/js/lib/jquery-3.7.1.min.js')}}"></script>
  <!-- Bootstrap js -->
  <script src="{{asset('public/assets/js/lib/bootstrap.bundle.min.js')}}"></script>
  <!-- Apex Chart js -->
  <script src="{{asset('public/assets/js/lib/apexcharts.min.js')}}"></script>
  <!-- Data Table js -->
  <script src="{{asset('public/assets/js/lib/dataTables.min.js')}}"></script>
  <!-- Iconify Font js -->
  <script src="{{asset('public/assets/js/lib/iconify-icon.min.js')}}"></script>
  <!-- jQuery UI js -->
  <script src="{{asset('public/assets/js/lib/jquery-ui.min.js')}}"></script>
  <!-- Vector Map js -->
  <script src="{{asset('public/assets/js/lib/jquery-jvectormap-2.0.5.min.js')}}"></script>
  <script src="{{asset('public/assets/js/lib/jquery-jvectormap-world-mill-en.js')}}"></script>
  <!-- Popup js -->
  <script src="{{asset('public/assets/js/lib/magnifc-popup.min.js')}}"></script>
  <!-- Slick Slider js -->
  <script src="{{asset('public/assets/js/lib/slick.min.js')}}"></script>
  <!-- main js -->
  <script src="{{asset('public/assets/js/app.js')}}"></script>
  <script src="{{asset('public/assets/js/homeOneChart.js')}}"></script>

  <script src="{{asset('public/assets/js/editor.highlighted.min.js')}}"></script>
<script src="{{asset('public/assets/js/editor.quill.js')}}"></script>
<script src="{{asset('public/assets/js/editor.katex.min.js')}}"></script>
<!-- Include Scripts -->
<script>
    // Initialize Quill Editor
    var quill = new Quill('#editor-container', {
        theme: 'snow',
        modules: {
            toolbar: '#toolbar-container',
        },
    });

    // Load existing description into the editor
    quill.root.innerHTML = `{!! $data->description !!}`;

    // Update the hidden input before form submission
    document.querySelector('form').addEventListener('submit', function() {
        document.querySelector('#description').value = quill.root.innerHTML;
    });
</script>


</body>
</html>