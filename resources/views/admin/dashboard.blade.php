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
  <h6 class="fw-semibold mb-0">Dashboard</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="{{route('dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Dashboard
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">AI</li>
  </ul>
</div>

    <div class="row row-cols-xxxl-5 row-cols-lg-3 row-cols-sm-2 row-cols-1 gy-4">
      <div class="col">
        <div class="card shadow-none border bg-gradient-start-1 h-100">
          <div class="card-body p-20">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                 <a href="{{ route('preview_class') }}">
                <div>
                     <p  class="fw-medium text-primary-light mb-1">Student List</p>
                </div>
             </a>
               
                
             
            <div class="w-50-px h-50-px bg-cyan rounded-circle d-flex justify-content-center align-items-center">
              <a href="{{ route('preview_class') }}">
                <iconify-icon icon="gridicons:multiple-users" class="text-white text-2xl mb-0"></iconify-icon>
              </a>
            </div>
            </div>
          
          </div>
        </div><!-- card end -->
      </div>
     
      <div class="col">
        <div class="card shadow-none border bg-gradient-start-3 h-100">
          <div class="card-body p-20">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                  <a href="{{ route('student_attendance_details') }}">
              <div>
                <p class="fw-medium text-primary-light mb-1">Attendance  Maintenance</p>
              
              </div>
              </a>
              <!--<div class="w-50-px h-50-px bg-info rounded-circle d-flex justify-content-center align-items-center">-->
              <!--  <iconify-icon icon="fluent:people-20-filled" class="text-white text-2xl mb-0"></iconify-icon>-->
              <!--</div>-->
               <div class="w-50-px h-50-px bg-cyan rounded-circle d-flex justify-content-center align-items-center">
              <a href="{{ route('student_attendance_details') }}">
                <iconify-icon icon="fluent:people-20-filled" class="text-white text-2xl mb-0"></iconify-icon>
              </a>
            </div>
            </div>
           
          </div>
        </div><!-- card end -->
      </div>
      
      <div class="col">
        <div class="card shadow-none border bg-gradient-start-4 h-100">
          <div class="card-body p-20">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                 <a href="{{ route('fees_details') }}">
              <div>
                <p class="fw-medium text-primary-light mb-1">Fees Details</p>
               
              </div>
              </a>
              <!--<div class="w-50-px h-50-px bg-success-main rounded-circle d-flex justify-content-center align-items-center">-->
              <!--  <iconify-icon icon="solar:wallet-bold" class="text-white text-2xl mb-0"></iconify-icon>-->
              <!--</div>-->
               <div class="w-50-px h-50-px bg-cyan rounded-circle d-flex justify-content-center align-items-center">
              <a href="{{ route('fees_details') }}">
                <iconify-icon icon="solar:wallet-bold" class="text-white text-2xl mb-0"></iconify-icon>
              </a>
            </div>
            </div>
           
          </div>
        </div><!-- card end -->
      </div>
     
    </div>
<br>
 <div class="card basic-data-table">
      <div class="card-header">
        <h5 class="card-title mb-0">Today Paid Fees Details</h5>
      </div>
      <div class="card-body" id="invoice1">
      
       <table class="table bordered-table mb-0" id="dataTable" data-page-length='10'>
      
   

      </div>
          <br>
           <thead >
                        <tr>
                           <th scope="col" class="text-center">Payment Date</th>
                            <th scope="col" class="text-center">Class</th>
                          <th scope="col" class="text-center">Student Name</th>
                          <th scope="col" class="text-center">Paid Fees</th>
                         <th scope="col" class="text-center">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        @php
                                $total_amount = 0;
                        @endphp
                        @foreach($student_payment as $data)
                        @php 
                            $student = \App\Models\StudentDetails::where('id',$data->student_id)->first();
                            $class = \App\Models\StudentClass::where('id',$data->class)->first();
                            $total_amount += $data->paid_fees_amount;
                        @endphp
                        <tr>
                            <td class="text-center">
    {{ \Carbon\Carbon::parse($data->payment_date)->format('d-m-Y') }}
