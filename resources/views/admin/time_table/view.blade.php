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
  <h6 class="fw-semibold mb-0">Time Table Details</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Time Table Details
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">Time Table Details</li>
  </ul>
</div>
         <div class="card h-100 p-0 radius-12" style="border-color: #fff;" >
            <div class="card-body p-24">
                <div class="row justify-content-center">
                    <div class="col-xxl-12 col-xl-12 col-lg-12">
                        <div class=" ">
                           <div class=" d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex flex-wrap align-items-center gap-5 ">
        <form method="GET" action="{{ route('time_table') }}" class="d-flex align-items-center gap-2">
            @csrf
            <select class="form-select form-select-sm w-auto" name="class_id" onchange="this.form.submit()">
              <option>Select a Class</option>
              @foreach($classes as $value)
              <option value="{{$value->id}}" {{ isset($classId) && $classId == $value->id ? 'selected' : '' }}>{{$value->classes}}</option>
             @endforeach
            </select>
          </form>
          <div class="d-flex flex-wrap align-items-center gap-3">
         
         <a href="{{ route('time_table_list') }}" class="btn btn-sm btn-primary-600">Clear Filter</a>
         </div>
           
        </div>
         
      </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br><br>
      
        <div class="card h-100 p-0 radius-12" id="invoice">
            <div class="card-body p-24">
                <div class="row justify-content-center">
                  <h6 class="fw-semibold mb-0">Time Table</h6>
                    <div class="col-xxl-12 col-xl-12 col-lg-12">
                        <div class=" ">
                            <div class="card-body">
                                
                                <!-- Upload Image End -->
                                 <div class="row gy-3">
             
              


<!--<table class="table basic-border-table mb-0">-->
<!--    <thead>-->
<!--        <tr>-->
<!--            <th colspan="8"><h3><b>{{ $class_name ?? "" }}</b></h3></th> <!-- Display class name here -->-->
<!--        </tr>-->
<!--    </thead>-->
<!--    @foreach($time_table->groupBy('day') as $day => $entries)-->
        <!-- First row: show the day and times -->
<!--        <thead>-->
<!--            <tr>-->
<!--                <th colspan="8"><b>{{ $day }}</b></th>-->
<!--            </tr>-->
<!--            <tr>-->
<!--                <td><b>Time:</b></td>-->
<!--                <td><b>{{ $entries->first()->time1 }}</b></td>-->
<!--                <td><b>{{ $entries->first()->time2 }}</b></td>-->
<!--                <td><b>{{ $entries->first()->time3 }}</b></td>-->
<!--                <td><b>{{ $entries->first()->time4 }}</b></td>-->
<!--                <td><b>{{ $entries->first()->time5 }}</b></td>-->
<!--                <td><b>{{ $entries->first()->time6 }}</b></td>-->
<!--                <td><b>{{ $entries->first()->time7 }}</b></td>-->
<!--                <td><b>{{ $entries->first()->time8 }}</b></td>-->
<!--            </tr>-->
<!--        </thead>-->
        
        <!-- Second row: show the subjects for each time slot -->
<!--        <tbody>-->
<!--            <tr>-->
<!--                <td><b>Subjects:</b></td>-->
<!--                @foreach($entries as $entry)-->
<!--                    <td>{{ $entry->subject1 }}</td>-->
<!--                    <td>{{ $entry->subject2 }}</td>-->
<!--                    <td>{{ $entry->subject3 }}</td>-->
<!--                    <td>{{ $entry->subject4 }}</td>-->
<!--                    <td>{{ $entry->subject5 }}</td>-->
<!--                    <td>{{ $entry->subject6 }}</td>-->
<!--                    <td>{{ $entry->subject7 }}</td>-->
<!--                     <td>{{ $entry->subject8 }}</td>-->
<!--                @endforeach-->
<!--            </tr>-->
<!--        </tbody>-->
<!--    @endforeach-->
<!--</table>-->


