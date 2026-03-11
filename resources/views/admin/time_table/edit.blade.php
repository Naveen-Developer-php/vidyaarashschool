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
  <h6 class="fw-semibold mb-0">Edit Time Table</h6>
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
                                
                            <form action="{{route('update_time_table',$time_table->id)}}" method="POST" enctype="multipart/form-data">
                            @csrf
                                <div class="row gy-3">
                                @php 
                  $class1 = \App\Models\StudentClass::where('id',$time_table->class)->first();
                  
                @endphp
 
              <div class="col-12">
                 
                                        <label for="depart" class="form-label fw-semibold text-primary-light text-sm mb-8">Select a Class<span class="text-danger-600">*</span> </label>
                                        <select class="form-control radius-8 form-select" name="class">
                                           
                                            @if($class1)
                                                  <option value="{{ $class1->id }}" selected>{{ $class1->classes }}</option>
                                              @else
                                                  <option value="" selected disabled>Subject a Class</option>
                                              @endif
                                                                                      <!-- Other class options -->
                                              @foreach($class as $value)
                                                  @if($class1 && $value->classes == $class1->classes)
                                                      @continue
                                                  @endif
                                                  <option value="{{ $value->id }}">{{ $value->classes }}</option>
                                              @endforeach
                                        </select>
                                        @error('class')
                                            <div class="text-danger">{{ $message }}</div>
                                          @enderror
                                     
                 
              </div>
              <div class="col-12">
                 
                                        <label for="depart" class="form-label fw-semibold text-primary-light text-sm mb-8">Select a Day<span class="text-danger-600">*</span> </label>
                                        <select class="form-control radius-8 form-select" id="depart" name="day">
                                           
                                           
                                            @if($time_table->day)
                                                  <option value="{{ $time_table->day }}" selected>{{ $time_table->day }}</option>
                                              @else
                                                  <option value="" selected disabled>Subject a Class</option>
                                              @endif
                                                                                      
                                              @php
        $examOptions = [
            'Monday',
            'Tuesday',
            'Wednesday',
            'Thursday',
            'Friday',
            'Saturday'
        ];
    @endphp
                                              @foreach($examOptions as $value)
                                                  @if($time_table && $value == $time_table->day)
                                                      @continue
                                                  @endif
                                                  <option value="{{ $value }}">{{ $value }}</option>
                                              @endforeach
                                        </select>
                                        @error('day')
                                            <div class="text-danger">{{ $message }}</div>
                                          @enderror
                 
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter Subject Name <span class="text-danger-600">*</span></label>  
                  <!--<input type="text" name="subject1" class="form-control" placeholder="Enter Subject Name" value="{{$time_table->subject1}}">-->
                   <select class="form-control radius-8 form-select" name="subject1" >
                     
                            @if($time_table)
                                                  <option value="{{ $time_table->subject1 }}" selected>{{ $time_table->subject1 }}</option>
                                              @else
                                                  <option value="" selected disabled>Subject</option>
                                              @endif
                                                                                      <!-- Other class options -->
                                              @foreach($subject as $value)
                                                  @if($time_table && $value->subject_name == $time_table->subject1)
                                                      @continue
                                                  @endif
                                                  <option value="{{ $value->subject_name }}">{{ $value->subject_name }}</option>
                                              @endforeach
                    </select>
                    @error('subject1')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Starting Time <span class="text-danger-600">*</span></label>  
                  <input type="text" class="form-control" placeholder="Enter Time" name="time1" id="time1" value="{{$time_table->time1}}">
                  @error('time1')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
              
               <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter Subject Name <span class="text-danger-600">*</span></label>  
                  <!--<input type="text" class="form-control" placeholder="Enter Subject Name" name="subject2" value="{{$time_table->subject2}}">-->
                   <select class="form-control radius-8 form-select" name="subject2" >
                     
                            @if($time_table)
                                                  <option value="{{ $time_table->subject2 }}" selected>{{ $time_table->subject2 }}</option>
                                              @else
                                                  <option value="" selected disabled>Subject</option>
                                              @endif
                                                                                      <!-- Other class options -->
                                              @foreach($subject as $value)
                                                  @if($time_table && $value->subject_name == $time_table->subject2)
                                                      @continue
                                                  @endif
                                                  <option value="{{ $value->subject_name }}">{{ $value->subject_name }}</option>
                                              @endforeach
                    </select>
                  @error('subject2')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Starting Time <span class="text-danger-600">*</span></label>  
                  <input type="text" class="form-control" placeholder="Enter Time" name="time2" id="time2" value="{{$time_table->time2}}">
                  @error('time2')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
               <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter Subject Name <span class="text-danger-600">*</span></label>  
                  <!--<input type="text" class="form-control" placeholder="Enter Subject Name" name="subject3" value="{{$time_table->subject3}}">-->
                   <select class="form-control radius-8 form-select" name="subject3" >
                     
                            @if($time_table)
                                                  <option value="{{ $time_table->subject3 }}" selected>{{ $time_table->subject3 }}</option>
                                              @else
                                                  <option value="" selected disabled>Subject</option>
                                              @endif
                                                                                      <!-- Other class options -->
                                              @foreach($subject as $value)
                                                  @if($time_table && $value->subject_name == $time_table->subject3)
                                                      @continue
                                                  @endif
                                                  <option value="{{ $value->subject_name }}">{{ $value->subject_name }}</option>
                                              @endforeach
                    </select>
                  @error('subject3')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Starting Time <span class="text-danger-600">*</span></label>  
                  <input type="text" class="form-control" placeholder="Enter Fees Due Amount" name="time3" id="time3" value="{{$time_table->time3}}">
                  @error('time3')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
               <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter Subject Name <span class="text-danger-600">*</span></label>  
                  <!--<input type="text" class="form-control" placeholder="Enter Subject Name" name="subject4" value="{{$time_table->subject4}}">-->
                   <select class="form-control radius-8 form-select" name="subject4" >
                     
                            @if($time_table)
                                                  <option value="{{ $time_table->subject4 }}" selected>{{ $time_table->subject4 }}</option>
                                              @else
                                                  <option value="" selected disabled>Subject</option>
                                              @endif
                                                                                      <!-- Other class options -->
                                              @foreach($subject as $value)
                                                  @if($time_table && $value->subject_name == $time_table->subject4)
                                                      @continue
                                                  @endif
                                                  <option value="{{ $value->subject_name }}">{{ $value->subject_name }}</option>
                                              @endforeach
                    </select>
                  @error('subject4')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Starting Time <span class="text-danger-600">*</span></label>  
                  <input type="text" class="form-control" placeholder="Enter Time" name="time4" id="time4" value="{{$time_table->time4}}">
                  @error('time4')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
               <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter Subject Name <span class="text-danger-600">*</span></label>  
                  <!--<input type="text" class="form-control" placeholder="Enter Subject Name" name="subject5" value="{{$time_table->subject5}}">-->
                   <select class="form-control radius-8 form-select" name="subject5" >
                     
                            @if($time_table)
                                                  <option value="{{ $time_table->subject5 }}" selected>{{ $time_table->subject5 }}</option>
                                              @else
                                                  <option value="" selected disabled>Subject</option>
                                              @endif
                                                                                      <!-- Other class options -->
                                              @foreach($subject as $value)
                                                  @if($time_table && $value->subject_name == $time_table->subject5)
                                                      @continue
                                                  @endif
                                                  <option value="{{ $value->subject_name }}">{{ $value->subject_name }}</option>
                                              @endforeach
                    </select>
                  @error('subject5')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Starting Time <span class="text-danger-600">*</span></label>  
                  <input type="text" class="form-control" placeholder="Enter Fees Due Amount" name="time5" id="time5" value="{{$time_table->time5}}">
                  @error('time5')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
               <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter Subject Name <span class="text-danger-600"></span></label>  
                  <!--<input type="text" class="form-control" placeholder="Enter Subject Name" name="subject6" value="{{$time_table->subject6}}">-->
                   <select class="form-control radius-8 form-select" name="subject6" >
                     
                            @if($time_table)
                                                  <option value="{{ $time_table->subject6 }}" selected>{{ $time_table->subject6 }}</option>
                                              @else
                                                  <option value="" selected disabled>Subject</option>
                                              @endif
                                                                                      <!-- Other class options -->
                                              @foreach($subject as $value)
                                                  @if($time_table && $value->subject_name == $time_table->subject6)
                                                      @continue
                                                  @endif
                                                  <option value="{{ $value->subject_name }}">{{ $value->subject_name }}</option>
                                              @endforeach
                    </select>
                  @error('subject6')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Starting Time <span class="text-danger-600"></span></label>  
                  <input type="text" class="form-control" placeholder="Enter Time" name="time6" id="time6" value="{{$time_table->time6}}">
                  @error('time6')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
               <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter Subject Name <span class="text-danger-600"></span></label>  
                  <!--<input type="text" class="form-control" placeholder="Enter Subject Name" name="subject7" value="{{$time_table->subject7}}">-->
                   <select class="form-control radius-8 form-select" name="subject7" >
                     
                            @if($time_table)
                                                  <option value="{{ $time_table->subject7 }}" selected>{{ $time_table->subject7 }}</option>
                                              @else
                                                  <option value="" selected disabled>Subject</option>
                                              @endif
                                                                                      <!-- Other class options -->
                                              @foreach($subject as $value)
                                                  @if($time_table && $value->subject_name == $time_table->subject7)
                                                      @continue
                                                  @endif
                                                  <option value="{{ $value->subject_name }}">{{ $value->subject_name }}</option>
                                              @endforeach
                    </select>
                  @error('subject7')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Starting Time <span class="text-danger-600"></span></label>  
                  <input type="text" class="form-control" placeholder="Enter Time" name="time7" id="time7" value="{{$time_table->time7}}">
                  @error('time7')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
              
              
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter Subject Name <span class="text-danger-600"></span></label>  
                  <!--<input type="text" class="form-control" placeholder="Enter Subject Name" name="subject7" value="{{$time_table->subject7}}">-->
                   <select class="form-control radius-8 form-select" name="subject8" >
                     
                            @if($time_table)
                                                  <option value="{{ $time_table->subject7 }}" selected>{{ $time_table->subject8 }}</option>
                                              @else
                                                  <option value="" selected disabled>Subject</option>
                                              @endif
                                                                                      <!-- Other class options -->
                                              @foreach($subject as $value)
                                                  @if($time_table && $value->subject_name == $time_table->subject8)
                                                      @continue
                                                  @endif
                                                  <option value="{{ $value->subject_name }}">{{ $value->subject_name }}</option>
                                              @endforeach
                    </select>
                  @error('subject8')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Starting Time <span class="text-danger-600"></span></label>  
                  <input type="text" class="form-control" placeholder="Enter Time" name="time8" id="time8" value="{{$time_table->time8}}">
                  @error('time8')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
              
              <div class="col-12">
                <button type="submit" class="btn btn-primary-600">Save Changes</button>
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