</td>
                         <td class="text-center">
                                <span class="text-md mb-0 fw-normal text-secondary-light">{{$class->classes}}</span>
                          </td>
                          <td class="text-center"><span class="text-md mb-0 fw-normal text-secondary-light">{{$student->name ?? ""}}</span></td>
                            <td class="text-center"><span class="text-md mb-0 fw-normal text-secondary-light">{{$data->paid_fees_amount}}</span></td>
                           <td class="text-center"> 
                            <div class="d-flex align-items-center gap-10 justify-content-center">
                               
                                 <button type="button" onclick="printInvoice(this)" 
                                 data-address="Vidhyaarsh Public School,
#3 Perumal Koil Street,
Bathrimedu, Mangadu Road,
Kumananchavadi, Chennai - 600 056." 

                                    data-name="{{$student->name}}" 
                                      data-recepit="{{$data->recepit_no}}" 
                                    data-class="{{$class->classes}}"
                                    data-mobile="{{$student->mobile_no}}"
                                    data-paymentdate="{{$data->payment_date}}"
                                    data-paymentperiod="{{$data->payment_period}}"
                                    data-paidamount="{{$data->paid_fees_amount}}"
                                    data-paymentmethod="{{$data->payment_method}}"
                                 class="bg-danger-focus bg-hover-danger-200 text-danger-600 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                    <iconify-icon icon="basil:printer-outline" class="menu-icon"></iconify-icon>
                                  </button>
                            </div>
                          </td>
                        </tr>
                        
                       @endforeach
                         <tfoot>
    <tr>
        <td colspan="3" class="text-end fw-bold">Total on this page:</td>
        <td class="text-center fw-bold text-success">
            ₹ <span id="pageTotal">0.00</span>
        </td>
        <td colspan="2"></td>
    </tr>
</tfoot>
                      </tbody>
                          
        </table>
        <br>
         <div class="d-flex align-items-center gap-2">

            <p class="mb-0" style="color:#000;"><b>Total Amount</b></p>
            <div class="col-6"  >
                  
                  <input type="text" name="#0" class="form-control" value="{{$total_amount}}" placeholder="Total Amount" readonly>
                 
              </div>
            <button type="button" class="btn btn-sm btn-danger radius-8 d-inline-flex align-items-center gap-1" onclick="printInvoice1(this)">
            <iconify-icon icon="basil:printer-outline" class="text-xl"></iconify-icon>
            Print
          </button>
          </div>
           
          
          </div>
           
        </div>
       
         
         
           
      </div>
    </div>
  </div>
 
   <footer class="d-footer">
   
  
   <div class="modal fade" id="exavmpleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" id="invoice">
    <div class="modal-content radius-16 bg-base" style="max-width: 80%;">
      <div class="modal-header py-16 px-24 border-end-0">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="shadow-4 border radius-8">
        <div class="p-20 flex-wrap justify-content-between gap-3 border-bottom">
          <div>
           <h3 class="text-xl">RECEIPT NO:  <span id="receipt-number" class="text-xl"> </span></h3>
          </div>
          <div class="text-center">
            <img src="{{asset('public/assets/images/logo.png')}}" alt="image" class="mb-8" style="width:130px";>
            <p id="student-address" class="mb-1 text-sm"></p>

          </div>
        </div>
        <div class="py-28 px-20">
          <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
            <div>
              <h6 class="text-md">Fee Receipt:</h6>
              <table class="text-sm text-secondary-light">
                <tbody>
                  <tr>
                    <td>Student Name</td>
                    <td id="student-name" class="ps-8"></td>
                  </tr>
                  <tr>
                    <td>Class</td>
                    <td id="student-class" class="ps-8"></td>
                  </tr>
                  <tr>
                    <td>Mobile Number</td>
                    <td id="student-mobile" class="ps-8"></td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div>
              <table class="text-sm text-secondary-light">
                <tbody>
                  <tr>
                    <td>Issue Date</td>
                    <td id="payment-date" class="ps-8"></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="mt-24">
            <div class="table-responsive scroll-sm">
              <table class="table bordered-table text-sm">
                <thead>
                  <tr>
                    <th scope="col" class="text-sm">Particular</th>
                    <th scope="col" class="text-sm text-end">Amount in Rs.</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td id="payment-period">First Term</td>
                    <td id="paid-amount" class="text-end"></td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="d-flex flex-wrap justify-content-between gap-3">
              <div>
                <p class="text-sm mb-0"><span class="text-primary-light fw-semibold">Payment Method:</span>
                  <span id="payment-method"></span>
                </p>
              </div>
              <div>
                <table class="text-sm">
                  <tbody>
                    <tr>
                      <td class="pe-64 pt-4"><span class="text-primary-light fw-semibold">Total:</span></td>
                      <td id="total-amount" class="pe-16 pt-4"><span class="text-primary-light fw-semibold"></span></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <div class="d-flex flex-wrap justify-content-between align-items-end mt-64">

            <div class="text-sm border-top d-inline-block px-12">Signature of Authorized</div>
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
<script>

