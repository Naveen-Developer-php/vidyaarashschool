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
  <h6 class="fw-semibold mb-0">Add Exam Planner</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Exam Planner
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">Add Exam Planner</li>
  </ul>
</div>

        <div class="card h-100 p-0 radius-12">
            <div class="card-body p-24">
                <div class="row justify-content-center">
                    <div class="col-xxl-12 col-xl-12 col-lg-12">
                        <div class=" ">
                            <div class="card-body">
                                
                            <form action="{{route('create_exam_planer')}}" method="POST" enctype="multipart/form-data">
                            @csrf
                                <div class="row gy-3">
                                 
              
              <div class="col-4">
                 
                                        <label for="depart" class="form-label fw-semibold text-primary-light text-sm mb-8">Select a Class<span class="text-danger-600">*</span> </label>
                                        <select id="classSelect" class="form-control radius-8 form-select" name="class" >
                                            <option>Select a Class</option>
                                            @foreach($class as $value)
                                              <option value="{{$value->id}}">{{$value->classes}}</option>
                                            @endforeach
                                        </select>
                                        @error('class')
                                            <div class="text-danger">{{ $message }}</div>
                                          @enderror
                 
              </div>
              <div class="col-4">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Start Date<span class="text-danger-600">*</span></label>  
                  <input type="text" id="startDate" name="start_date" class="form-control" value="{{ $start_date }}" readonly>
                 
              </div>
               <div class="col-4">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">End Date<span class="text-danger-600">*</span></label>  
                  <input type="text" id="endDate" name="end_date" class="form-control" value="{{ $end_date }}" readonly>
                 
              </div>
              <div class="col-12">
                 
                                        <label for="depart" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Type<span class="text-danger-600">*</span> </label>
                                        <select class="form-control radius-8 form-select" name="exam_type" >
                                            <option>Periodic Assessment-I</option>
                                            <option>Periodic Assessment-II</option>
                                            <option>Periodic Assessment-III</option>
                                            <option>Periodic Assessment-IV</option>
                                            <option>Summative Assessment-I</option>
                                            <option>Summative Assessment-II</option>
                                        </select>
                                        @error('exam_type')
                                            <div class="text-danger">{{ $message }}</div>
                                          @enderror
                 
              </div>
                <!-- Add space -->
                <div style="margin: 10px 0;"></div>

                <!-- Add a heading -->
                <div class="col-12">
                    <h6 class="fw-bold text-primary" style="color: black !important;">Subject Part1</h6>
                </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Subject Name<span class="text-danger-600">*</span></label>  
                  <!-- <input type="text" name="subject1" class="form-control" placeholder="Enter Subject Name" value="{{old('subject1')}}" > -->
                   <select class="form-control radius-8 form-select" name="subject1" >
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
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Date<span class="text-danger-600">*</span></label>  
                  <input type="date" name="subject1_exam_date" class="form-control" placeholder="Enter Exam Date" min="{{ now()->toDateString() }}" value="{{old('subject1_exam_date')}}" >
                  @error('subject1_exam_date')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Starting Time<span class="text-danger-600">*</span></label>  
                  <input type="text" name="subject1_start_time"  id="subject1_start_time" class="form-control" value="{{old('subject1_start_time')}}" >
                  @error('subject1_start_time')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Ending Time<span class="text-danger-600">*</span></label>  
                  <input type="text" name="subject1_end_time" id="subject1_end_time" class="form-control" value="{{old('subject1_end_time')}}" >
                  @error('subject1_end_time')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
             
                <div class="col-12">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Syallbus <span class="text-danger-600">*</span></label>  
                  <textarea name="subject1_syallbus" class="form-control" rows="4" cols="50" placeholder="Enter a Syallbus..." >{{old('subject1_syallbus')}}</textarea>
                  @error('subject1_syallbus')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>

                <!-- Add space -->
                <div style="margin: 10px 0;"></div>

                <!-- Add a heading -->
                <div class="col-12">
                    <h6 class="fw-bold text-primary" style="color: black !important;">Subject Part2</h6>
                </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Subject Name<span class="text-danger-600">*</span></label>  
                <select class="form-control radius-8 form-select" name="subject2" >
                        <optio value="">Select a Subject</option>
                            @foreach($subject as $value)
                                <option value="{{$value->subject_name}}">{{$value->subject_name}}</option>
                            @endforeach
                    </select>
                  @error('subject2')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
               <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Date<span class="text-danger-600">*</span></label>  
                  <input type="date" name="subject2_exam_date" class="form-control" placeholder="Enter Exam Date" min="{{ now()->toDateString() }}" value="{{old('subject2_exam_date')}}" >
                  @error('subject2_exam_date')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Starting Time<span class="text-danger-600">*</span></label>  
                  <input type="text" name="subject2_start_time" id="subject2_start_time" class="form-control" value="{{old('subject2_start_time')}}" >
                  @error('subject2_start_time')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Ending Time<span class="text-danger-600">*</span></label>  
                  <input type="text" name="subject2_end_time" id="subject2_end_time" class="form-control" value="{{old('subject2_end_time')}}" >
                  @error('subject2_end_time')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
             
                <div class="col-12">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Syallbus <span class="text-danger-600">*</span></label>  
                  <textarea name="subject2_syallbus" class="form-control" rows="4" cols="50" placeholder="Enter a Syallbus..." >{{old('subject2_syallbus')}}</textarea>
                  @error('subject2_syallbus')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>

               <!-- Add space -->
               <div style="margin: 10px 0;"></div>

                <!-- Add a heading -->
                <div class="col-12">
                    <h6 class="fw-bold text-primary" style="color: black !important;">Subject Part3</h6>
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Subject Name<span class="text-danger-600">*</span></label>  
                <select class="form-control radius-8 form-select" name="subject3" >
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
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Date<span class="text-danger-600">*</span></label>  
                <input type="date" name="subject3_exam_date" class="form-control" placeholder="Enter Exam Date" min="{{ now()->toDateString() }}" value="{{old('subject3_exam_date')}}" >
                @error('subject3_exam_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Starting Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject3_start_time" id="subject3_start_time" class="form-control" value="{{old('subject3_start_time')}}" >
                @error('subject3_start_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Ending Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject3_end_time" id="subject3_end_time" class="form-control" value="{{old('subject3_end_time')}}" >
                @error('subject3_end_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>

                <div class="col-12">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Syallbus <span class="text-danger-600">*</span></label>  
                <textarea name="subject3_syallbus" class="form-control" rows="4" cols="50" placeholder="Enter a Syallbus..." >{{old('subject3_syallbus')}}</textarea>
                @error('subject3_syallbus')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
           

                               <!-- Add space -->
               <div style="margin: 10px 0;"></div>

                <!-- Add a heading -->
                <div class="col-12">
                    <h6 class="fw-bold text-primary" style="color: black !important;">Subject Part4</h6>
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Subject Name<span class="text-danger-600">*</span></label>  
                <select class="form-control radius-8 form-select" name="subject4" >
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
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Date<span class="text-danger-600">*</span></label>  
                <input type="date" name="subject4_exam_date" class="form-control" placeholder="Enter Exam Date" min="{{ now()->toDateString() }}" value="{{old('subject4_exam_date')}}" >
                @error('subject4_exam_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Starting Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject4_start_time" id="subject4_start_time" class="form-control" value="{{old('subject4_start_time')}}" >
                @error('subject4_start_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Ending Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject4_end_time"  id="subject4_end_time"class="form-control" value="{{old('subject4_end_time')}}" >
                @error('subject4_end_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>

                <div class="col-12">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Syallbus <span class="text-danger-600">*</span></label>  
                <textarea name="subject4_syallbus" class="form-control" rows="4" cols="50" placeholder="Enter a Syallbus..." >{{old('subject4_syallbus')}}</textarea>
                @error('subject4_syallbus')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>


               <!-- Add space -->
               <div style="margin: 10px 0;"></div>

                <!-- Add a heading -->
                <div class="col-12">
                    <h6 class="fw-bold text-primary" style="color: black !important;">Subject Part5</h6>
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Subject Name<span class="text-danger-600">*</span></label>  
                <select class="form-control radius-8 form-select" name="subject5" >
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
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Date<span class="text-danger-600">*</span></label>  
                <input type="date" name="subject5_exam_date" class="form-control" placeholder="Enter Exam Date" min="{{ now()->toDateString() }}" value="{{old('subject5_exam_date')}}" >
                @error('subject5_exam_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Starting Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject5_start_time" id="subject5_start_time" class="form-control" value="{{old('subject5_start_time')}}" >
                @error('subject5_start_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Ending Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject5_end_time" id="subject5_end_time" class="form-control" value="{{old('subject5_end_time')}}" >
                @error('subject5_end_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>

                <div class="col-12">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Syallbus <span class="text-danger-600">*</span></label>  
                <textarea name="subject5_syallbus" class="form-control" rows="4" cols="50" placeholder="Enter a Syallbus..." >{{old('subject5_syallbus')}}</textarea>
                @error('subject5_syallbus')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>

                <!-- Add space -->
               <div style="margin: 10px 0;"></div>

                <!-- Add a heading -->
                <div class="col-12">
                    <h6 class="fw-bold text-primary" style="color: black !important;">Subject Part6</h6>
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Subject Name<span class="text-danger-600">*</span></label>  
                <select class="form-control radius-8 form-select" name="subject6">
                        <option  value="">Select a Subject</option>
                            @foreach($subject as $value)
                                <option value="{{$value->subject_name}}">{{$value->subject_name}}</option>
                            @endforeach
                    </select>
                @error('subject6')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Date<span class="text-danger-600">*</span></label>  
                <input type="date" name="subject6_exam_date" class="form-control" placeholder="Enter Exam Date" min="{{ now()->toDateString() }}" value="{{old('subject6_exam_date')}}">
                @error('subject6_exam_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Starting Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject6_start_time" id="subject6_start_time" class="form-control" value="{{old('subject6_start_time')}}">
                @error('subject6_start_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Ending Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject6_end_time" id="subject6_end_time" class="form-control" value="{{old('subject6_end_time')}}">
                @error('subject6_end_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>

                <div class="col-12">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Syallbus <span class="text-danger-600">*</span></label>  
                <textarea name="subject6_syallbus" class="form-control" rows="4" cols="50" placeholder="Enter a Syallbus...">{{old('subject6_syallbus')}}</textarea>
                @error('subject6_syallbus')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>

                <!-- Add space -->
               <div style="margin: 10px 0;"></div>

                <!-- Add a heading -->
                <div class="col-12">
                    <h6 class="fw-bold text-primary" style="color: black !important;">Subject Part7</h6>
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Subject Name<span class="text-danger-600">*</span></label>  
                <select class="form-control radius-8 form-select" name="subject7">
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
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Date<span class="text-danger-600">*</span></label>  
                <input type="date" name="subject7_exam_date" class="form-control" placeholder="Enter Exam Date" min="{{ now()->toDateString() }}" value="{{old('subject7_exam_date')}}">
                @error('subject7_exam_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Starting Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject7_start_time" id="subject7_start_time" class="form-control" value="{{old('subject7_start_time')}}">
                @error('subject7_start_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Ending Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject7_end_time" id="subject7_end_time" class="form-control" value="{{old('subject7_end_time')}}">
                @error('subject7_end_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>

                <div class="col-12">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Syallbus <span class="text-danger-600">*</span></label>  
                <textarea name="subject7_syallbus" class="form-control" rows="4" cols="50" placeholder="Enter a Syallbus...">{{old('subject7_syallbus')}}</textarea>
                @error('subject7_syallbus')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>

                <!-- Add space -->
                <div style="margin: 10px 0;"></div>

                <!-- Add a heading -->
                <div class="col-12">
                    <h6 class="fw-bold text-primary" style="color: black !important;">Subject Part8</h6>
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Subject Name<span class="text-danger-600">*</span></label>  
                <select class="form-control radius-8 form-select" name="subject8">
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
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Date<span class="text-danger-600">*</span></label>  
                <input type="date" name="subject8_exam_date" class="form-control" placeholder="Enter Exam Date" min="{{ now()->toDateString() }}" value="{{old('subject8_exam_date')}}">
                @error('subject8_exam_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Starting Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject8_start_time" id="subject8_start_time" class="form-control" value="{{old('subject8_start_time')}}">
                @error('subject8_start_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Ending Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject8_end_time" id="subject8_end_time" class="form-control" value="{{old('subject8_end_time')}}">
                @error('subject8_end_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>

                <div class="col-12">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Syallbus <span class="text-danger-600">*</span></label>  
                <textarea name="subject8_syallbus" class="form-control" rows="4" cols="50" placeholder="Enter a Syallbus...">{{old('subject8_syallbus')}}</textarea>
                @error('subject8_syallbus')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>

                <!-- Add space -->
                <div style="margin: 10px 0;"></div>

                <!-- Add a heading -->
                <div class="col-12">
                    <h6 class="fw-bold text-primary" style="color: black !important;">Subject Part9</h6>
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Subject Name<span class="text-danger-600">*</span></label>  
                <select class="form-control radius-8 form-select" name="subject9">
                        <option value="">Select a Subject</option>
                            @foreach($subject as $value)
                                <option value="{{$value->subject_name}}">{{$value->subject_name}}</option>
                            @endforeach
                    </select>
                @error('subject9')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Date<span class="text-danger-600">*</span></label>  
                <input type="date" name="subject6_exam_date" class="form-control" placeholder="Enter Exam Date" min="{{ now()->toDateString() }}" value="{{old('subject9_exam_date')}}">
                @error('subject9_exam_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Starting Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject9_start_time" id="subject9_start_time" class="form-control" value="{{old('subject9_start_time')}}">
                @error('subject9_start_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Ending Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject9_end_time" id="subject9_end_time" class="form-control" value="{{old('subject9_end_time')}}">
                @error('subject9_end_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>

                <div class="col-12">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Syallbus <span class="text-danger-600">*</span></label>  
                <textarea name="subject9_syallbus" class="form-control" rows="4" cols="50" placeholder="Enter a Syallbus...">{{old('subject9_syallbus')}}</textarea>
                @error('subject9_syallbus')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>

                <!-- Add space -->
                <div style="margin: 10px 0;"></div>

                <!-- Add a heading -->
                <div class="col-12">
                    <h6 class="fw-bold text-primary" style="color: black !important;">Subject Part10</h6>
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Subject Name<span class="text-danger-600">*</span></label>  
                <select class="form-control radius-8 form-select" name="subject10">
                        <option value="">Select a Subject</option>
                            @foreach($subject as $value)
                                <option value="{{$value->subject_name}}">{{$value->subject_name}}</option>
                            @endforeach
                    </select>
                @error('subject10')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Date<span class="text-danger-600">*</span></label>  
                <input type="date" name="subject10_exam_date" class="form-control" placeholder="Enter Exam Date" min="{{ now()->toDateString() }}" value="{{old('subject10_exam_date')}}">
                @error('subject10_exam_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Starting Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject10_start_time" id="subject10_start_time" class="form-control" value="{{old('subject10_start_time')}}">
                @error('subject10_start_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Ending Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject10_end_time" id="subject10_end_time" class="form-control" value="{{old('subject10_end_time')}}">
                @error('subject10_end_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>

                <div class="col-12">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Syallbus <span class="text-danger-600">*</span></label>  
                <textarea name="subject10_syallbus" class="form-control" rows="4" cols="50" placeholder="Enter a Syallbus...">{{old('subject10_syallbus')}}</textarea>
                @error('subject10_syallbus')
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
<script>
    document.getElementById('classSelect').addEventListener('change', function () {
    const classId = this.value;

    if (classId) {
        fetch(`/get_exam_date/${classId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('startDate').value = data.start_date;
                    document.getElementById('endDate').value = data.end_date;
                } else {
                    alert(data.message);
                }
            })
            .catch(error => console.error('Error fetching exam dates:', error));
    }
});

</script>
<!-- Include Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
  // Loop through numbers 1 to 10 for dynamic Flatpickr initialization
  for (let i = 1; i <= 10; i++) {
    const startId = `#subject${i}_start_time`;
    const endId = `#subject${i}_end_time`;

    // Initialize Flatpickr for each "start" time input
    flatpickr(startId, {
      enableTime: true,
      noCalendar: true,
      dateFormat: "h:i K", // Format e.g., 12:00 PM
      time_24hr: false, // Set to true for 24-hour format
      minTime: "01:00", // Minimum time
      maxTime: "23:59", // Maximum time
    });

    // Initialize Flatpickr for each "end" time input
    flatpickr(endId, {
      enableTime: true,
      noCalendar: true,
      dateFormat: "h:i K", // Format e.g., 12:00 PM
      time_24hr: false, // Set to true for 24-hour format
      minTime: "01:00", // Minimum time
      maxTime: "23:59", // Maximum time
    });
  }
</script>
</body>
</html>
