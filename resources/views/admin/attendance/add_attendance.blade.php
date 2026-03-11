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
  <h6 class="fw-semibold mb-0">Student Attendance</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Attendance
      </a>
    </li>
    <li></li>
   
  </ul>
</div>
    
    <div class="card basic-data-table">
       <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
     
         
      </div>
      <div class="card-header">
        
       <div class="d-flex align-items-center gap-2">
            
            <form method="GET" action="{{ route('filter_student') }}" class="d-flex align-items-center gap-2">
            @csrf
            <select class="form-select form-select-sm w-auto" name="class_id" onchange="this.form.submit()">
              <option>Select a Class</option>
              @foreach($class as $value)
              <option value="{{$value->id}}" {{ isset($classId) && $classId == $value->id ? 'selected' : '' }}>{{$value->classes}}</option>
             @endforeach
            </select>
            <a href="{{ route('preview_attendance') }}" class="btn btn-sm btn-primary-600">Clear Filter</a>
            <p style="margin-top: 10px;">Class Name : {{$class_name}} STD</p>
          </form>
           
          </div>
      </div>

    <div class="card-body">
    <form action="{{ route('save_attendance') }}" method="POST">
    @csrf
   <label for="depart" class="form-label fw-semibold text-primary-light text-sm mb-8" style="margin-left:0%;">Date</label>

    <div class="d-flex align-items-center mb-3">
        <div class="icon-field flex-grow-1">
            <input type="date" name="attendance_date" class="form-control form-control-sm w-auto" placeholder="Search" required id="attendance_date">
        </div>
    
        <div class="form-group ms-3">
            <button type="button" class="btn btn-sm btn-success" id="markAllPresent">Mark All Present</button>
            <button type="button" class="btn btn-sm btn-danger" id="markAllAbsent">Mark All Absent</button>
        </div>
    </div>

    <br>
    <table class="table bordered-table mb-0" id="dataTable" data-page-length='10'>
        <thead>
            <tr>
                <th scope="col">
                    <div class="form-check style-check d-flex align-items-center">
                        <!-- <input class="form-check-input" type="checkbox" id="checkAll"> -->
                    </div>
                </th>
                <th scope="col">Student Name</th>
                <th scope="col">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($student_list as $data)
            @php 
            $class = \App\Models\StudentClass::where('id', $data->standard)->first();
            @endphp
            <tr>
                <td>
                    <div class="form-check style-check d-flex align-items-center">
                        <!-- Checkbox for attendance status (checked/unchecked will be handled by the buttons) -->
                        <input class="form-check-input student-checkbox" type="checkbox" 
                            name="students[{{ $data->id }}][status]" value="true" data-student-id="{{ $data->id }}">
                    </div>
                </td>

                <!-- Hidden field for class -->
                <input type="hidden" name="students[{{ $data->id }}][class]" value="{{ $class->id }}">

                <td>
                    <div class="d-flex align-items-center">
                        <h6 class="text-md mb-0 fw-medium flex-grow-1">{{ $data->name }}</h6>
                    </div>
                </td>
                <td>
                    <!-- Display status as Present or Absent -->
                    <span class="status-text">Absent</span> <!-- Default to Absent, will be updated by JS -->
                    <!-- Hidden input for false status -->
                    <input type="hidden" name="students[{{ $data->id }}][id]" value="{{ $data->id }}">
                    <input type="hidden" name="students[{{ $data->id }}][status]" value="false" class="student-status">
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <br>
    <button type="submit" class="btn btn-sm btn-primary-600">Save Attendance</button>
</form>

       
      </div>
      </div>
    </div>
  </div>

  @include('admin.layouts.footer')
</main>
  
@include('admin.layouts.script')
<script>
// Handle "Mark All Present" button
document.getElementById('markAllPresent').addEventListener('click', function() {
    const checkboxes = document.querySelectorAll('.student-checkbox');
    const statusInputs = document.querySelectorAll('.student-status');
    const statusTexts = document.querySelectorAll('.status-text');
    checkboxes.forEach((checkbox, index) => {
        checkbox.checked = true;  // Mark as present
        statusInputs[index].value = 'true';  // Set status as present
        statusTexts[index].textContent = 'Present';  // Update status text to Present
    });
});

// Handle "Mark All Absent" button
document.getElementById('markAllAbsent').addEventListener('click', function() {
    const checkboxes = document.querySelectorAll('.student-checkbox');
    const statusInputs = document.querySelectorAll('.student-status');
    const statusTexts = document.querySelectorAll('.status-text');
    checkboxes.forEach((checkbox, index) => {
        checkbox.checked = false;  // Mark as absent
        statusInputs[index].value = 'false';  // Set status as absent
        statusTexts[index].textContent = 'Absent';  // Update status text to Absent
    });
});

// Handle individual student checkboxes to update status
document.querySelectorAll('.student-checkbox').forEach((checkbox, index) => {
    checkbox.addEventListener('change', function() {
        // Find the hidden status input and status text corresponding to this checkbox
        const statusInput = this.closest('tr').querySelector('.student-status');
        const statusText = this.closest('tr').querySelector('.status-text');
        statusInput.value = this.checked ? 'true' : 'false';  // Update the status accordingly
        statusText.textContent = this.checked ? 'Present' : 'Absent';  // Update the text
    });
});
</script>
<script>
    // Get today's date in YYYY-MM-DD format
    const today = new Date().toISOString().split('T')[0];
    // Set the max attribute to today's date
    document.getElementById('attendance_date').setAttribute('max', today);
</script>

</body>
</html>