function printInvoice(button) {
  // Extract data attributes
  const studentName = button.getAttribute('data-name');
  const studentClass = button.getAttribute('data-class');
  const mobileNumber = button.getAttribute('data-mobile');
  const paymentDate = button.getAttribute('data-paymentdate');
  const paymentPeriod = button.getAttribute('data-paymentperiod');
  const paidAmount = button.getAttribute('data-paidamount');
  const paymentMethod = button.getAttribute('data-paymentmethod');

  const address = button.getAttribute('data-address');
    const recepit = button.getAttribute('data-recepit');

   document.getElementById('receipt-number').textContent = recepit;
  // Populate modal fields with the extracted data
  document.getElementById('student-name').textContent = studentName;
  document.getElementById('student-class').textContent = studentClass;
  document.getElementById('student-mobile').textContent = mobileNumber;
  document.getElementById('payment-date').textContent = paymentDate;
  document.getElementById('payment-period').textContent = paymentPeriod;
  document.getElementById('paid-amount').textContent = paidAmount;
  document.getElementById('payment-method').textContent = paymentMethod;

  document.getElementById('total-amount').textContent = paidAmount;
  document.getElementById('student-address').textContent = address;

  // Show the modal (Bootstrap example)
  const modal = new bootstrap.Modal(document.getElementById('exavmpleModal'));
  modal.show();

  // Show a custom "Save" or "Cancel" option before printing
  const saveCancelPrompt = confirm('Do you want to print this invoice? Click "OK" to print, or "Cancel" to close the modal.');

  if (saveCancelPrompt) {
    // Proceed with printing if the user clicks "OK"
    setTimeout(function() {
      var printContents = document.getElementById('invoice').innerHTML;
      var originalContents = document.body.innerHTML;

      // Replace the body content with the modal content
      document.body.innerHTML = printContents;

      // Trigger the print dialog
      window.print();

      // After printing is done, restore the original body content
      document.body.innerHTML = originalContents;

      // Reload the page after printing
      location.reload();  // This will refresh the page after printing

      // Optionally, remove the modal after printing if required
      const modalElement = document.getElementById('exavmpleModal');
      modalElement.remove(); // Remove modal from DOM after printing (if you want to remove it)
    }, 500); // Ensure modal content renders before printing
  } else {
    // If user cancels, just close the modal without printing
    modal.hide();
  }
}





</script>
<script>
  let table = new DataTable('#dataTable');
</script>
<script>
  let table = new DataTable('#dataTable');
</script>
<script>
$(document).ready(function () {
    var table = $('#dataTable').DataTable();

    function updateTotal() {
        let pageTotal = 0;

        // Get all rows on current page
        table.rows({ page: 'current' }).every(function () {
            var data = this.data();
            var amount = $(data[3]).text(); // 4th column: Paid Fees
            pageTotal += parseFloat(amount) || 0;
        });

        $('#pageTotal').text(pageTotal.toFixed(2));
    }

    // Initial load
    updateTotal();

    // Recalculate total whenever page is changed or search is applied
    table.on('draw', function () {
        updateTotal();
    });
});
</script>
</body>
</html>