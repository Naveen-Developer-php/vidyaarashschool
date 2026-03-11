<!-- meta tags and other links -->
<!DOCTYPE html>
<html lang="en" data-theme="light">
@include('admin.layouts.mainhead')
  <body>
  @include('admin.layouts.header')

<main class="dashboard-main">
@include('admin.layouts.navbar')

  <div class="dashboard-main-body">

   <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24" >
  <h6 class="fw-semibold mb-0">Attendance Maintanance List</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="{{route('dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Fees Details
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">Attendance Maintanance List</li>
  </ul>
</div>
    
    <div class="card basic-data-table">
      <div class="card-header">
        <h5 class="card-title mb-0">Attendance Maintanance List</h5>
      </div>
      <div class="card-body" id="invoice1">
      <form action="{{ route('search_attendance_details') }}" method="get">
      @csrf
        <table class="table bordered-table mb-0" id="dataTable" data-page-length='10'>
     
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <!-- Class Dropdown -->
            <div class="d-flex align-items-center gap-2">
                <label class="form-label fw-semibold text-primary-light text-sm mb-8">Class</label>
                <select name="class_id" class="form-select form-select-sm w-auto">
                    <option value="">Select a Class</option>
                    @foreach($class as $value)
                        <option value="{{ $value->id }}">{{ $value->classes }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Date Range -->
            <div class="d-flex align-items-center gap-2">
                <label class="form-label fw-semibold text-primary-light text-sm mb-8">From Date</label>
                <div class="icon-field">
                    <input type="date" name="from_date" class="form-control form-control-sm w-auto">
                </div>
                <label for="depart" class="form-label fw-semibold text-primary-light text-sm mb-8">To Date</label>
                <div class="icon-field">
                    <input type="date" name="to_date" class="form-control form-control-sm w-auto">
                </div>
            </div>

            <!-- Today and Yesterday Buttons -->
            <div class="d-flex align-items-center gap-2">
            <button type="submit" name="filter" value="yesterday" class="btn btn-outline-primary-600 radius-8 px-20 py-4 d-flex align-items-center gap-2">
                Yesterday
            </button>
            <button type="submit" name="filter" value="today" class="btn btn-outline-success-600 radius-8 px-20 py-4 d-flex align-items-center gap-2">
                Today
            </button>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-3">
            <button type="submit" class="btn btn-sm btn-primary-600">Search</button>
             <a href="{{route('clear_all_attendances',$request_class)}}" onclick="return confirm('Are you sure you want to Clear All your Attendance?');"><button type="button" class="btn btn-sm btn-danger radius-8 d-inline-flex align-items-center gap-1">Clear All Attentance</button></a>
        </div>
    </div>
</form>
      </div>
          <br>
       
           <thead >
                        <tr>
                            <th scope="col" class="text-center">Class</th>
                          <th scope="col" class="text-center">Student Name</th>
                          <th scope="col" class="text-center">Attendance Date</th>
                          <th scope="col" class="text-center">Attendance Status</th>
                          <th scope="col" >Update Attendance</th>
                          <th scope="col" class="text-center">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($attendance as $data)
                        @php 
                            $student = \App\Models\StudentDetails::where('id',$data->student_id)->first();
                            $class = \App\Models\StudentClass::where('id',$data->class)->first();
                        @endphp
                        <tr>
                         <td class="text-center">
                                <span class="text-md mb-0 fw-normal text-secondary-light">{{$class->classes}}</span>
                          </td>
                          <td class="text-center"><span class="text-md mb-0 fw-normal text-secondary-light">{{$student->name ?? ""}}</span></td>
                          <td class="text-center"><span class="text-md mb-0 fw-normal text-secondary-light">{{ \Carbon\Carbon::parse($data->attendance_date)->format('d-m-Y') ?? ""}}
</span></td>
                          <td class="text-center">
    <span class="text-md mb-0 fw-normal 
        {{ $data->status == 'true' ? 'text-success bg-light-success rounded p-2' : 'text-danger bg-light-danger rounded p-2' }}">
        {{ $data->status == 'true' ? 'Present' : 'Absent' }}
    </span>
</td>
  <td class="text-center">
                                <form action="{{ route('updateattendancestatus', $data->id) }}" method="POST" class="d-flex align-items-center gap-3">
                                    @csrf
                                    @method('PATCH')
                                    <div class="form-switch switch-primary">
                                        <input 
                                            class="form-check-input" 
                                            type="checkbox" 
                                            name="status" 
                                            value="true"
                                            {{ $data->status === 'true' ? 'checked' : '' }} 
                                            onchange="this.form.submit()"
                                        >
                                    </div>
                                </form>
                            </td>
 <td class="text-center"> 
                            <div class="d-flex align-items-center gap-10 justify-content-center">
                                 
                               
                                <a href="{{route('delete_attendance',$data->id)}}" onclick="return confirm('Are you sure you want to Delete your Attendance?');" type="button" class="bg-danger-focus bg-hover-danger-200 text-danger-600 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                    <iconify-icon icon="fluent:delete-24-regular" class="menu-icon"></iconify-icon>
                                </a>
                            </div>
                          </td>

                           
                        </tr>
                        
                       @endforeach
                      </tbody>
                          
        </table>
        <br>
         <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-danger radius-8 d-inline-flex align-items-center gap-1" onclick="printInvoice1(this)">
            <iconify-icon icon="basil:printer-outline" class="text-xl"></iconify-icon>
            Print
          </button>
          </div>
          
          </div>
        </div>
      </div>
    </div>
  </div>
 
   
        @include('admin.layouts.footer')
</main>
  
@include('admin.layouts.script')
<style>
    .bg-light-success {
    background-color: #d4edda; /* Light green */
    color: #155724; /* Dark green for text */
}

.bg-light-danger {
    background-color: #f8d7da; /* Light red */
    color: #721c24; /* Dark red for text */
}
</style>

</body>
</html>