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
  <h6 class="fw-semibold mb-0">Edit Exam Planner</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Exam Planner
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">Edit Exam Planner</li>
  </ul>
</div>

         <div class="card h-100 p-0 radius-12">
            <div class="card-body p-24">
                <div class="row justify-content-center">
                    <div class="col-xxl-12 col-xl-12 col-lg-12">
                        <div class=" ">
                            <div class="card-body">
                                
                            <form action="{{route('update_exam_planer',$exam_planer->id)}}" method="POST" enctype="multipart/form-data">
                            @csrf
                                <div class="row gy-3">
                                 
                                @php
                          $class = \App\Models\StudentClass::where('id',$exam_planer->class)->first();
                       
                        @endphp
              <div class="col-4">
                 
                                        <label for="depart" class="form-label fw-semibold text-primary-light text-sm mb-8">Select a Class<span class="text-danger-600">*</span> </label>
                                      
                                        <input type="text" class="form-control" value="{{ $class->classes }}" readonly>
                                        @error('class')
                                            <div class="text-danger">{{ $message }}</div>
                                          @enderror
                 
              </div>
              <div class="col-4">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Start Date<span class="text-danger-600">*</span></label>  
                  <input type="text" class="form-control" value="{{ $exam_planer->start_date }}" readonly>
                 
              </div>
               <div class="col-4">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">End Date<span class="text-danger-600">*</span></label>  
                  <input type="text" class="form-control" value="{{ $exam_planer->end_date }}" readonly>
                 
              </div>
              <div class="col-12">
                 
                                        <label for="depart" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Type<span class="text-danger-600">*</span> </label>
                                        <select class="form-control radius-8 form-select" name="exam_type">
                                            
                                            @if($exam_planer)
                                                  <option value="{{ $exam_planer->exam_type }}" selected>{{ $exam_planer->exam_type }}</option>
                                              @else
                                                  <option value="" selected disabled>Exam Type</option>
                                              @endif
                                                                                      <!-- Other class options -->
                                                @php
                                                    $examOptions = [
                                                        
                                                        'Periodic Assessment-I',
                                            'Periodic Assessment-II',
                                            'Periodic Assessment-III',
                                            'Periodic Assessment-IV',
                                            'Summative Assessment-I',
                                            'Summative Assessment-II'
                                                    ];
                                                @endphp
                                              @foreach($examOptions as $value)
                                                  @if($exam_planer && $value == $exam_planer->exam_type)
                                                      @continue
                                                  @endif
                                                  <option value="{{ $value }}">{{ $value }}</option>
                                              @endforeach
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
                     
                            @if($exam_planer)
                                                  <option value="{{ $exam_planer->subject1 }}" selected>{{ $exam_planer->subject1 }}</option>
                                              @else
                                                  <option value="" selected disabled>Subject</option>
                                              @endif
                                                                                      <!-- Other class options -->
                                              @foreach($subject as $value)
                                                  @if($exam_planer && $value->subject_name == $exam_planer->subject1)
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
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Date<span class="text-danger-600">*</span></label>  
                  <input type="date" name="subject1_exam_date" class="form-control" placeholder="Enter Exam Date" value="{{ $exam_planer->subject1_exam_date }}" >
                  @error('subject1_exam_date')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Starting Time<span class="text-danger-600">*</span></label>  
                  <input type="text" name="subject1_start_time" id="subject1_start_time" class="form-control" value="{{$exam_planer->subject1_start_time}}" >
                  @error('subject1_start_time')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Ending Time<span class="text-danger-600">*</span></label>  
                  <input type="text" name="subject1_end_time" id="subject1_end_time" class="form-control" value="{{$exam_planer->subject1_end_time}}" >
                  @error('subject1_end_time')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
             
                <div class="col-12">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Syallbus <span class="text-danger-600">*</span></label>  
                  <textarea name="subject1_syallbus" class="form-control" rows="4" cols="50" placeholder="Enter a Syallbus..." >{{$exam_planer->subject1_syallbus}}</textarea>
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
                @if($exam_planer)
                                                  <option value="{{ $exam_planer->subject2 }}" selected>{{ $exam_planer->subject2 }}</option>
                                              @else
                                                  <option value="" selected disabled>Subject</option>
                                              @endif
                                                                                      <!-- Other class options -->
                                              @foreach($subject as $value)
                                                  @if($exam_planer && $value->subject_name == $exam_planer->subject2)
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
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Date<span class="text-danger-600">*</span></label>  
                  <input type="date" name="subject2_exam_date" class="form-control" placeholder="Enter Exam Date" value="{{$exam_planer->subject2_exam_date}}" >
                  @error('subject2_exam_date')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Starting Time<span class="text-danger-600">*</span></label>  
                  <input type="text" name="subject2_start_time" id="subject2_start_time" class="form-control" value="{{$exam_planer->subject2_start_time}}" >
                  @error('subject2_start_time')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Ending Time<span class="text-danger-600">*</span></label>  
                  <input type="text" name="subject2_end_time" id="subject2_end_time" class="form-control" value="{{$exam_planer->subject2_end_time}}" >
                  @error('subject2_end_time')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
             
                <div class="col-12">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Syallbus <span class="text-danger-600">*</span></label>  
                  <textarea name="subject2_syallbus" class="form-control" rows="4" cols="50" placeholder="Enter a Syallbus..." >{{$exam_planer->subject2_syallbus}}</textarea>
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
                @if($exam_planer)
                                                  <option value="{{ $exam_planer->subject3 }}" selected>{{ $exam_planer->subject3 }}</option>
                                              @else
                                                  <option value="" selected disabled>Subject</option>
                                              @endif
                                                                                      <!-- Other class options -->
                                              @foreach($subject as $value)
                                                  @if($exam_planer && $value->subject_name == $exam_planer->subject3)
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
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Date<span class="text-danger-600">*</span></label>  
                <input type="date" name="subject3_exam_date" class="form-control" placeholder="Enter Exam Date" value="{{$exam_planer->subject3_exam_date}}" >
                @error('subject3_exam_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Starting Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject3_start_time" id="subject3_start_time" class="form-control" value="{{$exam_planer->subject3_start_time}}" >
                @error('subject3_start_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Ending Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject3_end_time" id="subject3_end_time" class="form-control" value="{{$exam_planer->subject3_end_time}}" >
                @error('subject3_end_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>

                <div class="col-12">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Syallbus <span class="text-danger-600">*</span></label>  
                <textarea name="subject3_syallbus" class="form-control" rows="4" cols="50" placeholder="Enter a Syallbus..." >{{$exam_planer->subject3_syallbus}}</textarea>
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
                @if($exam_planer)
                                                  <option value="{{ $exam_planer->subject4 }}" selected>{{ $exam_planer->subject4 }}</option>
                                              @else
                                                  <option value="" selected disabled>Subject</option>
                                              @endif
                                                                                      <!-- Other class options -->
                                              @foreach($subject as $value)
                                                  @if($exam_planer && $value->subject_name == $exam_planer->subject4)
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
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Date<span class="text-danger-600">*</span></label>  
                <input type="date" name="subject4_exam_date" class="form-control" placeholder="Enter Exam Date" value="{{$exam_planer->subject4_exam_date}}" >
                @error('subject4_exam_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Starting Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject4_start_time" id="subject4_start_time" class="form-control" value="{{$exam_planer->subject4_start_time}}" >
                @error('subject4_start_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Ending Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject4_end_time" id="subject4_end_time" class="form-control" value="{{$exam_planer->subject4_end_time}}" >
                @error('subject4_end_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>

                <div class="col-12">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Syallbus <span class="text-danger-600">*</span></label>  
                <textarea name="subject4_syallbus" class="form-control" rows="4" cols="50" placeholder="Enter a Syallbus..." >{{$exam_planer->subject4_syallbus}}</textarea>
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
                @if($exam_planer)
                                                  <option value="{{ $exam_planer->subject5 }}" selected>{{ $exam_planer->subject5 }}</option>
                                              @else
                                                  <option value="" selected disabled>Subject</option>
                                              @endif
                                                                                      <!-- Other class options -->
                                              @foreach($subject as $value)
                                                  @if($exam_planer && $value->subject_name == $exam_planer->subject5)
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
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Date<span class="text-danger-600">*</span></label>  
                <input type="date" name="subject5_exam_date" class="form-control" placeholder="Enter Exam Date" value="{{$exam_planer->subject5_exam_date}}" >
                @error('subject5_exam_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Starting Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject5_start_time" id="subject5_start_time" class="form-control" value="{{$exam_planer->subject5_start_time}}" >
                @error('subject5_start_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Ending Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject5_end_time" id="subject5_end_time" class="form-control" value="{{$exam_planer->subject5_end_time}}" >
                @error('subject5_end_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>

                <div class="col-12">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Syallbus <span class="text-danger-600">*</span></label>  
                <textarea name="subject5_syallbus" class="form-control" rows="4" cols="50" placeholder="Enter a Syallbus..." >{{$exam_planer->subject5_syallbus}}</textarea>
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
                @if($exam_planer)
                                                  <option value="{{ $exam_planer->subject6 }}" selected>{{ $exam_planer->subject6 }}</option>
                                              @else
                                                  <option value="" selected disabled>Subject</option>
                                              @endif
                                                                                      <!-- Other class options -->
                                              @foreach($subject as $value)
                                                  @if($exam_planer && $value->subject_name == $exam_planer->subject6)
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
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Date<span class="text-danger-600">*</span></label>  
                <input type="date" name="subject6_exam_date" class="form-control" placeholder="Enter Exam Date" value="{{$exam_planer->subject6_exam_date}}">
                @error('subject6_exam_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Starting Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject6_start_time" id="subject6_start_time" class="form-control" value="{{$exam_planer->subject6_start_time}}">
                @error('subject6_start_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Ending Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject6_end_time" id="subject6_end_time" class="form-control" value="{{$exam_planer->subject6_end_time}}">
                @error('subject6_end_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>

                <div class="col-12">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Syallbus <span class="text-danger-600">*</span></label>  
                <textarea name="subject6_syallbus" class="form-control" rows="4" cols="50" placeholder="Enter a Syallbus...">{{$exam_planer->subject6_syallbus}}</textarea>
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
                @if($exam_planer)
                                                  <option value="{{ $exam_planer->subject7 }}" selected>{{ $exam_planer->subject7 }}</option>
                                              @else
                                                  <option value="" selected disabled>Subject</option>
                                              @endif
                                                                                      <!-- Other class options -->
                                              @foreach($subject as $value)
                                                  @if($exam_planer && $value->subject_name == $exam_planer->subject7)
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
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Date<span class="text-danger-600">*</span></label>  
                <input type="date" name="subject7_exam_date" class="form-control" placeholder="Enter Exam Date" value="{{$exam_planer->subject7_exam_date}}">
                @error('subject7_exam_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Starting Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject7_start_time" id="subject7_start_time" class="form-control" value="{{$exam_planer->subject7_start_time}}">
                @error('subject7_start_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Ending Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject7_end_time" id="subject7_end_time" class="form-control" value="{{$exam_planer->subject7_end_time}}">
                @error('subject7_end_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>

                <div class="col-12">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Syallbus <span class="text-danger-600">*</span></label>  
                <textarea name="subject7_syallbus" class="form-control" rows="4" cols="50" placeholder="Enter a Syallbus...">{{$exam_planer->subject7_syallbus}}</textarea>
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
                @if($exam_planer)
                                                  <option value="{{ $exam_planer->subject8 }}" selected>{{ $exam_planer->subject8 }}</option>
                                              @else
                                                  <option value="" selected disabled>Subject</option>
                                              @endif
                                                                                      <!-- Other class options -->
                                              @foreach($subject as $value)
                                                  @if($exam_planer && $value->subject_name == $exam_planer->subject8)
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
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Date<span class="text-danger-600">*</span></label>  
                <input type="date" name="subject8_exam_date" class="form-control" placeholder="Enter Exam Date" value="{{$exam_planer->subject8_exam_date}}">
                @error('subject8_exam_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Starting Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject8_start_time" id="subject8_start_time" class="form-control" value="{{$exam_planer->subject8_start_time}}">
                @error('subject8_start_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Ending Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject8_end_time" id="subject8_end_time" class="form-control" value="{{$exam_planer->subject8_end_time}}">
                @error('subject8_end_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>

                <div class="col-12">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Syallbus <span class="text-danger-600">*</span></label>  
                <textarea name="subject8_syallbus" class="form-control" rows="4" cols="50" placeholder="Enter a Syallbus...">{{$exam_planer->subject8_syallbus}}</textarea>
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
                @if($exam_planer)
                                                  <option value="{{ $exam_planer->subject9 }}" selected>{{ $exam_planer->subject9 }}</option>
                                              @else
                                                  <option value="" selected disabled>Subject</option>
                                              @endif
                                                                                      <!-- Other class options -->
                                              @foreach($subject as $value)
                                                  @if($exam_planer && $value->subject_name == $exam_planer->subject9)
                                                      @continue
                                                  @endif
                                                  <option value="{{ $value->subject_name }}">{{ $value->subject_name }}</option>
                                              @endforeach
                    </select>
                @error('subject9')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Date<span class="text-danger-600">*</span></label>  
                <input type="date" name="subject9_exam_date" class="form-control" placeholder="Enter Exam Date" value="{{$exam_planer->subject9_exam_date}}">
                @error('subject9_exam_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Starting Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject9_start_time" id="subject9_start_time" class="form-control" value="{{$exam_planer->subject9_start_time}}">
                @error('subject9_start_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Ending Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject9_end_time" id="subject9_end_time" class="form-control" value="{{$exam_planer->subject9_end_time}}">
                @error('subject9_end_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>

                <div class="col-12">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Syallbus <span class="text-danger-600">*</span></label>  
                <textarea name="subject9_syallbus" class="form-control" rows="4" cols="50" placeholder="Enter a Syallbus...">{{$exam_planer->subject9_syallbus}}</textarea>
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
                @if($exam_planer)
                                                  <option value="{{ $exam_planer->subject10 }}" selected>{{ $exam_planer->subject10 }}</option>
                                              @else
                                                  <option value="" selected disabled>Subject</option>
                                              @endif
                                                                                      <!-- Other class options -->
                                              @foreach($subject as $value)
                                                  @if($exam_planer && $value->subject_name == $exam_planer->subject10)
                                                      @continue
                                                  @endif
                                                  <option value="{{ $value->subject_name }}">{{ $value->subject_name }}</option>
                                              @endforeach
                    </select>
                @error('subject10')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Date<span class="text-danger-600">*</span></label>  
                <input type="date" name="subject10_exam_date" class="form-control" placeholder="Enter Exam Date" value="{{$exam_planer->subject10_exam_date}}">
                @error('subject10_exam_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Starting Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject10_start_time" id="subject10_start_time" class="form-control" value="{{$exam_planer->subject10_start_time}}">
                @error('subject10_start_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Exam Ending Time<span class="text-danger-600">*</span></label>  
                <input type="text" name="subject10_end_time" id="subject10_end_time" class="form-control" value="{{$exam_planer->subject10_end_time}}">
                @error('subject10_end_time')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>

                <div class="col-12">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Syallbus <span class="text-danger-600">*</span></label>  
                <textarea name="subject10_syallbus" class="form-control" rows="4" cols="50" placeholder="Enter a Syallbus...">{{$exam_planer->subject10_syallbus}}</textarea>
                @error('subject10_syallbus')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>

              
              <div class="col-12">
                <button type="submit" class="btn btn-primary-600">Save Change</button>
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
