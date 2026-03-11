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
  <h6 class="fw-semibold mb-0">Add Fees Due</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Fees Due
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">Add Fees Due</li>
  </ul>
</div>

        <div class="card h-100 p-0 radius-12">
            <div class="card-body p-24">
                <div class="row justify-content-center">
                    <div class="col-xxl-12 col-xl-12 col-lg-12">
                        <div class=" ">
                            <div class="card-body">
                            <form action="{{route('save_fees')}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <!-- Upload Image End -->
                                <div class="row gy-3">
         
                                <div class="col-6">
                                    <label for="depart" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Select a Class <span class="text-danger-600">*</span>
                                    </label>
                                    <select class="form-control radius-8 form-select" id="depart" name="classes" value="{{ !empty(old('classes')) ? old('classes') : '' }}">
                                        <option value="">Select The Classes</option>
                                        @foreach($class as $fee)
                                            <option value="{{ $fee->id }}">{{ $fee->classes }}</option>
                                        @endforeach
                                    </select>
                                    @error('classes')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                        <div class="col-6">
                                            <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Academic Fees <span class="text-danger-600">*</span></label>  
                                            <input type="number" name="yearly_fees" class="form-control" placeholder="Enter Academic Fees Amount" value="{{ !empty(old('yearly_fees')) ? old('yearly_fees') : '' }}">
                                            @error('yearly_fees')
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
