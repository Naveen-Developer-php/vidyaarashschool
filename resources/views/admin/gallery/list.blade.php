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
  <h6 class="fw-semibold mb-0">Gallery</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="{{route('dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Gallery
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">Gallery </li>
  </ul>
</div>
    
    <div class="card basic-data-table">
       
      <div class="card-body">
        <table class="table bordered-table mb-0" id="dataTable" data-page-length='10'>
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
         
      
        <div class="d-flex flex-wrap align-items-center gap-3" style="margin-left:90%">
         
          <a href="{{route('gallery_add')}}" class="btn btn-sm btn-primary-600"><i class="ri-add-line"></i> Add</a>
        </div>
      </div>
          <br>
           <thead>
                        <tr>
                           <th scope="col">Category</th>
                          <th scope="col" class="text-center">Image</th>
                          <th scope="col">Status</th>
                          <th scope="col" class="text-center">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($gallery as $data)
                        <tr>
                           <td><span class="text-md mb-0 fw-normal text-secondary-light">{{$data->gallery_name}}</span></td>
                          <td class="text-center">
                            <div class="text-center">
                                <img src="{{asset($data->thumbnail_image)}}" alt="" class="flex-shrink-0 me-12 radius-8" style="width: 100px; height: 100px; object-fit: cover;">
                            
                            </div>
                          </td>
                           
                           <!-- <td><div class="form-switch switch-primary d-flex align-items-center gap-3">
                                <input class="form-check-input" type="checkbox" role="switch" id="yes" checked="">
                                 
                            </div></td> -->
                            <td>
                                <form action="{{ route('updateGalleryStatus', $data->id) }}" method="POST" class="d-flex align-items-center gap-3">
                                    @csrf
                                    @method('PATCH')
                                    <div class="form-switch switch-primary">
                                        <input 
                                            class="form-check-input" 
                                            type="checkbox" 
                                            name="gallery_status" 
                                            value="true"
                                            {{ $data->gallery_status === 'true' ? 'checked' : '' }} 
                                            onchange="this.form.submit()"
                                        >
                                    </div>
                                </form>
                            </td>
                          <td class="text-center"> 
                            <div class="d-flex align-items-center gap-10 justify-content-center">
                                 
                                <a href="{{route('gallery_edit',$data->id)}}" type="button" class="bg-success-focus text-success-600 bg-hover-success-200 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                    <iconify-icon icon="lucide:edit" class="menu-icon"></iconify-icon>
                                </a>
                                <a type="button" href="{{route('gallery_delete',$data->id)}}" onclick="return confirm('Are you sure you want to Delete your Gallery?');"class="bg-danger-focus bg-hover-danger-200 text-danger-600 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                    <iconify-icon icon="fluent:delete-24-regular" class="menu-icon"></iconify-icon>
                                </a>
                            </div>
                          </td>
                        </tr>
                        @endforeach
                      </tbody>
        </table>
      </div>
    </div>
  </div>

  @include('admin.layouts.footer')
</main>

@include('admin.layouts.script')
</body>
</html>