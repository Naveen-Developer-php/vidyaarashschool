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
  <h6 class="fw-semibold mb-0">Student List</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="{{route('dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Student List
      </a>
    </li>
    <li></li>
   
  </ul>
</div>
    
    <div class="card basic-data-table">
       <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
     
     
      <div class="card-header">
        
      <form method="GET" action="{{ route('filter_class') }}" class="d-flex align-items-center gap-2">
            @csrf
            <select class="form-select form-select-sm w-auto" name="class_id" onchange="this.form.submit()">
              <option>Select a Class</option>
              @foreach($class as $value)
              <option value="{{$value->id}}" {{ isset($classId) && $classId == $value->id ? 'selected' : '' }}>{{$value->classes}}</option>
             @endforeach
            </select>
            <a href="{{ route('preview_class') }}" class="btn btn-sm btn-primary-600"><i class="ri-add-line"></i>Clear Filter</a>
            
            <p class="text-center">Class Name : {{$class_name}} STD</p>
          </form>
         
      </div>
</div>

    

      <div class="card-body">
          <!-- Class Selection Dropdown and Button for Submission -->
<form action="{{ route('promote_student_class') }}" method="POST">
    @csrf
    @method('PATCH')
          <div class="d-flex justify-content-between align-items-center mb-3">
     <!--Class Selection Dropdown -->
    <div>
        <label for="classSelect" class="me-2">Promoted Classes:</label>
        <select name="class_id" id="classSelect" class="form-select" style="width: 200px;" required>
            <option value="" selected disabled>Promoted Classes</option>
              @foreach($class as $value)
              <option value="{{$value->id}}">{{$value->classes}}</option>
             @endforeach
        </select>
    </div>

     <!--Move All Button -->
    <!--<a onclick="return confirm('Are you sure you want to Promote {{$class_name}} to Selected Class');"><button type="submit" class="btn btn-primary">-->
    <!--    Promote Student Class-->
    <!--</button></a>-->
    <a id="promoteButton" href="#" onclick="return confirmPromotion();">
    <button type="submit" class="btn btn-primary">
        Promote Student Class
    </button>
</a>
 

</div>

        <table class="table bordered-table mb-0" id="dataTable" data-page-length='10'>
           <thead>
                        <tr>
                          <th scope="col" class="text-center">
                    <input class="form-check-input student-checkbox" type="checkbox" id="selectAll" onclick="toggleSelectAll(this)">
                </th>
                           <th scope="col" class="text-center">Admission Number</th>
                          <th scope="col" class="text-center">Student Name</th>
                           <th scope="col" class="text-center">Mobile Number</th>
                          <th scope="col" class="text-center">Fees Details</th>
                          <th scope="col" class="text-center">Login</th>
                          <th scope="col" class="text-center">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($student_list as $data)
                        <tr>
                              <td class="text-center">
                    <input type="checkbox" class="form-check-input student-checkbox" name="student_ids[]" value="{{ $data->id }}">
                </td>
                              <td class="text-center">
                              {{$data->register_number}}
                            </td>
                           <td class="text-center"><span class="text-md mb-0 fw-normal text-secondary-light">{{$data->name}}</span></td>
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
                         <td>
    <div class="form-switch switch-primary">
        <input 
            class="form-check-input login-status-checkbox"
            type="checkbox" 
            data-id="{{ $data->id }}" 
            {{ $data->login_status === 'true' ? 'checked' : '' }}
        >
    </div>
</td>
                          <td class="text-center"> 
                            <div class="d-flex align-items-center gap-10 justify-content-center">
                                 <a href="{{route('student_view',$data->id)}}" type="button" class="bg-warning-focus   fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                    <iconify-icon icon="mingcute:user-follow-fill" class="menu-icon"></iconify-icon>
                                </a>
                                <a href="{{route('student_edit',$data->id)}}" type="button" class="bg-success-focus text-success-600 bg-hover-success-200 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                    <iconify-icon icon="lucide:edit" class="menu-icon"></iconify-icon>
                                </a>
                                <!--<a href="{{route('student_delete',$data->id)}}" type="button" onclick="return confirm('Are you sure you want to Delete your Student Details?');" class="bg-danger-focus bg-hover-danger-200 text-danger-600 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> -->
                                <!--    <iconify-icon icon="fluent:delete-24-regular" class="menu-icon"></iconify-icon>-->
                                <!--</a>-->
<!--                                <a href="javascript:void(0);" -->
<!--   onclick="showDeletePopup({{ $data->id }});" -->
<!--   class="bg-danger-focus bg-hover-danger-200 text-danger-600 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle">-->
<!--    <iconify-icon icon="fluent:delete-24-regular" class="menu-icon"></iconify-icon>-->
<!--</a>-->

