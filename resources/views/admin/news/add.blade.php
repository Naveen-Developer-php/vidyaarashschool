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
  <h6 class="fw-semibold mb-0">Add News</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="{{route('dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        News
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">Add News</li>
  </ul>
</div>

        <div class="card h-100 p-0 radius-12">
            <div class="card-body p-24">
                <div class="row justify-content-center">
                    <div class="col-xxl-12 col-xl-12 col-lg-12">
                        <div class=" ">
                            <div class="card-body">
                            <form action="{{route('save_news')}}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <!-- Upload Image End -->
                                <div class="row gy-3">
              
             
              
                                            <div class="col-12">
                                                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">News Name<span class="text-danger-600">*</span></label>  
                                                <input type="text" name="news_name" class="form-control" placeholder="Enter News Name" value="{{ !empty(old('news_name')) ? old('news_name') : '' }}">
                                                @error('news_name')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <div class="col-12">
                                                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter a Description<span class="text-danger-600">*</span></label> 
                                                <textarea name="description" class="form-control" rows="12" cols="100" placeholder="Enter a description...">{{ !empty(old('description')) ? old('description') : '' }}</textarea>
                                                @error('description')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                                <div class="col-12">
                                                    <div class="card h-100 p-0">
                                                        <div class="card-header border-bottom bg-base py-16 px-24">
                                                        <h6 class="text-lg fw-semibold mb-0">Thumbnail Image Upload <span style="color:red; font-size: 12px;">size 500px*500px</span></h6>
                                                        </div>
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
                                                                    <input id="upload-file" type="file"  accept=".jpg, .jpeg, .png" hidden=""  name="news_image" value="{{ !empty(old('news_image')) ? old('news_image') : '' }}">
                                                                    @error('news_image')
                                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                                    @enderror
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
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
