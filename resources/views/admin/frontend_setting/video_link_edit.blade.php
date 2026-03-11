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
  <h6 class="fw-semibold mb-0">Edit Home Screen Video</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="{{route('dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
       Frontend
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">Edit Video</li>
  </ul>
</div>

        <div class="card h-100 p-0 radius-12">
            <div class="card-body p-24">
                <div class="row justify-content-center">
                    <div class="col-xxl-12 col-xl-12 col-lg-12">
                        <div class=" ">
                            <div class="card-body">
                            <form action="{{route('update_video',$video->id)}}" method="POST" enctype="multipart/form-data">
                            @csrf
                                <!-- Upload Image End -->
                                <div class="row gy-3">
             
                                      <div class="col-12">
                                        <div class=" h-100 p-0">
                                          <div class=" border-bottom bg-base py-16 px-24">
                                            <h6 class="text-lg fw-semibold mb-0">Home Screen Video </h6>
                                          </div>
                                          <div class="col-12">
                                            <label class="form-label">Youtube Link</label>
                                            <input type="text" name="video" class="form-control form-control-sm" value="{{$video->home_video}}">
                                            
                                              @error('video')
                                              <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror

                                          </div>
                                        </div>
                                      </div> 
                                  
                                        <div class="col-12">
                                          <button type="submit" class="btn btn-primary-600">Save</button>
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
