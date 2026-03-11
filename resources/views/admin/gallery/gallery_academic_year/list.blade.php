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
  <h6 class="fw-semibold mb-0">Gallery Academic Year</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="{{route('dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Gallery Academic Year
      </a>
    </li>
     
  </ul>
</div>
    
    <div class="card basic-data-table">
       
      <div class="card-body">
        <table class="table bordered-table mb-0" id="dataTable" data-page-length='10'>
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
      </div>
          <br>
           <thead>
                        <tr>
                          <th scope="col"  class="text-center">
                                S.L
                          </th>
                           <th scope="col" class="text-center">Gallery Academic Year</th>
                          <th scope="col" class="text-center">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                            <td class="text-center">
                                <div >
                                    {{$gallery_academic_year->id}}
                                </div>
                            </td>
                           <td class="text-center"><span class="text-md mb-0 fw-normal text-secondary-light">{{$gallery_academic_year->gallery_acedamic_year}}</span></td>
                           
                          <td class="text-center"> 
                            <div class="d-flex align-items-center gap-10 justify-content-center">
                               
                                <a href="{{route('edit_gallery_academic',$gallery_academic_year->id)}}" type="button" class="bg-success-focus text-success-600 bg-hover-success-200 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                    <iconify-icon icon="lucide:edit" class="menu-icon"></iconify-icon>
                                </a>
                            </div>
                          </td>
                        </tr>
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