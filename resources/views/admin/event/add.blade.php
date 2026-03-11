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
  <h6 class="fw-semibold mb-0">Add Event</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Event
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">Add Event</li>
  </ul>
</div>

        <div class="card h-100 p-0 radius-12">
            <div class="card-body p-24">
                <div class="row justify-content-center">
                    <div class="col-xxl-12 col-xl-12 col-lg-12">
                        <div class=" ">
                            <div class="card-body">
                                
                            <form action="{{route('create_event')}}" method="POST" enctype="multipart/form-data">
                            @csrf
                                <div class="row gy-3">
              
             
              
              <div class="col-12">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Event Name<span class="text-danger-600">*</span></label>  
                <input type="text" name="event_name" class="form-control" placeholder="Enter Event Name" value="{{ !empty(old('event_name')) ? old('event_name') : '' }}" required>
                                        @error('event_name')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                 
              </div>
              <div class="col-6">
                 
                                        <label for="depart" class="form-label fw-semibold text-primary-light text-sm mb-8">Select a Status<span class="text-danger-600">*</span> </label>
                                        <select class="form-control radius-8 form-select" id="depart" name="event_status" required>
                                             
                                            <option value="Upcoming">Upcoming</option>
                                            <option value="Finish">Finish</option>
                                             
                                        </select>
                                        @error('event_status')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                     
                 
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Event Date<span class="text-danger-600">*</span></label>  
                  <input type="date" class="form-control" placeholder="Enter Event Date" value="{{old('event_date')}}" name="event_date" min="{{ now()->toDateString() }}" required>
                  @error('event_date')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
              </div>
               
               <div class="col-12">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter a Description<span class="text-danger-600">*</span></label> 
                 <textarea class="form-control" rows="4" cols="50" name="description" placeholder="Enter a description..." required>{{old('description')}}</textarea>
               </div>
               
           
               <div class="col-12">
                                        <div class="card h-100 p-0">
                                            <div class="card-header border-bottom bg-base py-16 px-24">
                                            <h6 class="text-lg fw-semibold mb-0">Thumbnail Image Upload*</h6>
                                            <span class="text-danger fw-semibold">(Only .png .jpg .jpeg files are allowed, maximum size 2MB)</span><br>
                                            <span class="text-danger fw-semibold">( Size 500 x 500 )</span>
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
                                                    <input id="upload-file" type="file" accept=".jpg, .jpeg, .png" hidden="" name="thumbnail_image" value="{{ !empty(old('thumbnail_image')) ? old('thumbnail_image') : '' }}" required>
                                                    @error('thumbnail_image')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div> 
                            
                                    <div class="col-12">
    <div class="card h-100 p-0">
        <div class="card-header border-bottom bg-base py-16 px-24">
            <h6 class="text-lg fw-semibold mb-0">Upload With image preview </h6>
            <span class="text-danger fw-semibold">(Only .png .jpg .jpeg files are allowed, maximum size 2MB)</span><br>
            <span class="text-danger fw-semibold">( Size 500 x 500 )</span>
        </div>
        <div class="card-body p-24">
            <div class="upload-image-wrapper d-flex align-items-center gap-3 flex-wrap">
                <div class="uploaded-imgs-container d-flex gap-3 flex-wrap"></div>

                <label class="upload-file-multiple h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 bg-hover-neutral-200 d-flex align-items-center flex-column justify-content-center gap-1" for="upload-file-multiple">
                    <iconify-icon icon="solar:camera-outline" class="text-xl text-secondary-light"></iconify-icon>
                    <span class="fw-semibold text-secondary-light">Upload</span>
                    <input id="upload-file-multiple" type="file" accept=".jpg, .jpeg, .png" name="image[]" value="{{ !empty(old('image')) ? old('image') : '' }}" multiple required>
                </label>

                @error('image')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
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
