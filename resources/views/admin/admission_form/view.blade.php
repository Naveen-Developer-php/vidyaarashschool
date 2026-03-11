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
  <h6 class="fw-semibold mb-0">Admission Info</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="{{route('dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Admission Info
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">Admission Info</li>
  </ul>
</div>

        <div class="card h-100 p-0 radius-12"  id="invoice">
            <div class="card-body p-24">
                <div class="row justify-content-center">
                    <div class="col-xxl-12 col-xl-12 col-lg-12">
                        <div class=" ">
                            <div class="card-body">
                                
                                <!-- Upload Image End -->
                                <div class="row gy-3">
 
              <div class="col-12">
                  
                   <div class="user-grid-card position-relative border radius-16 overflow-hidden bg-base h-100">
                    
                    <div class="pb-24 ms-16 mb-24 me-16  ">
                        
                        <div class="mt-24">
                            <h6 class="text-xl mb-10">Admission  Info <button type="button" class="btn btn-sm btn-primary radius-8 d-inline-flex align-items-center gap-1" onclick="printInvoice()">
            <iconify-icon icon="basil:printer-outline" class="text-xl"></iconify-icon>
            Print
          </button> </h6>
                            <hr class=" mb-10">
                            <ul>
                                <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md text-primary-light">Name</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->name}}</span>
                                </li>
                                 <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md text-primary-light">Surname</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->surname}}</span>
                                </li>
                                <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md text-primary-light">Father Name</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->fateher_name}}</span>
                                </li>
                                <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md text-primary-light">Mother Name</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->mother_name}}</span>
                                </li>
                                <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md text-primary-light">Aadhar Card No</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->aadhar_no}}</span>
                                </li>
                                <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md text-primary-light">Date of Brith</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->dob}}</span>
                                </li>
                                <h6 class="text-xl mb-10">Place of Brith</h6>
                                <hr class=" mb-10">
                                <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md text-primary-light">City</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->birth_city}}</span>
                                </li>
                                <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md text-primary-light">District</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->birth_district}}</span>
                                </li>
                                <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md text-primary-light">State</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->birth_state}}</span>
                                </li>
                                <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md text-primary-light">Physical Problems / Disability (if any)</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->disability}}</span>
                                </li>
                                <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md text-primary-light">Religion</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->religion}}</span>
                                </li>
                                <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md text-primary-light">Mother Tongue</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->mother_tongue}}</span>
                                </li>
                                <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md text-primary-light">Caste</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->caste}}</span>
                                </li>
                                <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md text-primary-light">Category</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->category}}</span>
                                </li>
                                <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md text-primary-light">Name of the School Last Attened</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->last_school_attened}}</span>
                                </li>
                                <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md text-primary-light">Standard to Which admission as soughr</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->standard}}</span>
                                </li>
                                <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md text-primary-light">Residential Address</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->registerd_address}}</span>
                                </li>
                                 <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md text-primary-light"> Mobile No</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->mobile_no}}</span>
                                </li>
                                 <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md text-primary-light"> Land line No</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->lanline_no}}</span>
                                </li>
                                <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md text-primary-light"> Email</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->email}}</span>
                                </li>
                                <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md text-primary-light">City</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->current_city}}</span>
                                </li>
                                <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md text-primary-light">District</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->current_district}}</span>
                                </li>
                                <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md text-primary-light">State</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->current_state}}</span>
                                </li>
                                <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md  text-primary-light">Pincode</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->current_pincode}}</span>
                                </li>
                                <h6 class="text-xl mb-10">Medical Information</h6>
                                <hr class=" mb-10">
                                <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md text-primary-light"> Blood Group</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->blood_group}}</span>
                                </li>
                                <li class="d-flex align-items-center gap-1 mb-12">
                                    <span class="w-30 text-md  text-primary-light"> Identification Mark</span>
                                    <span class="w-70 text-secondary-light fw-medium">: {{$admission->idtification_mark}}</span>
                                </li>
                                
                            </ul>
                            
                       </div></div>
                        
                    </div>

                </div>                  
                        <div class="col-4">
                            <h6 class="text-xl mb-16">Student Photo</h6>
                            <div class="   ">
                                <img src="{{ asset($admission->photo) }}" alt="Studentimage" class="border br-white border-width-2-px w-200-px h-200-px   object-fit-cover">
                            
                            </div>
                        </div>
                        <!-- <div class="col-4">
                            <h6 class="text-xl mb-16"> Student Birth Certificate</h6>
                            <div class="   ">
                                <img src="{{ asset($admission->bith_certi) }}" alt="BirthCerti" class="border br-white border-width-2-px w-200-px h-200-px   object-fit-cover">
                            
                            </div>
                        </div> -->
                        <div class="col-4">
                            <h6 class="text-xl mb-16">Student Birth Certificate</h6>
                            <div>
                                @if(pathinfo($admission->bith_certi, PATHINFO_EXTENSION) === 'pdf')
                                    <!-- Render PDF Viewer -->
                                    <iframe 
                                        src="{{ asset($admission->bith_certi) }}" 
                                        class="border br-white border-width-2-px w-200-px h-200-px" 
                                        style="width: 100%; height: 500px;" 
                                        frameborder="0">
                                    </iframe>
                                    <a href="{{ asset($admission->bith_certi) }}" target="_blank" class="btn btn-primary mt-3">View Full PDF</a>
                                @else
                                    <!-- Render Image Viewer -->
                                    <img 
                                        src="{{ asset($admission->bith_certi) }}" 
                                        alt="BirthCerti" 
                                        class="border br-white border-width-2-px w-200-px h-200-px object-fit-cover">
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
    </div>
  
    @include('admin.layouts.footer')
  </main>
  
  @include('admin.layouts.script')


<script>
    // ================== Image Upload Js Start ===========================
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview').css('background-image', 'url('+e.target.result +')');
                $('#imagePreview').hide();
                $('#imagePreview').fadeIn(650);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    $("#imageUpload").change(function() {
        readURL(this);
    });
    // ================== Image Upload Js End ===========================
</script>

</body>
</html>