<table class="table basic-border-table mb-0">
    <thead>
        <tr>
            <th colspan="8"><h3><b>{{ $class_name ?? "" }}</b></h3></th> <!-- Display class name here -->
        </tr>
    </thead>
    @foreach($time_table->groupBy('day') as $day => $entries)
        <!-- First row: show the day -->
        <thead>
            <tr>
                <th colspan="8"><b>{{ $day }}</b></th>
            </tr>
            <tr>
                <td><b>Time:</b></td>
                @foreach(range(1, 8) as $i)
                    @php
                        $timeKey = "time$i";
                        $timeValue = $entries->first()->$timeKey ?? null;
                    @endphp
                    @if(!empty($timeValue))
                        <td><b>{{ $timeValue }}</b></td>
                    @endif
                @endforeach
            </tr>
        </thead>
        
        <!-- Second row: show the subjects -->
        <tbody>
            <tr>
                <td><b>Subjects:</b></td>
                @foreach(range(1, 8) as $i)
                    @php
                        $subjectKey = "subject$i";
                        $subjectValue = $entries->first()->$subjectKey ?? null;
                    @endphp
                    @if(!empty($subjectValue))
                        <td>{{ $subjectValue }}</td>
                    @endif
                @endforeach
            </tr>
        </tbody>
    @endforeach
</table>

             <button type="button" class="btn btn-sm btn-danger radius-8 d-inline-flex align-items-center gap-1 w-auto" onclick="printInvoice()">
            <iconify-icon icon="basil:printer-outline" class="text-xl"></iconify-icon>
            Print
          </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
             
        </div>
    </div>
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">View Time Table</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                     
             <div class="row justify-content-center px-20 py-20" >
                 
                    <div class="col-xxl-12 col-xl-12 col-lg-12">
                        <div class=" ">
                            <div class="card-body">
                                
                                <!-- Upload Image End -->
                                 <div class="row gy-3">
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Your Academic Fees <span class="text-danger-600">*</span></label>
                  <input type="number" name="#0" class="form-control" placeholder="Enter Your Academic Fees" required>
                 
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Payment Date <span class="text-danger-600">*</span></label>  
                  <input type="date" name="#0" class="form-control" placeholder="Enter Registration No" required>
                 
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Concession Fees <span class="text-danger-600">*</span></label>
                  <input type="number" name="#0" class="form-control" placeholder="Concession Fees" required>
                 
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Remaining Fees <span class="text-danger-600">*</span></label>
                  <input type="number" name="#0" class="form-control" placeholder="Remaining Fees" required>
                 
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Payment Period <span class="text-danger-600">*</span></label>  
                  <div class="d-flex align-items-center gap-2">
            
            <select class="form-select form-select-sm ">
              <option>Select Payment Period</option>
              <option>Frist Term</option>
              <option>Second Term</option>
              <option>Third Term</option>
              <option>Others</option>  
            </select>
          </div>
              </div>
               
              
               
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Paid Fees Payment<span class="text-danger-600">*</span></label>
                  <input type="number" name="#0" class="form-control" placeholder="Enter Paid Fees Payment" required>
                 
              </div>
             
              <div class="col-6">
               <label for="depart" class="form-label fw-semibold text-primary-light text-sm mb-8">Payment Method<span class="text-danger-600">*</span> </label>
                                        <select class="form-select form-select-sm ">
              <option>Select Payment Method</option>
              <option>Cash</option>
              <option>Online</option>
              
            </select>
                 
              </div>
              <div class="col-6">
               <label for="depart" class="form-label fw-semibold text-primary-light text-sm mb-8">Balance Amount<span class="text-danger-600">*</span> </label>
                                        <input type="text" name="#0" class="form-control" placeholder="Balance Amount" required>
                 
              </div>
               <div class="d-flex flex-wrap align-items-center gap-3">
         
          <a class="btn btn-sm btn-primary-600"> Save</a>
        </div>
               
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
