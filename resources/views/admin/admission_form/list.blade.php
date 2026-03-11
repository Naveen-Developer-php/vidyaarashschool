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
  <h6 class="fw-semibold mb-0">Admission</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="{{route('dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Admission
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
                           <th scope="col">Name</th>
                          <th scope="col">Enquiry Date</th>
                          <th scope="col" class="text-center">Mobile Number</th>
                          <th scope="col" class="text-center">Status</th>
                          <th scope="col" class="text-center">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($admission as $data)
                        <tr>
                           <td><span class="text-md mb-0 fw-normal text-secondary-light">{{$data->name}}</span></td>
                           <!-- <td><span class="text-md mb-0 fw-normal text-secondary-light">{{$data->created_at}}</span></td> -->
                           <td><span class="text-md mb-0 fw-normal text-secondary-light">{{$data->created_at->format('d-m-Y')}}</span></td>
                           <td class="text-center"><span class="text-md mb-0 fw-normal text-secondary-light">{{$data->mobile_no}}</span></td> 
                            <td class="text-center"><span class="text-md mb-0 fw-normal text-secondary-light">
                                <form action="{{ route('update_status', $data->id) }}" method="POST">
                                    @csrf
                                    @method('POST') <!-- Optional if using POST -->
                                    <select name="admission_status" class="form-select form-select-sm w-auto ps-12 py-6 radius-12 h-40-px" onchange="this.form.submit()">
                                        <option value="{{$data->admission_status}}" selected>{{$data->admission_status}}</option>
                                        @if($data->admission_status == "Accept")
                                        <option value="Reject">Reject</option>
                                        @else
                                                                                <option value="Accept">Accept</option>
                                        @endif                                        
                                    </select>
                                </form>
                            </td> 
                          <td class="text-center"> 
                            <div class="d-flex align-items-center gap-10 justify-content-center">
                                 
                                <a href="{{route('admission_view',$data->id)}}" type="button" class="bg-success-focus text-success-600 bg-hover-success-200 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                    <iconify-icon icon="iconamoon:eye-light" class="menu-icon"></iconify-icon>
                                </a>
                                <a href="{{route('admission_delete',$data->id)}}" onclick="return confirm('Are you sure you want to Delete your admission?');" type="button" class="bg-danger-focus bg-hover-danger-200 text-danger-600 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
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
<script>
  let table = new DataTable('#dataTable');
</script>
</body>
</html>