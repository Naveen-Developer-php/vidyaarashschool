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
  <h6 class="fw-semibold mb-0">Time Table</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Time Table
      </a>
    </li>
     
  </ul>
</div>
    
    <div class="card basic-data-table">
       
      <div class="card-body">
        <table class="table bordered-table mb-0" id="dataTable" data-page-length='10'>
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
         
      
        <div class="d-flex flex-wrap align-items-center gap-3" style="margin-left:80%">
         
          <a href="{{route('time_table_add')}}" class="btn btn-sm btn-primary-600"><i class="ri-add-line"></i> Add Time Table</a>
        </div>
      </div>
          <br>
           <thead>
                        <tr>
                           <th scope="col" class="text-center">Class Name</th>
                           <th scope="col" class="text-center">Time Table Day</th>

                          <th scope="col" class="text-center">Action</th>
                        </tr>
                      </thead>
                      <tbody>
  
    @foreach($time_table as $data)
        @php
            $class = \App\Models\StudentClass::where('id', $data->class)->first();
        @endphp
      
            <tr>
                <td class="text-center"><span class="text-md mb-0 fw-normal text-secondary-light">{{$class->classes}}</span></td>
                <td class="text-center"><span class="text-md mb-0 fw-normal text-secondary-light">{{$data->day}}</span></td>

                <td class="text-center"> 
                    <div class="d-flex align-items-center gap-10 justify-content-center">
                        <a href="{{route('time_table_view', $data->class)}}" class="w-40-px h-40-px bg-primary-light text-primary-600 rounded-circle d-inline-flex align-items-center justify-content-center">
                            <iconify-icon icon="iconamoon:eye-light"></iconify-icon>
                        </a>
                        <a href="{{route('time_table_edit', $data->id)}}" type="button" class="bg-success-focus text-success-600 bg-hover-success-200 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                            <iconify-icon icon="lucide:edit" class="menu-icon"></iconify-icon>
                        </a>
                        <a href="{{route('time_table_delete', $data->id)}}" onclick="return confirm('Are you sure you want to delete this Time Table?');" type="button" class="bg-danger-focus bg-hover-danger-200 text-danger-600 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                            <iconify-icon icon="fluent:delete-24-regular" class="menu-icon"></iconify-icon>
                        </a>
                    </div>
                </td>
            </tr>
    @endforeach
</tbody>
        </table>
      </div>
    </div>
  </div>

  @include('admin.layouts.footer')
</main>
  
@include('admin.layouts.script')
</body>
</html>