<!-- Custom Delete Popup Modal -->
<!--<div id="deletePopup" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">-->
<!--    <div style="background: #fff; width: 400px; margin: 15% auto; padding: 20px; border-radius: 8px; text-align: center;">-->
<!--        <p>Are you sure you want to delete?</p>-->
<!--        <button onclick="deletePermanently()" style="background-color: red; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-bottom: 15px;">-->
<!--            Delete Permanently-->
<!--        </button>-->
<!--        <br>-->
<!--        <button onclick="deleteTemporarily()" style="background-color: orange; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-bottom: 15px;">-->
<!--            Delete Temporarily-->
<!--        </button>-->
<!--        <br>-->
<!--        <button onclick="closePopup()" style="background-color: gray; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">-->
<!--            Cancel-->
<!--        </button>-->
<!--    </div>-->
<!--</div>-->

<a href="javascript:void(0);" onclick="openDeleteModal({{ $data->id }})" class="bg-danger-focus bg-hover-danger-200 text-danger-600 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
    <iconify-icon icon="fluent:delete-24-regular" class="menu-icon"></iconify-icon>
</a>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Deletion</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this student?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="{{route('student_delete_temporarily',$data->id)}}" id="tempDeleteBtn" class="btn btn-warning">Delete Temporarily</a>
                <a href="{{route('student_delete',$data->id)}}" id="permDeleteBtn" class="btn btn-danger">Delete Permanently</a>
            </div>
        </div>
    </div>
</div>





                            </div>
                          </td>
                        </tr>
                        @endforeach
                      </tbody>
        </table>
        </form>
      </div>
    </div>
  </div>

  @include('admin.layouts.footer')

</main>
@include('admin.layouts.script')
<script>
       function toggleSelectAll(selectAllCheckbox) {
    const checkboxes = document.querySelectorAll('.student-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAllCheckbox.checked;
    });
}
</script>

<!--<script>-->
<!--    function showDeletePopup(studentId) {-->
        <!--// Show the popup-->
<!--        document.getElementById('deletePopup').style.display = 'block';-->

        <!--// Set student ID for further processing-->
<!--        window.selectedStudentId = studentId;-->
<!--    }-->

<!--    function closePopup() {-->
        <!--// Close the popup-->
<!--        document.getElementById('deletePopup').style.display = 'none';-->
<!--    }-->

   
<!--    function deletePermanently() {-->
        <!--// Redirect to the "Delete Permanently" route-->
<!--        window.location.href = "{{ route('student_delete', ':id') }}".replace(':id', window.selectedStudentId);-->
<!--    }-->

<!--    function deleteTemporarily() {-->
        <!--// Redirect to the "Delete Temporarily" route-->
<!--        window.location.href = "{{ route('student_delete_temporarily', ':id') }}".replace(':id', window.selectedStudentId);-->
<!--    }-->
<!--</script>-->


<script>
    function openDeleteModal(studentId) {
        // Update the delete links dynamically
        document.getElementById("tempDeleteBtn").href = "{{ route('student_delete_temporarily', '') }}/" + studentId;
        document.getElementById("permDeleteBtn").href = "{{ route('student_delete', '') }}/" + studentId;

        // Show the modal
        var deleteModal = new bootstrap.Modal(document.getElementById("deleteModal"));
        deleteModal.show();
    }
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkboxes = document.querySelectorAll('.login-status-checkbox');

        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function () {
                const studentId = this.dataset.id;
                const loginStatus = this.checked ? 'true' : 'false';

                // Display confirmation dialog
                const confirmChange = confirm(
                    `Are you sure you want to change the login status to ${loginStatus === 'true' ? 'Yes' : 'No'}?`
                );

                if (!confirmChange) {
                    // Revert checkbox if user cancels
                    this.checked = !this.checked;
                    return;
                }

                // Make an AJAX request to update the login status
                fetch("{{ route('updateloginStatus') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        id: studentId,
                        login_status: loginStatus
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert("Login status updated successfully!");
                    } else {
                        alert("Failed to update login status.");
                        this.checked = !this.checked; // Revert checkbox if update failed
                    }
                })
                .catch(error => {
                    console.error("Error updating login status:", error);
                    alert("An error occurred. Please try again.");
                    this.checked = !this.checked; // Revert checkbox if there's an error
                });
            });
        });
    });
</script>


<script>
    function confirmPromotion() {
        var classSelect = document.getElementById('classSelect');
        var selectedClass = classSelect.options[classSelect.selectedIndex].text;

        // If no class is selected, alert the user
        if (!selectedClass) {
            alert('Please select a class to promote.');
            return false;
        }

        // Ask the confirmation with the selected class name
        return confirm('{{$class_name}} Std Are you sure you want to promote to ' + selectedClass + ' Std?');
    }
</script>


</body>
</html>