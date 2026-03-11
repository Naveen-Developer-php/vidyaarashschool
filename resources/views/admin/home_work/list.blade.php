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
  <h6 class="fw-semibold mb-0">Homework</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Homework
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">Homework</li>
  </ul>
</div>
    
    <div class="card basic-data-table">
      <div class="card-header">
        <h5 class="card-title mb-0">Filter</h5>
      </div>
      <div class="card-body">
        <table class="table bordered-table mb-0" id="dataTable" data-page-length='10'>
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex flex-wrap align-items-center gap-3">

          <form method="GET" action="{{ route('home_work') }}" class="d-flex align-items-center gap-2">
            @csrf
            <select class="form-select form-select-sm w-auto" name="class_id" onchange="this.form.submit()">
              <option>Select a Class</option>
              @foreach($class as $value)
              <option value="{{$value->id}}" {{ isset($classId) && $classId == $value->id ? 'selected' : '' }}>{{$value->classes}}</option>
             @endforeach
            </select>
          </form>
          
        </div>
        <div class="d-flex flex-wrap align-items-center gap-3">
         
        <a href="{{ route('home_work_list') }}" class="btn btn-sm btn-primary-600">Clear Filter</a>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-3">
         
          <a href="{{route('home_work_add')}}" class="btn btn-sm btn-primary-600"><i class="ri-add-line"></i> Add Homework</a>
        </div>
      </div>
          <br>
           <thead>
                        <tr>
                          <th scope="col" class="text-center">Class</th>
                          <th scope="col" class="text-center">Assign Date</th>
                          <th scope="col" class="text-center">Last Date</th>
                          <th scope="col" class="text-center">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($home_work as $data)
                        @php
                          $class = \App\Models\StudentClass::where('id',$data->class)->first();
                       
                        @endphp
                        <tr>
                          <td class="text-center">
                            <div class="text-center">
                                <span class="text-md mb-0 fw-normal text-secondary-light">{{$class->classes}}</span>
                              </div>
                            </div>
                          </td>
                          <td class="text-center"><span class="text-md mb-0 fw-normal text-secondary-light">{{ \Carbon\Carbon::parse($data->assign_date)->format('d-m-Y') }}</span></td>
                          <td class="text-center"><span class="text-md mb-0 fw-normal text-secondary-light">{{ \Carbon\Carbon::parse($data->submit_date)->format('d-m-Y') }}</span></td> 
                          <td class="text-center"> 
                            <div class="d-flex align-items-center gap-10 justify-content-center">
                                 <!-- <a data-bs-toggle="modal" data-bs-target="#exampleModal"  class="w-40-px h-40-px bg-primary-light text-primary-600 rounded-circle d-inline-flex align-items-center justify-content-center">
                                  <iconify-icon icon="iconamoon:eye-light"></iconify-icon>
                                </a> -->
                                <a 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#exampleModal" 
                                    data-class="{{$class->classes}}" 
                                    data-sub1="{{$data->subject1}}" 
                                    data-sub2="{{$data->subject2 ? $data->subject2 : 'No Subject Available'}}" 
                                    data-sub3="{{$data->subject3 ? $data->subject3 : 'No Subject Available'}}" 
                                    data-det1="{{$data->details1}}" 
                                    data-det2="{{ $data->details2 ? $data->details2 : 'No Details Available' }}" 
                                    data-det3="{{$data->details3 ?  $data->details3 : 'No Details Available'}}" 
                                    data-note="{{$data->notes ?? 'No Note Available'}}" 
                                    data-assign-date="{{ \Carbon\Carbon::parse($data->assign_date)->format('d-m-Y') }}" 
                                    data-submit-date="{{ \Carbon\Carbon::parse($data->submit_date)->format('d-m-Y') }}" 
                                    type="button"
                                    class="w-40-px h-40-px bg-primary-light text-primary-600 rounded-circle d-inline-flex align-items-center justify-content-center"
                                >
                                    <iconify-icon icon="iconamoon:eye-light" class="menu-icon"></iconify-icon>
                                </a>
                                <a href="{{route('home_work_edit',$data->id)}}" type="button" class="bg-success-focus text-success-600 bg-hover-success-200 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                    <iconify-icon icon="lucide:edit" class="menu-icon"></iconify-icon>
                                </a>
                                <a href="{{route('home_work_delete',$data->id)}}" onclick="return confirm('Are you sure you want to Delete your HomeWork?');" type="button" class="bg-danger-focus bg-hover-danger-200 text-danger-600 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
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

  <!-- this na view part of classes -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Home Work Details</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                     
             <div class="modal-body p-24">
                          <div class="mb-12">
                            <span class="text-secondary-light txt-sm fw-medium">Class</span>
                            <h6 class="text-primary-light fw-semibold text-md mb-0 mt-4" id="modal-class"></h6>
                        </div>
                        <div class="mb-12">
                            <span class="text-secondary-light txt-sm fw-medium" id="modal-sub1"></span>
                            <h6 class="text-primary-light fw-semibold text-md mb-0 mt-4" id="modal-det1"></h6>
                        </div>
                          <div class="mb-12">
                            <span class="text-secondary-light txt-sm fw-medium" id="modal-sub2"></span>
                            <h6 class="text-primary-light fw-semibold text-md mb-0 mt-4" id="modal-det2"></h6>
                        </div> <div class="mb-12">
                            <span class="text-secondary-light txt-sm fw-medium" id="modal-sub3"></span>
                            <h6 class="text-primary-light fw-semibold text-md mb-0 mt-4" id="modal-det3"></h6>
                        </div> 
                         <div class="mb-12">
                            <span class="text-secondary-light txt-sm fw-medium">Note</span>
                            <h6 class="text-primary-light fw-semibold text-md mb-0 mt-4" id="modal-note"></h6>
                        </div>
                         <div class="mb-12">
                            <span class="text-secondary-light txt-sm fw-medium">Assign Date</span>
                            <h6 class="text-primary-light fw-semibold text-md mb-0 mt-4" id="modal-assign-date"></h6>
                        </div>
                        <div class="mb-12">
                            <span class="text-secondary-light txt-sm fw-medium">Last Submission Date</span>
                            <h6 class="text-primary-light fw-semibold text-md mb-0 mt-4" id="modal-submit-date"></h6>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
        @include('admin.layouts.footer')
