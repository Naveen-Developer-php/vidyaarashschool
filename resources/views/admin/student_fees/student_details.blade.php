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
 
  
  <ul class="d-flex align-items-center gap-2">
    
    <li></li>
   
  </ul>
</div>
    
    <div class="card basic-data-table">
       <div class=" d-flex flex-wrap align-items-center justify-content-between gap-3">
       
         
      </div>
      <div class="card-header">
         <h6 class="fw-semibold mb-0">{{$student->surname}}  Class {{$class->classes}}</h6>
         <br>
        <h4 class="card-title mb-0">Fess Detail</h5>

          <br>
         <div class="row gy-4">  
        
        <!-- Dashboard Widget Start -->
        <div class="col-6">
            <div class="row">
              <div class="col-12">
            <div class="card px-16 py-10 shadow-none radius-8 border bg-gradient-start-5">
              
              <div class="card-body p-0">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-1 mb-8">
                    <div class="d-flex align-items-center">

                        <div class="w-64-px radius-16 bg-base-50 d-flex justify-content-center align-items-center me-20">
                            <span class="mb-0 w-40-px h-40-px bg-red flex-shrink-0 text-white d-flex justify-content-center align-items-center radius-8 h6 mb-0">
                               <iconify-icon icon="hugeicons:money-send-square" class="menu-icon"></iconify-icon>
                            </span>
                        </div>
                      
                        <div>
                             
                            <h6 class="fw-semibold my-1">Academic Fees </h6>
                            <span class="mb-2 fw-medium text-secondary-light text-md">{{$fees->yearly_fees ?? ""}}</span>
                                                        
                            
                        </div>
                    </div>
                </div>
              </div> 
            </div>
        </div>
 
    </div>
    

    </div>
    <div class="col-6">
            <div class="row">
              
        <div class="col-12">
         
            <div class="card px-16 py-10 shadow-none radius-8 border bg-gradient-start-4">
               <div class="card-body p-0">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-1 mb-8">
                    <div class="d-flex align-items-center">
                          
                        <div class="w-64-px radius-16 h-100 bg-base-50 d-flex justify-content-center align-items-center me-20">
                            <span class="mb-0 w-40-px h-40-px bg-success-main flex-shrink-0 text-white d-flex justify-content-center align-items-center radius-8 h6 mb-0">
                                <iconify-icon icon="hugeicons:money-send-square" class="menu-icon"></iconify-icon>
                            </span>
                        </div>
                      
                        <div>

                              
                            <h6 class="fw-semibold my-1">Remaining Fees</h6>
                            <span class="mb-2 fw-medium text-secondary-light text-md">{{$last_blance_amount->balance_fees_amount ?? ""}}</span>
                         
                        </div>
                    </div>
                </div>
              </div>
            </div>
        </div>
      
    </div>
    

    </div>
      </div>
 <br>
      </div>
    </div>
    
    <div class="col-12">
      <br>
    <div class="card h-100">

            <div class="card-body p-24">
                <div style="display: flex; justify-content: flex-end; margin-top: 10px;">
                    <a href="{{route('clear_all_payments',$student->id)}}" onclick="return confirm('Do you want to Clear All Payments Permanently?');">
                        <button type="button" style="background-color: #3498db; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">
                            Clear All Payments
                        </button>
                    </a>
                </div>
             <h4 class="card-title mb-0">Payment Detail</h4>
            
              <br>
             
              <div   >   
                <div  >
                  <div class="table-responsive scroll-sm">
                   <table class="table bordered-table mb-0" id="dataTable" data-page-length='10'>
                      <thead>
                        <tr>
                          <th scope="col">Payment Date </th>
                          <th scope="col">Paid Fees Payment</th>
                          <th scope="col">Payment Period</th>
                          <th scope="col">Payment Method</th>
                          <th scope="col">Action</th> 
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($student_payment as $data)
                        <tr>
                          <td>
                          {{$data->payment_date}}
                          </td>
                          <td>{{$data->paid_fees_amount}}</td>
                          <td>{{$data->payment_period}}</td>
                          <td>{{$data->payment_method}}</td>
                          <td > 
                            <div >
                                 
                                 
                                <button type="button" onclick="printInvoice(this)" 
                                 data-address="Vidhyaarsh Public School,
