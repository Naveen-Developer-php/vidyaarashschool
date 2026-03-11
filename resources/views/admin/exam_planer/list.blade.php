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
  <h6 class="fw-semibold mb-0">Exam Planner</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Exam Planner
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">Exam Planner</li>
  </ul>
</div>
    
    <div class="card basic-data-table">
      <div class="card-header">
        <h5 class="card-title mb-0">Filter</h5>
      </div>
      <div class="card-body">
        <table class="table bordered-table mb-0" id="dataTable" data-page-length='10'>
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex flex-wrap align-items-center gap-3">
        <form method="GET" action="{{ route('exam_planer') }}" class="d-flex align-items-center gap-2">
            @csrf
            <select class="form-select form-select-sm w-auto" name="class_id" onchange="this.form.submit()">
              <option>Select a Class</option>
              @foreach($class as $value)
              <option value="{{$value->id}}" {{ isset($classId) && $classId == $value->id ? 'selected' : '' }}>{{$value->classes}}</option>
             @endforeach
            </select>
          </form>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-3">
         
        <a href="{{ route('exam_planer_list') }}" class="btn btn-sm btn-primary-600">Clear Filter</a>
        </div>
      </div>
          <br>
           <thead>
                        <tr>
                           <th scope="col" class="text-center">Exam</th>
                          <th scope="col" class="text-center">Class</th>
                          <th scope="col" class="text-center">Start Date</th>
                          <th scope="col" class="text-center">End Date</th>
                          <th scope="col" class="text-center">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                      @foreach($exam_planer as $data)
                        @php
                          $class = \App\Models\StudentClass::where('id',$data->class)->first();
                       
                        @endphp
                        <tr>
                           <td class="text-center"><span class="text-md mb-0 fw-normal text-secondary-light">{{$data->exam_type}}</span></td>
                          <td >
                            <div class="text-center">
                                <span class="text-md mb-0 fw-normal text-secondary-light">{{$class->classes}}</span>
                              </div>
                            </div>
                          </td>
                          <td class="text-center"><span class="text-md mb-0 fw-normal text-secondary-light">{{$data->start_date}}</span></td>
                           <td class="text-center"><span class="text-md mb-0 fw-normal text-secondary-light">{{$data->end_date}}</span></td>
                          <td class="text-center"> 
                            <div class="d-flex align-items-center gap-10 justify-content-center">
                           
                              <a 
                                  href="{{route('exam_planer_view',$data->id)}}" type="button"
                                    class="w-40-px h-40-px bg-primary-light text-primary-600 rounded-circle d-inline-flex align-items-center justify-content-center"
                                >
                                    <iconify-icon icon="iconamoon:eye-light"></iconify-icon>
                                </a>
                                <a href="{{route('exam_planer_edit',$data->id)}}" type="button" class="bg-success-focus text-success-600 bg-hover-success-200 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                    <iconify-icon icon="lucide:edit" class="menu-icon"></iconify-icon>
                                </a>
                                <a href="{{route('exam_planer_delete',$data->id)}}" type="button" onclick="return confirm('Are you sure you want to Delete your ExamPlaner?');" class="bg-danger-focus bg-hover-danger-200 text-danger-600 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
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