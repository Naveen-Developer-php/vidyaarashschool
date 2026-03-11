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
  <h6 class="fw-semibold mb-0">Edit Student</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Dashboard
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">Edit Student</li>
  </ul>
</div>

        <div class="card h-100 p-0 radius-12">
            <div class="card-body p-24">
                <div class="row justify-content-center">
                    <div class="col-xxl-12 col-xl-12 col-lg-12">
                        <div class=" ">
                            <div class="card-body">
                                
                            <form action="{{route('update_student',$student_list->id)}}" method="POST" enctype="multipart/form-data">
                            @csrf
                                <div class="row gy-3">
             
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Admission Number <span class="text-danger-600"></span></label>  
                  <input type="text" name="register_number" class="form-control" placeholder="Enter Registration No" value="{{$student_list->register_number}}">
                  @error('register_number')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Name <span class="text-danger-600">*</span></label>  
                  <input type="text" name="name" class="form-control" placeholder="Enter Name" value="{{$student_list->name}}">
                  @error('name')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Surname <span class="text-danger-600"></span></label>  
                  <input type="text" name="surname" class="form-control" placeholder="Enter Surname" value="{{$student_list->surname}}">
                  @error('surname')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              
              <div class="col-6">
               <label for="depart" class="form-label fw-semibold text-primary-light text-sm mb-8">Father's Name<span class="text-danger-600">*</span> </label>
                                        <input type="text" name="father_name" class="form-control" placeholder="Father's Name" value="{{$student_list->father_name}}">
                                        @error('father_name')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Mother's Name <span class="text-danger-600">*</span></label>  
                  <input type="text" name="mother_name" class="form-control" placeholder="Enter Mother's Name" value="{{$student_list->mother_name}}">
                  @error('mother_name')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Aadhar Card No<span class="text-danger-600"></span></label>  
                  <input type="number" name="aadhar_no" class="form-control" placeholder="Enter Aadhar Card No" value="{{$student_list->aadhar_no}}">
                  @error('aadhar_no')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Date of Birth <span class="text-danger-600">*</span></label>  
                  <input type="date" name="dob" class="form-control" placeholder="Enter Date of Birth" value="{{$student_list->dob}}">
                  @error('dob')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Place Of Birth<span class="text-danger-600">*</span></label>  
                  <input type="text" name="birth_place" class="form-control"  placeholder="Enter Place Of Birth" value="{{$student_list->birth_place}}">
                  @error('birth_place')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-4">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">City <span class="text-danger-600">*</span></label>  
                  <input type="text" name="birth_city" class="form-control" placeholder="Enter City" value="{{$student_list->birth_city}}">
                  @error('birth_city')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-4">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">District<span class="text-danger-600">*</span></label>
                  <input type="text" name="birth_district" class="form-control" placeholder="Enter District" value="{{$student_list->birth_district}}">
                  @error('birth_district')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-4">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">State<span class="text-danger-600">*</span></label>  
                  <input type="text" name="birth_state" class="form-control" placeholder="Enter State" value="{{$student_list->birth_state}}">
                  @error('birth_state')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
             <div class="col-12">
                <div >
                                        <label for="desc" class="form-label fw-semibold text-primary-light text-sm mb-8">Physical Problems / Disability (if any)<span class="text-danger-600">*</span></label>
                                        <textarea type="text" name="disability" class="form-control radius-8" id="desc" placeholder="Enter Physical Problems / Disability (if any)" value="">{{$student_list->disability}}</textarea>
                                        @error('disability')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
                                    </div>
                 
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Religion<span class="text-danger-600">*</span></label>
                  <input type="text" name="religion" class="form-control" placeholder="Enter Religion" value="{{$student_list->religion}}">
                  @error('religion')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Mother Tongue<span class="text-danger-600">*</span></label>  
                  <input type="text" name="mother_tongue" class="form-control" placeholder="Enter Mother Tongue" value="{{$student_list->mother_tongue}}">
                  @error('mother_tongue')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Caste<span class="text-danger-600">*</span></label>
                  <input type="text" name="caste" class="form-control" placeholder="Enter Caste" value="{{$student_list->caste}}">
                  @error('caste')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Category<span class="text-danger-600">*</span></label>  
                  <input type="text" name="category" class="form-control" placeholder="Enter Category" value="{{$student_list->category}}">
                  @error('category')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-12">
                <div >
                                        <label for="desc" class="form-label fw-semibold text-primary-light text-sm mb-8">Name Of the School Last Attended<span class="text-danger-600">*</span></label>
                                        <input type="text" name="last_school_attened" class="form-control" placeholder="Enter Name Of the School Last Attended" value="{{$student_list->last_school_attened}}">
                                        @error('last_school_attened')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
                                    </div>
                 
              </div>
              @php
                                            $class1 = \App\Models\StudentClass::where('id',$student_list->standard)->first();
                                        @endphp
              <div class="col-12">
                <div >
                                        <label for="desc" class="form-label fw-semibold text-primary-light text-sm mb-8">Standard to which Admission as Sought<span class="text-danger-600">*</span></label>
                                       <select class="form-select form-select-sm " name="standard">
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
                                        @error('standard')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
                                    </div>
                 
              </div>
              <div class="col-12">
                <div >
                                        <label for="desc" class="form-label fw-semibold text-primary-light text-sm mb-8">Residential Address<span class="text-danger-600">*</span></label>
                                        <textarea type="address" name="registerd_address" class="form-control radius-8" id="desc" placeholder="Enter Residential Address" value="">{{$student_list->registerd_address}}</textarea>
                                        @error('registerd_address')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
                                    </div>
                 
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Mobile Number<span class="text-danger-600">*</span></label>
                  <input type="number" name="mobile_no" class="form-control" placeholder="Enter Mobile Number" value="{{$student_list->mobile_no}}">
                  @error('mobile_no')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Land line No<span class="text-danger-600"></span></label>  
                  <input type="number" name="lanline_no" class="form-control" placeholder="Enter Land line No" value="{{$student_list->lanline_no}}">
                  @error('lanline_no')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Mail ID<span class="text-danger-600"></span></label>
                  <input type="text" name="email" class="form-control" placeholder="Enter Mail ID" value="{{$student_list->email}}">
                  @error('email')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">City<span class="text-danger-600">*</span></label>  
                  <input type="text" name="current_city" class="form-control" placeholder="Enter City" value="{{$student_list->current_city}}">
                  @error('current_city')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">State<span class="text-danger-600">*</span></label>
                  <input type="text" name="current_state" class="form-control" placeholder="Enter State" value="{{$student_list->current_state}}">
                  @error('current_state')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Pincode<span class="text-danger-600">*</span></label>  
                  <input type="text" name="current_pincode" class="form-control" placeholder="Enter Pincode" value="{{$student_list->current_pincode}}">
                  @error('current_pincode')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>

              <h6 class="text-md text-primary-light ">Medical Information ( is Compulsory)</h6>

              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Blood Group<span class="text-danger-600">*</span></label>
                  <input type="text" name="blood_group" class="form-control" placeholder="Enter Blood Group" value="{{$student_list->blood_group}}">
                  @error('blood_group')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Identification Mark<span class="text-danger-600"></span></label>  
                  <input type="text" name="idtification_mark" class="form-control" placeholder="Enter Identification Mark" value="{{$student_list->idtification_mark}}">
                  @error('idtification_mark')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-12">
                                        <div class="card h-100 p-0">
                                            <div class="card-header border-bottom bg-base py-16 px-24">
                                            <h6 class="text-lg fw-semibold mb-0">Profile Image Upload*</h6>
                                           
                                            <span class="text-danger fw-semibold">(Only .png .jpg .jpeg files are allowed, maximum size 2MB)</span><br>
                                            <span class="text-danger fw-semibold">( Size 150 x 150 )</span>
                                            </div>
                                            <br>
                                            @if($student_list->photo)
                                            <img src="{{ asset($student_list->photo) }}" alt="Studentimage" class="border br-white border-width-2-px w-200-px h-200-px   object-fit-cover">
                                           
                                        
                                            @endif
                                            <div class="card-body p-24">
                                                <div class="upload-image-wrapper d-flex align-items-center gap-3">
                                                <div class="uploaded-img position-relative h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 d-none">
                                                    <button type="button" class="uploaded-img__remove position-absolute top-0 end-0 z-1 text-2xxl line-height-1 me-8 mt-8 d-flex">
                                                    <iconify-icon icon="radix-icons:cross-2" class="text-xl text-danger-600"></iconify-icon>
                                                    </button>
                                                    <img id="uploaded-img__preview" class="w-100 h-100 object-fit-cover" src="" alt="image">
                                                </div>
                                
                                                <label class="upload-file h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 bg-hover-neutral-200 d-flex align-items-center flex-column justify-content-center gap-1" for="upload-file">
                                                    <iconify-icon icon="solar:camera-outline" class="text-xl text-secondary-light"></iconify-icon>
                                                    <span class="fw-semibold text-secondary-light">Upload</span>
                                                    <input id="upload-file" accept=".jpg, .jpeg, .png" type="file" hidden="" name="photo" >
                                                   
                                                </label>
                                                @error('photo')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div> 
                                <div class="col-12">
                                  <h6 class="text-md text-primary-light mb-16">Brith Certificate Atttach File  </h6>
                 
                                  <input class="form-control" type="file" accept=".pdf" name="birth_certi">
                                  <br>
                @if(!empty($student_list->bith_certi))
                                    <iframe 
                                        src="{{ asset($student_list->bith_certi) }}" 
                                        class="border br-white border-width-2-px w-200-px h-200-px" 
                                        style="width: 100%; height: 500px;" 
                                        frameborder="0">
                                    </iframe>
                                    <a href="{{ asset($student_list->bith_certi) }}" target="_blank" class="btn btn-primary mt-3">View Full PDF</a>
                              
                                @endif
                                  @error('birth_certi')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-primary-600">Add</button>
              </div>
              </form>
            </div>
                                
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
