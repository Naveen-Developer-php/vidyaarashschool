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
  <h6 class="fw-semibold mb-0">Add Time Table</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Time Table
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">Time Table</li>
  </ul>
</div>

        <div class="card h-100 p-0 radius-12">
            <div class="card-body p-24">
                <div class="row justify-content-center">
                    <div class="col-xxl-12 col-xl-12 col-lg-12">
                        <div class=" ">
                            <div class="card-body">
                                
                            <form action="{{route('create_time_table')}}" method="POST" enctype="multipart/form-data">
                            @csrf
                                <div class="row gy-3">
 
              <div class="col-12">
                 
                                        <label for="depart" class="form-label fw-semibold text-primary-light text-sm mb-8">Select a Class<span class="text-danger-600">*</span> </label>
                                        <select class="form-control radius-8 form-select" name="class" required>
                                            <option>Select a Class</option>
                                            @foreach($class as $value)
                                              <option value="{{$value->id}}">{{$value->classes}}</option>
                                            @endforeach
                                        </select>
                                        @error('class')
                                            <div class="text-danger">{{ $message }}</div>
                                          @enderror
                                     
                 
              </div>
              <div class="col-12">
                 
                                        <label for="depart" class="form-label fw-semibold text-primary-light text-sm mb-8">Select a Day<span class="text-danger-600">*</span> </label>
                                        <select class="form-control radius-8 form-select" id="depart" name="day" required>
                                            <option>Select a Day</option>
                                            <option value="Monday">Monday</option>
                                            <option value="Tuesday">Tuesday</option>
                                            <option value="Wednesday">Wednesday</option>
                                            <option value="Thursday">Thursday</option>
                                            <option value="Friday">Friday</option>
                                            <option value="Saturday">Saturday</option>
                                        </select>
                                        @error('day')
                                            <div class="text-danger">{{ $message }}</div>
                                          @enderror
                 
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter Subject Name <span class="text-danger-600">*</span></label>  
                  <!--<input type="text" name="subject1" class="form-control" placeholder="Enter Subject Name" value="{{old('subject1')}}" required>-->
                    <select class="form-control radius-8 form-select" name="subject1" required>
                        <option value="">Select a Subject</option>
                            @foreach($subject as $value)
                                <option value="{{$value->subject_name}}">{{$value->subject_name}}</option>
                            @endforeach
                    </select>
                    @error('subject1')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Starting Time <span class="text-danger-600">*</span></label>  
                  <input type="text" class="form-control" placeholder="Enter Time" name="time1" id="time1" value="{{old('time1')}}" required>
                  @error('time1')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
              
               <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter Subject Name <span class="text-danger-600">*</span></label>  
                  <!--<input type="text" class="form-control" placeholder="Enter Subject Name" name="subject2" value="{{old('subject2')}}" required>-->
                   <select class="form-control radius-8 form-select" name="subject2" required>
                        <option value="">Select a Subject</option>
                            @foreach($subject as $value)
                                <option value="{{$value->subject_name}}">{{$value->subject_name}}</option>
                            @endforeach
                    </select>
                  @error('subject2')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Starting Time <span class="text-danger-600">*</span></label>  
                  <input type="text" class="form-control" placeholder="Enter Time" name="time2" id="time2" value="{{old('time2')}}" required>
                  @error('time2')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
               <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter Subject Name <span class="text-danger-600">*</span></label>  
                  <!--<input type="text" class="form-control" placeholder="Enter Subject Name" name="subject3" value="{{old('subject3')}}" required>-->
                   <select class="form-control radius-8 form-select" name="subject3" required>
                        <option value="">Select a Subject</option>
                            @foreach($subject as $value)
                                <option value="{{$value->subject_name}}">{{$value->subject_name}}</option>
                            @endforeach
                    </select>
                  @error('subject3')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Starting Time <span class="text-danger-600">*</span></label>  
                  <input type="text" class="form-control" placeholder="Enter Time" name="time3" id="time3" value="{{old('time3')}}" required>
                  @error('time3')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
               <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter Subject Name <span class="text-danger-600">*</span></label>  
                  <!--<input type="text" class="form-control" placeholder="Enter Subject Name" name="subject4" value="{{old('subject4')}}" required>-->
                   <select class="form-control radius-8 form-select" name="subject4" required>
                        <option value="">Select a Subject</option>
                            @foreach($subject as $value)
                                <option value="{{$value->subject_name}}">{{$value->subject_name}}</option>
                            @endforeach
                    </select>
                  @error('subject4')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Starting Time <span class="text-danger-600">*</span></label>  
                  <input type="text" class="form-control" placeholder="Enter Time" name="time4" id="time4" value="{{old('time4')}}" required>
                  @error('time4')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
               <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter Subject Name <span class="text-danger-600">*</span></label>  
                  <!--<input type="text" class="form-control" placeholder="Enter Subject Name" name="subject5" value="{{old('subject5')}}" required>-->
                   <select class="form-control radius-8 form-select" name="subject5" required>
                        <option value="">Select a Subject</option>
                            @foreach($subject as $value)
                                <option value="{{$value->subject_name}}">{{$value->subject_name}}</option>
                            @endforeach
                    </select>
                  @error('subject5')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Starting Time <span class="text-danger-600">*</span></label>  
                  <input type="text" class="form-control" placeholder="Enter Time" name="time5" id="time5" value="{{old('time5')}}" required>
                  @error('time5')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
               <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter Subject Name <span class="text-danger-600"></span></label>  
                  <!--<input type="text" class="form-control" placeholder="Enter Subject Name" name="subject6" value="{{old('subject6')}}" required>-->
                   <select class="form-control radius-8 form-select" name="subject6" >
                        <option value="">Select a Subject</option>
                            @foreach($subject as $value)
                                <option value="{{$value->subject_name}}">{{$value->subject_name}}</option>
                            @endforeach
                    </select>
                  @error('subject6')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Starting Time <span class="text-danger-600"></span></label>  
                  <input type="text" class="form-control" placeholder="Enter Time" name="time6" id="time6" value="{{old('time6')}}" >
                  @error('time6')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
               <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter Subject Name <span class="text-danger-600"></span></label>  
                  <!--<input type="text" class="form-control" placeholder="Enter Subject Name" name="subject7" value="{{old('subject7')}}" required>-->
                   <select class="form-control radius-8 form-select" name="subject7" >
                        <option value="">Select a Subject</option>
                            @foreach($subject as $value)
                                <option value="{{$value->subject_name}}">{{$value->subject_name}}</option>
                            @endforeach
                    </select>
                  @error('subject7')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Starting Time <span class="text-danger-600"></span></label>  
                  <input type="text" class="form-control" placeholder="Enter Time" name="time7" id="time7" value="{{old('time7')}}" >
                  @error('time7')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
              
              
               <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter Subject Name <span class="text-danger-600"></span></label>  
                  <!--<input type="text" class="form-control" placeholder="Enter Subject Name" name="subject7" value="{{old('subject7')}}" required>-->
                   <select class="form-control radius-8 form-select" name="subject8" >
                        <option value="">Select a Subject</option>
                            @foreach($subject as $value)
                                <option value="{{$value->subject_name}}">{{$value->subject_name}}</option>
                            @endforeach
                    </select>
                  @error('subject8')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Starting Time <span class="text-danger-600"></span></label>  
                  <input type="text" class="form-control" placeholder="Enter Time" name="time8" id="time8" value="{{old('time8')}}">
                  @error('time8')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
              
              <div class="col-12">
                <button type="submit" class="btn btn-primary-600">Add</button>
              </div>
            </div>
</form>          
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
  
    @include('admin.layouts.footer')
  </main>
  
  @include('admin.layouts.script')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
  // Loop through numbers 1 to 7 for dynamic Flatpickr initialization
  for (let i = 1; i <= 8; i++) {
    const startId = `#time${i}`; // Correct interpolation of the variable i

    // Initialize Flatpickr for each "start" time input
    flatpickr(startId, {
      enableTime: true,
      noCalendar: true,
      dateFormat: "h:i K", // Format e.g., 12:00 PM
      time_24hr: false,    // Set to true for 24-hour format
      minTime: "01:00",    // Minimum time
      maxTime: "23:59",    // Maximum time
    });
  }
</script>
</body>
</html>
