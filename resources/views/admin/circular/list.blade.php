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
  <h6 class="fw-semibold mb-0">Circular</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
       Circular
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">Circular</li>
  </ul>
</div>
    
    <div class="card basic-data-table">
      
      <div class="card-body">
        <table class="table bordered-table mb-0" id="dataTable" data-page-length='10'>
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
        
        
        <div class="d-flex flex-wrap align-items-center gap-3" style="margin-left:85%">
         
          <a href="{{route('add_circular')}}" class="btn btn-sm btn-primary-600"><i class="ri-add-line"></i>Add Circular</a>
        </div>
      </div>
          <br>
           <thead>
                        <tr>
                           <th scope="col">Circular</th>
                          <th scope="col" class="text-center">Date</th>
                          <th scope="col" class="text-center">Descrpition</th>
                          <th scope="col" class="text-center">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                      @foreach($circular as $circulars)
                        <tr>
                           <td ><span class="text-md mb-0 fw-normal text-secondary-light">{{$circulars->circular_title}}</span></td>
                           
                          <td class="text-center"><span class="text-md mb-0 fw-normal text-secondary-light">{{ \Carbon\Carbon::parse($circulars->circular_date)->format('d-m-Y') }}</span></td>
                           
                            
                           <td class="text-center"><span class="text-md mb-0 fw-normal text-secondary-light">{{\Illuminate\Support\Str::limit($circulars->description, 15)}}</span></td>
                           
                          <td class="text-center"> 
                            <div class="d-flex align-items-center gap-10 justify-content-center">
                                 
                                <a href="{{route('edit_circular',$circulars->id)}}" type="button" class="bg-success-focus text-success-600 bg-hover-success-200 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                    <iconify-icon icon="lucide:edit" class="menu-icon"></iconify-icon>
                                </a>
                                <a href="{{route('delete_circular',$circulars->id)}}" onclick="return confirm('Are you sure you want to Delete your Circular?');" type="button" class="bg-danger-focus bg-hover-danger-200 text-danger-600 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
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