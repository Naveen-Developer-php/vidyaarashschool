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
  <h6 class="fw-semibold mb-0">Add Homework</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Homework
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">Add Homework</li>
  </ul>
</div>

        <div class="card h-100 p-0 radius-12">
            <div class="card-body p-24">
                <div class="row justify-content-center">
                    <div class="col-xxl-12 col-xl-12 col-lg-12">
                        <div class=" ">
                            <div class="card-body">
                                
                            <form action="{{route('create_home_work')}}" method="POST" enctype="multipart/form-data">
                            @csrf
                                <div class="row gy-3">
              
             
              <div class="col-4">
                 
                                        <label for="depart" class="form-label fw-semibold text-primary-light text-sm mb-8">Select a Class<span class="text-danger-600">*</span> </label>
                                        <select class="form-control radius-8 form-select" name="class" required>
                                            <option value="">Select a Class</option>
                                            @foreach($class as $value)
                                              <option value="{{$value->id}}">{{$value->classes}}</option>
                                            @endforeach
                                        </select>
                                        @error('class')
                                            <div class="text-danger">{{ $message }}</div>
                                          @enderror
                 
              </div>
               <div class="col-4">
                <label class="form-label fw-semibold text-primary-light text-sm mb-8">Assign Date<span class="text-danger-600">*</span></label>  
                  <input type="date" class="form-control" placeholder="Enter Assign Date" min="{{ now()->toDateString() }}" name="assign_date" value="{{ old('assign_date') }}" required>
                  @error('assign_date')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-4">
                <label class="form-label fw-semibold text-primary-light text-sm mb-8">Submit Date<span class="text-danger-600">*</span></label>  
                <input type="date" class="form-control" name="submit_date" min="{{ now()->toDateString() }}" placeholder="Enter Submit Date" value="{{old('submit_date')}}" required>
                  @error('submit_date')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <div class="row gy-3">
                   <div class="col-12">
                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Subject Name </label>  
                    <!-- <input type="text" class="form-control" placeholder="Subject Name" name="sub1" value="{{old('sub1')}}" required> -->
                    <select class="form-control radius-8 form-select" name="sub1" required>
                                            <option value="">Select a Subject</option>
                                            @foreach($subject as $value)
                                              <option value="{{$value->subject_name}}">{{$value->subject_name}}</option>
                                            @endforeach
                                        </select>
                    @error('sub1')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
                  <br>
                   <div class="col-12">
                     
                   <textarea type="address" class="form-control radius-8" id="desc" placeholder="Home Work Detail" name="det1" required>{{old('det1')}}</textarea>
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
                    <!-- <input type="text" class="form-control" placeholder="Subject Name" name="sub2" value="{{old('sub2')}}" > -->
                    <select class="form-control radius-8 form-select" name="sub2" >
                                            <option value="">Select a Subject</option>
                                            @foreach($subject as $value)
                                              <option value="{{$value->subject_name}}">{{$value->subject_name}}</option>
                                            @endforeach
                                        </select>
                       @error('sub1')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
                  <br>
                   <div class="col-12">
                     
                   <textarea type="address" class="form-control radius-8" id="desc" placeholder="Home Work Detail" name="det2" >{{old('det2')}}</textarea>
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
                    <!-- <input type="text" class="form-control" placeholder="Subject Name" name="sub3" value="{{old('sub3')}}" > -->
                    <select class="form-control radius-8 form-select" name="sub3" >
                                            <option value="">Select a Subject</option>
                                            @foreach($subject as $value)
                                              <option value="{{$value->subject_name}}">{{$value->subject_name}}</option>
                                            @endforeach
                                        </select>
                    @error('sub3')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
                  <br>
                   <div class="col-12">
                     
                    <textarea type="address" class="form-control radius-8" id="desc" placeholder="Home Work Detail" name="det3" >{{old('det3')}}</textarea>
                    @error('det3')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
                  </div>
                </div>
                
                 
              </div>
             </div>
             
                 
              </div>
              <div class="col-12">
                 <label class="form-label fw-semibold text-primary-light text-sm mb-8"> Note </label>
                <textarea type="text" class="form-control radius-8" placeholder="Note" name="note" >{{old('note')}}</textarea>
                @error('note')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
                <div class="col-12">
                <label class="form-label">Atttach File  </label>
                <input class="form-control" type="file" accept=".pdf" name="file" value="{{old('file')}}">
                @error('file')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div> 
             </div>
             
           <br>
              
              <div class="col-12">
                <button type="submit" class="btn btn-primary-600" style="margin-left: 30px;">Add</button>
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
