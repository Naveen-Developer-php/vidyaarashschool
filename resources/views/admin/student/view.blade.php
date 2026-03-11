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
  <h6 class="fw-semibold mb-0">Student</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Dashboard
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">Student</li>
  </ul>
</div>

        <div class="card h-100 p-0 radius-12">
            <div class="card-body p-24">
                <div class="row justify-content-center">
                    <div class="col-xxl-12 col-xl-12 col-lg-12">
                        <div class=" ">
                            <div class="card-body">
                           
                                <div class="row gy-3">
             
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Registration No <span class="text-danger-600"></span></label>  
                  <input type="number" name="register_number" class="form-control" placeholder="Enter Registration No" value="{{$student_list->register_number}}" readonly>
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Name <span class="text-danger-600">*</span></label>  
                  <input type="text" name="name" class="form-control" placeholder="Enter Name" value="{{$student_list->name}}" readonly>
                 
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Surname <span class="text-danger-600">*</span></label>  
                  <input type="text" name="name" class="form-control" placeholder="Enter Name" value="{{$student_list->surname}}" readonly>
              </div>
              
              <div class="col-6">
               <label for="depart" class="form-label fw-semibold text-primary-light text-sm mb-8">Father's Name<span class="text-danger-600">*</span> </label>
                                        <input type="text" name="father_name" class="form-control" placeholder="Father's Name" value="{{$student_list->father_name}}" readonly>
                                        @error('father_name')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Mother's Name <span class="text-danger-600">*</span></label>  
                  <input type="text" name="mother_name" class="form-control" placeholder="Enter Mother's Name" value="{{$student_list->mother_name}}" readonly>
                  @error('mother_name')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Aadhar Card No<span class="text-danger-600">*</span></label>  
                  <input type="number" name="aadhar_no" class="form-control" placeholder="Enter Aadhar Card No" value="{{$student_list->aadhar_no}}" readonly>
                  @error('aadhar_no')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Date of Birth <span class="text-danger-600">*</span></label>  
                  <input type="text" name="dob" class="form-control" placeholder="Enter Date of Birth" value="{{$student_list->dob}}" readonly>
                  @error('dob')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Place Of Birth<span class="text-danger-600">*</span></label>  
                  <input type="text" name="birth_place" class="form-control"  placeholder="Enter Place Of Birth" value="{{$student_list->birth_place}}" readonly>
                  @error('birth_place')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-4">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">City <span class="text-danger-600">*</span></label>  
                  <input type="text" name="birth_city" class="form-control" placeholder="Enter City" value="{{$student_list->birth_city}}" readonly>
                  @error('birth_city')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-4">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">District<span class="text-danger-600">*</span></label>
                  <input type="text" name="birth_district" class="form-control" placeholder="Enter District" value="{{$student_list->birth_district}}" readonly>
                  @error('birth_district')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-4">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">State<span class="text-danger-600">*</span></label>  
                  <input type="text" name="birth_state" class="form-control" placeholder="Enter State" value="{{$student_list->birth_state}}" readonly>
                  @error('birth_state')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
             <div class="col-12">
                <div >
                                        <label for="desc" class="form-label fw-semibold text-primary-light text-sm mb-8">Physical Problems / Disability (if any)<span class="text-danger-600">*</span></label>
                                        <textarea type="text" name="disability" class="form-control radius-8" id="desc" placeholder="Enter Physical Problems / Disability (if any)" readonly>{{$student_list->disability}}</textarea>
                                        @error('disability')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
                                    </div>
                 
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Religion<span class="text-danger-600">*</span></label>
                  <input type="text" name="religion" class="form-control" placeholder="Enter Religion" value="{{$student_list->religion}}" readonly>
                  @error('religion')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Mother Tongue<span class="text-danger-600">*</span></label>  
                  <input type="text" name="mother_tongue" class="form-control" placeholder="Enter Mother Tongue" value="{{$student_list->mother_tongue}}" readonly>
                  @error('mother_tongue')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Caste<span class="text-danger-600">*</span></label>
                  <input type="text" name="caste" class="form-control" placeholder="Enter Caste" value="{{$student_list->caste}}" readonly>
                  @error('caste')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Category<span class="text-danger-600">*</span></label>  
                  <input type="text" name="category" class="form-control" placeholder="Enter Category" value="{{$student_list->category}}" readonly>
                  @error('category')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-12">
                <div >
                                        <label for="desc" class="form-label fw-semibold text-primary-light text-sm mb-8">Name Of the School Last Attended<span class="text-danger-600">*</span></label>
                                        <input type="text" name="last_school_attened" class="form-control" placeholder="Enter Name Of the School Last Attended" value="{{$student_list->last_school_attened}}" readonly>
                                        @error('last_school_attened')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
                                    </div>
                 
              </div>
              @php
                    $class = \App\Models\StudentClass::where('id',$student_list->standard)->first();
                @endphp
              <div class="col-6">
                <div >
                                        <label for="desc" class="form-label fw-semibold text-primary-light text-sm mb-8">Standard to which Admission as Sought<span class="text-danger-600">*</span></label>
                                       <input type="text" name="last_school_attened" class="form-control" placeholder="Enter Name Of the School Last Attended" value="{{$class->classes}}" readonly>
                                    </div>
                 
              </div>
               <div class="col-6">
                <div >
                                        <label for="desc" class="form-label fw-semibold text-primary-light text-sm mb-8">Your Login App Password<span class="text-danger-600">*</span></label>
                                       <input type="text" name="last_school_attened" class="form-control" value="{{$student_list->decrypt}}" readonly>
                                    </div>
                 
              </div>
              <div class="col-12">
                <div >
                                        <label for="desc" class="form-label fw-semibold text-primary-light text-sm mb-8">Residential Address<span class="text-danger-600">*</span></label>
                                        <textarea type="address" name="registerd_address" class="form-control radius-8" id="desc" placeholder="Enter Residential Address" readonly>{{$student_list->registerd_address}}</textarea>
                                        @error('registerd_address')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
                                    </div>
                 
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Mobile Number<span class="text-danger-600">*</span></label>
                  <input type="number" name="mobile_no" class="form-control" placeholder="Enter Mobile Number" value="{{$student_list->mobile_no}}" readonly>
                  @error('mobile_no')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Land line No<span class="text-danger-600">*</span></label>  
                  <input type="number" name="lanline_no" class="form-control" placeholder="Enter Land line No" value="{{$student_list->lanline_no}}" readonly>
                  @error('lanline_no')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Mail ID<span class="text-danger-600">*</span></label>
                  <input type="email" name="email" class="form-control" placeholder="Enter Mail ID" value="{{$student_list->email}}" readonly>
                  @error('email')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">City<span class="text-danger-600">*</span></label>  
                  <input type="text" name="current_city" class="form-control" placeholder="Enter City" value="{{$student_list->current_city}}" readonly>
                  @error('current_city')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">State<span class="text-danger-600">*</span></label>
                  <input type="text" name="current_state" class="form-control" placeholder="Enter State" value="{{$student_list->current_state}}" readonly>
                  @error('current_state')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Pincode<span class="text-danger-600">*</span></label>  
                  <input type="text" name="current_pincode" class="form-control" placeholder="Enter Pincode" value="{{$student_list->current_pincode}}" readonly>
                  @error('current_pincode')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>

              <h6 class="text-md text-primary-light ">Medical Information ( is Compulsory)</h6>

              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Blood Group<span class="text-danger-600">*</span></label>
                  <input type="text" name="blood_group" class="form-control" placeholder="Enter Blood Group" value="{{$student_list->blood_group}}" readonly>
                  @error('blood_group')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Identification Mark<span class="text-danger-600">*</span></label>  
                  <input type="text" name="idtification_mark" class="form-control" placeholder="Enter Identification Mark" value="{{$student_list->idtification_mark}}" readonly>
                  @error('idtification_mark')
                    <div class="text-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-4">
                            <h6 class="text-xl mb-16">Student Photo</h6>
                            <div class="">
                                 @if(!empty($student_list->photo))
                                    <img src="{{ asset($student_list->photo) }}" alt="Studentimage" class="border br-white border-width-2-px w-200-px h-200-px   object-fit-cover">
                                @else
                                     <p>No photo available.</p>
                                @endif
                            
                            </div>
                        </div>
                                <div class="col-12">
                                  <h6 class="text-md text-primary-light mb-16">Brith Certificate Atttach File  </h6>
                 
                                 @if(!empty($student_list->bith_certi))
                                    <iframe 
                                        src="{{ asset($student_list->bith_certi) }}" 
                                        class="border br-white border-width-2-px w-200-px h-200-px" 
                                        style="width: 100%; height: 500px;" 
                                        frameborder="0">
                                    </iframe>
                                    <a href="{{ asset($student_list->bith_certi) }}" target="_blank" class="btn btn-primary mt-3">View Full PDF</a>
                                @else
                                    <p>No birth certificate available.</p>
                                @endif
              </div>
            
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