</main>
@include('admin.layouts.script')
<!-- script for view an home work classes -->
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const exampleModal = document.getElementById('exampleModal');

    exampleModal.addEventListener('show.bs.modal', (event) => {
        // Get the button that triggered the modal
        const button = event.relatedTarget;

        // Extract data from data-* attributes
        const className = button.getAttribute('data-class');
        const note = button.getAttribute('data-note');
        const assignDate = button.getAttribute('data-assign-date');
        const submitDate = button.getAttribute('data-submit-date');
        const sub1 = button.getAttribute('data-sub1');
        const sub2 = button.getAttribute('data-sub2');
        const sub3 = button.getAttribute('data-sub3');
        const det1 = button.getAttribute('data-det1');
        const det2 = button.getAttribute('data-det2');
        const det3 = button.getAttribute('data-det3');


        // Update the modal content
        document.getElementById('modal-class').textContent = className;
        document.getElementById('modal-note').textContent = note;
        document.getElementById('modal-assign-date').textContent = assignDate;
        document.getElementById('modal-submit-date').textContent = submitDate;
        document.getElementById('modal-sub1').textContent = sub1;
        document.getElementById('modal-sub2').textContent = sub2;
        document.getElementById('modal-sub3').textContent = sub3;
        document.getElementById('modal-det1').textContent = det1;
        document.getElementById('modal-det2').textContent = det2;
        document.getElementById('modal-det3').textContent = det3;

    });
});

</script>

</body>
</html>