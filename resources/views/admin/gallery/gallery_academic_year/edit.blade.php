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
  <h6 class="fw-semibold mb-0">Edit Gallery Academic Year
</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="{{route('dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
       Gallery Academic Year

      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">Edit Gallery Academic Year
</li>
  </ul>
</div>

        <div class="card h-100 p-0 radius-12">
            <div class="card-body p-24">
                <div class="row justify-content-center">
                    <div class="col-xxl-12 col-xl-12 col-lg-12">
                        <div class=" ">
                            <div class="card-body">
                            <form action="{{route('update_gallery_academic',$gallery_academic_year->id)}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <!-- Upload Image End -->
                                <div class="row gy-3">
                                    <div class="col-12">
                                        <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Academic Year<span class="text-danger-600">*</span></label>  
                                        <input type="text" name="gallery_academic_year" class="form-control" placeholder="Enter Academic Year" value="{{$gallery_academic_year->gallery_acedamic_year}}">
                                        @error('gallery_academic_year')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary-600">Save</button>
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
