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
  <h6 class="fw-semibold mb-0">Students</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Students
      </a>
    </li>
    <li></li>
   
  </ul>
</div>
    
    <div class="card basic-data-table">
       <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
     
         
      </div>
      <div class="card-header">
        <h4 class="card-title mb-0">Classes</h5>

          <br>
         <div class="row gy-4">  
        
        <!-- Dashboard Widget Start -->
         @foreach($class as $data)
         @php
                    $student_count = \App\Models\StudentDetails::where('standard',$data->id)->where('delete_status','false')->count();
                @endphp
        <div class="col-2">
            <div class="card px-16 py-10 shadow-none radius-8 border bg-gradient-start-5">
              <a href="{{route('student_list',$data->id)}}">
              <div class="card-body p-0">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-1 mb-8">
                    <div class="d-flex align-items-center">

                        <div class="w-64-px radius-16 bg-base-50 d-flex justify-content-center align-items-center me-20">
                            <span class="mb-0 w-40-px h-40-px bg-red flex-shrink-0 text-white d-flex justify-content-center align-items-center radius-8 h6 mb-0">
                                <iconify-icon icon="flowbite:users-group-solid" class="text-white text-2xl mb-0"></iconify-icon>
                            </span>
                        </div>
                      
                        <div>
                            <h6 class="fw-semibold my-1">{{$data->classes}}</h6>
                            <span class="mb-2 fw-medium text-secondary-light text-md">{{$student_count}}</span>
                            
                            
                        </div>
                    </div>
                </div>
              </div></a>
            </div>
        
          </div>
        <!-- Dashboard Widget End -->
        @endforeach
    </div>
      </div>
 
      </div>
    </div>
  </div>

  @include('admin.layouts.footer')
</main>
  
@include('admin.layouts.script')
<script>
  let table = new DataTable('#dataTable');
</script>
</body>
</html>