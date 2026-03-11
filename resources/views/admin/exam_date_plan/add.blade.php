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
  <h6 class="fw-semibold mb-0">Add Exam Start & End Date
</h6>
   
</div>

        <div class="card h-100 p-0 radius-12">
            <div class="card-body p-24">
                <div class="row justify-content-center">
                    <div class="col-xxl-12 col-xl-12 col-lg-12">
                        <div class=" ">
                            <div class="card-body">
                            <form action="{{route('save_exam_plan')}}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <!-- Upload Image End -->
                                <div class="row gy-3">
                                    <div class="col-12">
                                      <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Class<span class="text-danger-600">*</span></label>  
                                        <select class="form-control radius-8 form-select" id="depart" name="classes" value="{{ !empty(old('classes')) ? old('classes') : '' }}">
                                              <option value="">Select The Classes</option>
                                              @foreach($class as $fee)
                                                  <option value="{{ $fee->id }}">{{ $fee->classes }}</option>
                                              @endforeach
                                              @error('classes')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                              @enderror
                                          </select>
                                      
                                    </div>
                                    <div class="col-6">
                                      <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Start Date<span class="text-danger-600">*</span></label>  
                                        <input type="date" name="exam_start_date" class="form-control" placeholder="Enter Academic Year" min="{{ now()->toDateString() }}" value="{{ !empty(old('exam_start_date')) ? old('exam_start_date') : '' }}">
                                        @error('exam_start_date')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                              @enderror
                                    </div>
                                    <div class="col-6">
                                      <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">End Date<span class="text-danger-600">*</span></label>  
                                        <input type="date" name="exam_end_date" class="form-control" placeholder="Enter Academic Year" min="{{ now()->toDateString() }}" value="{{ !empty(old('exam_end_date')) ? old('exam_end_date') : '' }}">
                                        @error('exam_end_date')
                                                <div class="alert alert-danger">{{ $message }}</div>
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


</body>
</html>