#3 Perumal Koil Street,
Bathrimedu, Mangadu Road,
Kumananchavadi, Chennai - 600 056." 
                                    data-name="{{$student->surname}}" 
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
                      
                      </tbody>
                      <tfoot>
    <tr>
        <td colspan="1" class="text-end fw-bold">Total on this page:</td>
        <td class="text-center fw-bold text-success">
            ₹ <span id="pageTotal">0.00</span>
        </td>
        <td colspan="3"></td>
    </tr>
</tfoot>
                    </table>
                  </div>
                </div>
                 
              </div>
          </div>
        </div>
      </div>

       <br>
    
<div class="col-12">
  <div class="card h-100 radius-8 border-0 overflow-hidden">
    <div class="card-body p-24">
      <div class="d-flex align-items-center flex-wrap gap-2 justify-content-between">
        <h6 class="mb-2 fw-bold text-lg">Attendance Detail</h6>
         <form action="{{ route('filter_attendances_date',$student->id )}}" method="get">
      @csrf
         <div class="">
                <select name="options" class="form-select form-select-sm w-auto bg-base border text-secondary-light" onchange="this.form.submit()">
                 <option value="">Selected option</option>
                  <option value="Today">Today</option>
                  <option value="Weekly">Weekly</option>
                  <option value="Monthly">Monthly</option>
                  <option value="Yearly">Yearly</option>
                </select>
              </div>
              </form>
      </div>

      <!-- Attendance Pie Chart -->
      <div class="d-flex justify-content-center">
        <canvas id="attendanceChart" width="50" height="50"></canvas>
      </div>

      <ul class="d-flex flex-wrap align-items-center justify-content-between mt-3 gap-3">
        <li class="d-flex align-items-center gap-2">
          <span class="w-12-px h-12-px radius-2 bg-primary-600"></span>
          <span class="text-secondary-light text-sm fw-normal">Present: 
            <span class="text-primary-light fw-semibold">{{$attendance_present}} Days</span>
          </span>
        </li>
        <li class="d-flex align-items-center gap-2">
          <span class="w-12-px h-12-px radius-2 bg-yellow"></span>
          <span class="text-secondary-light text-sm fw-normal">Absent:  
            <span class="text-primary-light fw-semibold">{{$attendance_absent}} Days</span>
          </span>
        </li>
      </ul>
    </div>
  </div>
</div>

       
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


  // Populate modal fields with the extracted data
  document.getElementById('student-name').textContent = studentName;
   document.getElementById('receipt-number').textContent = recepit;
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
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('attendanceChart').getContext('2d');

    const attendanceChart = new Chart(ctx, {
      type: 'doughnut', // Doughnut chart type
      data: {
        labels: ['Present', 'Absent'],
        datasets: [{
          data: [{{$attendance_present}}, {{$attendance_absent}}], // Data for Present and Absent
          backgroundColor: ['#007bff', '#ffc107'], // Colors for each section
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: 'top',
          },
          tooltip: {
            callbacks: {
              label: function(tooltipItem) {
                return tooltipItem.raw + ' Days'; // Add "Days" label to the tooltip
              }
            }
          }
        }
      }
    });
  });
</script>
<!-- Custom CSS for further control -->
<style>
  #attendanceChart {
    max-width: 250px; /* Optional: you can control size using max-width and max-height */
    max-height: 250px;
    width: 250px !important; /* Force width */
    height: 250px !important; /* Force height */
  }
</style>
<script>
  let table = new DataTable('#dataTable');
</script>
<script>
$(document).ready(function () {
    var table = $('#dataTable').DataTable();

    function updateTotal() {
        let pageTotal = 0;

        // Loop through current page rows
        table.rows({ page: 'current' }).every(function () {
            var row = this.data(); // row is an array of column data as plain strings
            var amount = row[1];   // index 1 is "Paid Fees Payment" column
            amount = amount.replace(/[^\d.-]/g, ''); // Remove currency symbols if any
            pageTotal += parseFloat(amount) || 0;
        });

        $('#pageTotal').text(pageTotal.toFixed(2));
    }

    // Initial calculation
    updateTotal();

    // Recalculate on redraw
    table.on('draw', function () {
        updateTotal();
    });
});
</script>

</body>
</html>