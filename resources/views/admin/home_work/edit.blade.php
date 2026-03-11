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
  <h6 class="fw-semibold mb-0">Edit Homework</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Homework
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">Edit Homework</li>
  </ul>
</div>

        <div class="card h-100 p-0 radius-12">
            <div class="card-body p-24">
                <div class="row justify-content-center">
                    <div class="col-xxl-12 col-xl-12 col-lg-12">
                        <div class=" ">
                            <div class="card-body">
                                
                                <!-- Upload Image End -->
                                <form action="{{route('update_home_work',$home_work->id)}}" method="POST" enctype="multipart/form-data">
                            @csrf
                                <div class="row gy-3">
              
             
              <div class="col-4">
                @php 
                  $class1 = \App\Models\StudentClass::where('id',$home_work->class)->first();
                  
                @endphp
                 
                                        <label for="depart" class="form-label fw-semibold text-primary-light text-sm mb-8">Select a Class<span class="text-danger-600">*</span> </label>
                                        <select class="form-control radius-8 form-select" name="class" required>
                                            <!-- Pre-selected option -->
                                              @if($class1)
                                                  <option value="{{ $class1->id }}" selected>{{ $class1->classes }}</option>
                                              @else
                                                  <option value="" selected disabled>Select a Class</option>
                                              @endif
                                                                                      <!-- Other class options -->
                                              @foreach($class as $value)
                                                  @if($class1 && $value->id == $class1->id)
                                                      @continue
                                                  @endif
                                                  <option value="{{ $value->id }}">{{ $value->classes }}</option>
                                              @endforeach
                                        </select>
                                        @error('class')
                                            <div class="text-danger">{{ $message }}</div>
                                          @enderror
                 
              </div>
               <div class="col-4">
                <label class="form-label fw-semibold text-primary-light text-sm mb-8">Assign Date<span class="text-danger-600">*</span></label>  
                  <input type="date" class="form-control" placeholder="Enter Assign Date" name="assign_date" value="{{ $home_work->assign_date }}">
                  @error('assign_date')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-4">
                <label class="form-label fw-semibold text-primary-light text-sm mb-8">Submit Date<span class="text-danger-600">*</span></label>  
                <input type="date" class="form-control" name="submit_date"  placeholder="Enter Submit Date" value="{{$home_work->submit_date}}">
                  @error('submit_date')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <div class="row gy-3">
                   <div class="col-12">
                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Subject Name </label>  
                    <select class="form-control radius-8 form-select" name="sub1">
                                            <!-- Pre-selected option -->
                                              @if($class1)
                                                  <option value="{{ $home_work->subject1 }}" selected>{{ $home_work->subject1 }}</option>
                                              @else
                                                  <option value="" selected disabled>Subject a Class</option>
                                              @endif
                                                                                      <!-- Other class options -->
                                              @foreach($subject as $value)
                                                  @if($home_work && $value->subject_name == $home_work->subject1)
                                                      @continue
                                                  @endif
                                                  <option value="{{ $value->subject_name }}">{{ $value->subject_name }}</option>
                                              @endforeach
                                        </select>
                    @error('sub1')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
                  <br>
                   <div class="col-12">
                     
                   <textarea type="address" class="form-control radius-8" id="desc" placeholder="Home Work Detail" name="det1">{{$home_work->details1}}</textarea>
                   @error('det1')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
                  </div>
                </div>
                
                 
              </div>
             </div>
               <div class="col-6">
                <div class="row gy-3">
                   <div class="col-12">
                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Subject Name </label>  
                    <select class="form-control radius-8 form-select" name="sub2">
                                            <!-- Pre-selected option -->
                                              @if($class1)
                                                  <option value="{{ $home_work->subject2 }}" selected>{{ $home_work->subject2 }}</option>
                                              @else
                                                  <option value="" selected disabled>Subject a Class</option>
                                              @endif
                                                                                      <!-- Other class options -->
                                              @foreach($subject as $value)
                                                  @if($home_work && $value->subject_name == $home_work->subject2)
                                                      @continue
                                                  @endif
                                                  <option value="{{ $value->subject_name }}">{{ $value->subject_name }}</option>
                                              @endforeach
                                        </select>
                       @error('sub1')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
                  <br>
                   <div class="col-12">
                     
                   <textarea type="address" class="form-control radius-8" id="desc" placeholder="Home Work Detail" name="det2">{{$home_work->details2}}</textarea>
                   @error('det2')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
                  </div>
                </div>
                
                 
              </div>
             </div>
              <div class="col-12">
                <div class="row gy-3">
                   <div class="col-12">
                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Subject Name </label>  
                    <select class="form-control radius-8 form-select" name="sub3">
                                            <!-- Pre-selected option -->
                                              @if($class1)
                                                  <option value="{{ $home_work->subject3 }}" selected>{{ $home_work->subject3 }}</option>
                                              @else
                                                  <option value="" selected disabled>Subject a Class</option>
                                              @endif
                                                                                      <!-- Other class options -->
                                              @foreach($subject as $value)
                                                  @if($home_work && $value->subject_name == $home_work->subject3)
                                                      @continue
                                                  @endif
                                                  <option value="{{ $value->subject_name }}">{{ $value->subject_name }}</option>
                                              @endforeach
                                        </select>
                    @error('sub3')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
                  <br>
                   <div class="col-12">
                     
                    <textarea type="address" class="form-control radius-8" id="desc" placeholder="Home Work Detail" name="det3">{{$home_work->details3}}</textarea>
                    @error('det3')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
                  </div>
                </div>
                
                 
              </div>
              <div class="col-12">
                 <label class="form-label fw-semibold text-primary-light text-sm mb-8"> Note </label>
                <textarea type="text" class="form-control radius-8" placeholder="Note" name="note">{{$home_work->notes}}</textarea>
                @error('note')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
                <div class="col-12">
                <label class="form-label">Atttach File  </label>
                <input class="form-control" type="file" accept=".pdf" name="file" value="{{old('file')}}">
                <br>
                @if($home_work->attach_file)
                <iframe 
                                        src="{{ asset($home_work->attach_file) }}" 
                                        class="border br-white border-width-2-px w-200-px h-200-px" 
                                        style="width: 100%; height: 500px;" 
                                        frameborder="0">
                                    </iframe>
                                    <a href="{{ asset($home_work->attach_file) }}" target="_blank" class="btn btn-primary mt-3">View Full PDF</a>
                @endif                    
                @error('file')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div> 
           <br>
             </div>
             
                 
              </div>
             </div>
              
              
              <div class="col-12">
                <button type="submit" class="btn btn-primary-600" style="margin-left:30px;">Save Change</button>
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

</body>
</html>
