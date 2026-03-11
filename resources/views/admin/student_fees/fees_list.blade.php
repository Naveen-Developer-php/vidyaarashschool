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
  <h6 class="fw-semibold mb-0">Fees Details</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Fees Details
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">Fees Details</li>
  </ul>
</div>
         <div class="card h-100 p-0 radius-12" style="border-color: #fff;">
            <div class="card-body p-24">
                <div class="row justify-content-center">
                    <div class="col-xxl-12 col-xl-12 col-lg-12">
                        <div class=" ">
                            <form action="{{ route('search_student') }}" method="get">
                                <div class=" d-flex flex-wrap align-items-center justify-content-between gap-3">
                                    <div class="d-flex flex-wrap align-items-center gap-5 ">
                                        <div class="d-flex align-items-center gap-2">
                                            
                                            <select class="form-select form-select-sm w-auto" name="class_id" required>
                                            <option>Select a Class</option>
                                            @foreach($class as $value)
                                            <option value="{{$value->id}}">{{$value->classes}}</option>
                                            @endforeach
                                            </select>
                                        </div>
                                        <div class="d-flex align-items-center gap-5">
                                            <div class="icon-field">
                                                <input type="text" name="mobile_no" class="form-control form-control-sm w-auto" placeholder="Mobile Number" >
                                                <span class="icon">
                                                <iconify-icon icon="ion:search-outline"></iconify-icon>
                                                </span>
                                            </div>
                                            <div class="icon-field">
                                                <input type="text" name="register_number" class="form-control form-control-sm w-auto" placeholder="Admission Number">
                                                <span class="icon">
                                                <iconify-icon icon="ion:search-outline"></iconify-icon>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-wrap align-items-center gap-3">
                                    
                                        <button type="submit" class="btn btn-sm btn-primary-600">Search</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br><br>
        @if($student)
        @php
          $class = \App\Models\StudentClass::where('id',$student->standard)->first();
          $fess_details = \App\Models\Fees::where('classes',$student->standard)->first();
          $check_payment = \App\Models\PaymentDetails::where('student_id',$student->id)->where('class',$student->standard)->orderby('created_at','desc')->first();
        @endphp
        <div class="card h-100 p-0 radius-12">
            <div class="card-body p-24">
                <div class="row justify-content-center">
                  <h6 class="fw-semibold mb-0">Student Details</h6>
                    <div class="col-xxl-12 col-xl-12 col-lg-12">
                        <div class=" ">
                            <div class="card-body">
                                
                                <!-- Upload Image End -->
                                 <div class="row gy-3">
             
              
                                <table class="table basic-border-table mb-0">
                
                <tbody>
                  <tr>
                    <td>
                      <b>Profile Image:<b>
                    </td>
                     
                    <td> <div class="mb-24 mt-16">
                                    <div class="avatar-upload">
                                        <div class="avatar-edit position-absolute bottom-0 end-0 me-24 mt-16 z-1 cursor-pointer">
                                            <label for="imageUpload" class="w-32-px h-32-px d-flex justify-content-center align-items-center bg-primary-50 text-primary-600 border border-primary-600 bg-hover-primary-100 text-lg rounded-circle">
                                                <iconify-icon icon="solar:camera-outline" class="icon"></iconify-icon>
                                            </label>
                                        </div>
                                        <div class="avatar-preview">
                                        @if($student->photo)
                                        <img id="imagePreview" src="{{ asset($student->photo) }}" alt="Profile Image" style="width:300px; height:150px; border-radius:100%;">
                                        @endif
                                        </div>
                                    </div>
                                </div></td>
                    
                  </tr>
                  <tr>
                    <td>
                      <b>Name :<b>
                    </td>
                     
                    <td>{{$student->name}}</td>
                    
                  </tr>
                  <tr>
                   <td>
                      <b>Admission Number :<b>
                    </td>
                     
                    <td>{{$student->register_number}}</td>
                    
                  </tr>
                  <tr>
                     <td>
                      <b>Mobile Number :<b>
                    </td>
                     
                    <td>{{$student->mobile_no}}</td>
                    
                  </tr>
                 <tr>
                     <td>
                      <b>Class  :<b>
                    </td>
                     
                    <td>{{$class->classes}}</td>
                    
                  </tr>
               <tr>
                     <td>
                      <b>Father's Name  :<b>
                    </td>
                     
                    <td>{{$student->father_name}}</td>
                    
                  </tr>
                  <tr>
                     <td>
                      <b>Mother's Name  :<b>
                    </td>
                     
                    <td>{{$student->mother_name}}</td>
                    
                  </tr>
                   
                   
                </tbody>
              </table>
              <button type="button" class="btn btn-primary text-sm btn-sm px-12 py-12 w-auto radius-8 d-flex align-items-center gap-2 mb-32" data-bs-toggle="modal" data-bs-target="#exampleModal">
                            
                            Payment
                        </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
             
        </div>


        <!-- payment parts -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Fees Details</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                     
             <div class="row justify-content-center px-20 py-20" >
                 
                    <div class="col-xxl-12 col-xl-12 col-lg-12">
                        <div class=" ">
                            <div class="card-body">
                                
                            <form action="{{route('add_student_payment')}}" method="POST" enctype="multipart/form-data">
                            @csrf
                                 <div class="row gy-3">
                  <input type="hidden" name="class" class="form-control"  value="{{$student->standard}}" readonly>
                  <input type="hidden" name="student_id" class="form-control"  value="{{$student->id}}" readonly>
                      <div class="col-6">
                  <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Recepit Number  <span class="text-danger-600">*</span></label>
                    <input type="text" name="recepit_no" class="form-control" placeholder="Recepit no" required>
                </div>
              @if($check_payment)                    
                <input type="hidden" name="total_fees" id="total_amount" class="form-control"  value="{{$check_payment->balance_fees_amount}}" readonly>
                <div class="col-6">
                  <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Your Academic Fees <span class="text-danger-600">*</span></label>
                    <input type="number" name="total_fees" class="form-control"  value="{{$fess_details->yearly_fees ?? ""}}" readonly>
                </div>
              @else
                <div class="col-6">
                  <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Your Academic Fees <span class="text-danger-600">*</span></label>
                    <input type="number" name="total_fees" id="total_amount" class="form-control"  value="{{$fess_details->yearly_fees ?? ""}}" readonly>
                </div>
              @endif
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Payment Date <span class="text-danger-600">*</span></label>  
                  <input type="date" name="payment_date" class="form-control" value="{{ \Carbon\Carbon::now()->format('d-m-Y') }}" >
                 
              </div>
                <div class="col-6">
                  <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Concession Fees  <span class="text-danger-600">(Optional)</span></label>
                    <input type="number" name="concession_fees" id="concession_fees" class="form-control" placeholder="Concession Fees">
                </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Remaining Fees <span class="text-danger-600">*</span></label>
                  <input type="number" name="remaing_fees" id="remaining_amount" class="form-control" placeholder="Remaining Fees" readonly>
              </div>
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Payment Period <span class="text-danger-600">*</span></label>  
                  <div class="d-flex align-items-center gap-2">
            
            <select class="form-select form-select-sm " name="payment_period" required>
              <option>Initial amount</option>
              <option>Frist Term</option>
              <option>Second Term</option>
              <option>Third Term</option>
              <option>Others</option>  
            </select>
          </div>
              </div>
               
              
               
              <div class="col-6">
                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Paid Fees Payment<span class="text-danger-600">*</span></label>
                  <input type="number" name="paid_fees_amount" id="paid_fees" class="form-control" placeholder="Enter Paid Fees Payment" required>
                 
              </div>
             
              <div class="col-6">
               <label for="depart" class="form-label fw-semibold text-primary-light text-sm mb-8">Payment Method<span class="text-danger-600">*</span> </label>
                                        <select class="form-select form-select-sm " name="payment_method" required>
              <option>Cash</option>
              <option>Online</option>
              
            </select>
                 
              </div>
              <div class="col-6">
               <label for="depart" class="form-label fw-semibold text-primary-light text-sm mb-8">Balance Amount<span class="text-danger-600">*</span> </label>
                                        <input type="text" name="balance_fees_amount" id="balance_amount" class="form-control" placeholder="Balance Amount" readonly>
                 
              </div>
               <div class="d-flex flex-wrap align-items-center gap-3">
         
                <button type="submit" class="btn btn-sm btn-primary-600"> Save</button>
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

        @else
        <p class="text-center mt-4">No data available</p>
        @endif
    </div>
  
        @include('admin.layouts.footer')
  </main>
@include('admin.layouts.script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const totalAmountInput = document.getElementById('total_amount');
        const concessionFeesInput = document.getElementById('concession_fees');
        const remainingAmountInput = document.getElementById('remaining_amount');
        const paidFeesInput = document.getElementById('paid_fees');
        const balanceAmountInput = document.getElementById('balance_amount');

        function calculateRemainingFees() {
            const totalAmount = parseFloat(totalAmountInput.value) || 0;
            const concessionFees = parseFloat(concessionFeesInput.value) || 0;
            const remainingFees = totalAmount - concessionFees;
            remainingAmountInput.value = remainingFees > 0 ? remainingFees : 0;
            calculateBalanceAmount();
        }

        function calculateBalanceAmount() {
            const remainingFees = parseFloat(remainingAmountInput.value) || 0;
            const paidFees = parseFloat(paidFeesInput.value) || 0;
            const balanceAmount = remainingFees - paidFees;
            balanceAmountInput.value = balanceAmount > 0 ? balanceAmount : 0;
        }

        totalAmountInput.addEventListener('input', calculateRemainingFees);
        concessionFeesInput.addEventListener('input', calculateRemainingFees);
        paidFeesInput.addEventListener('input', calculateBalanceAmount);
    });
</script>
</body>
</html>
