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
  <h6 class="fw-semibold mb-0">Add Circular</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Circular
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">Add Circular</li>
  </ul>
</div>

        <div class="card h-100 p-0 radius-12">
            <div class="card-body p-24">
                <div class="row justify-content-center">
                    <div class="col-xxl-12 col-xl-12 col-lg-12">
                        <div class=" ">
                            <div class="card-body">
                            <form action="{{route('create_circular')}}" method="POST" enctype="multipart/form-data">
                              @csrf
                                <!-- Upload Image End -->
                                <div class="row gy-3">
              
             
              
                                      <div class="col-12">
                                        <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Circular<span class="text-danger-600">*</span></label>  
                                          <input type="text" class="form-control" name="circular_title" placeholder="Enter Circular Name" value="{{old('circular_title')}}" required>
                                          @error('circular_title')
                                            <div class="text-danger">{{ $message }}</div>
                                          @enderror
                                      </div>
                                      
                                      <div class="col-12">
                                        <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Circular Date<span class="text-danger-600">*</span></label>  
                                          <input type="date" class="form-control" name="circular_date" min="{{ now()->toDateString() }}" placeholder="Enter Event Name" value="{{old('circular_date')}}" required>
                                          @error('circular_date')
                                            <div class="text-danger">{{ $message }}</div>
                                          @enderror
                                      </div>
                                    
                                      <div class="col-12">
                                        <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter a Description<span class="text-danger-600">*</span></label> 
                                        <textarea class="form-control" rows="10" name="description" cols="100" placeholder="Enter a description..." required>{{old('description')}}</textarea>
                                        @error('description')
                                            <div class="text-danger">{{ $message }}</div>
                                          @enderror
                                      </div>
              
              
                                </div> 
             <br>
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
