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
  <h6 class="fw-semibold mb-0">Old Student List</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="{{route('dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Old Student List
      </a>
    </li>
    <li></li>
   
  </ul>
</div>
    
    <div class="card basic-data-table">


    

      <div class="card-body">
        <table class="table bordered-table mb-0" id="dataTable" data-page-length='10'>
           <thead>
                        <tr>
                         
                           <th scope="col" class="text-center">Admission Number</th>
                          <th scope="col" class="text-center">Student Name</th>
                          <th scope="col" class="text-center">Class Name</th>
                           <th scope="col" class="text-center">Mobile Number</th>
                          <th scope="col" class="text-center">Fees Details</th>
                         
                          <th scope="col" class="text-center">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($student_list as $data)
                            @php
                                $student_class = \App\Models\StudentClass::where('id',$data->standard)->first();
                                $class_name = $student_class->classes;
                            @endphp
                        <tr>
                              <td class="text-center">
                              {{$data->register_number}}
                            </td>
                           <td class="text-center"><span class="text-md mb-0 fw-normal text-secondary-light">{{$data->name}}</span></td>
                           <td class="text-center"><span class="text-md mb-0 fw-normal text-secondary-light">{{$class_name}}</span></td>
                          <td>
                            <div class="text-center">
                               
                                <span class="text-md mb-0 fw-normal text-secondary-light">{{$data->mobile_no}}</span>
                              </div>
                            </div>
                          </td>
                           
                          <td class="text-center"> 
                             
                           <div class="d-flex align-items-center gap-10 justify-content-center">
                                 
                               <a href="{{route('student_details',$data->id)}}" class="w-40-px h-40-px bg-primary-light text-primary-600 rounded-circle d-inline-flex align-items-center justify-content-center">
                  <iconify-icon icon="iconamoon:eye-light"></iconify-icon>
                </a>
                                 
                            </div>

                          </td>
                         
                          <td class="text-center"> 
                            <div class="d-flex align-items-center gap-10 justify-content-center">
                                
                                <a href="{{route('student_delete',$data->id)}}" type="button" onclick="return confirm('Are you sure you want to Delete your Student Details?');" class="bg-danger-focus bg-hover-danger-200 text-danger-600 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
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
<script>
    function showDeletePopup(studentId) {
        // Show the popup
        document.getElementById('deletePopup').style.display = 'block';

        // Set student ID for further processing
        window.selectedStudentId = studentId;
    }

    function closePopup() {
        // Close the popup
        document.getElementById('deletePopup').style.display = 'none';
    }

    function deletePermanently() {
        // Redirect to the "Delete Permanently" route
        window.location.href = `{{ url('student_delete') }}/${window.selectedStudentId}`;
    }

    function deleteTemporarily() {
        // Redirect to the "Delete Temporarily" route
        window.location.href = `{{ url('student_delete_temporarily') }}/${window.selectedStudentId}`;
    }
</script>
</body>
</html>