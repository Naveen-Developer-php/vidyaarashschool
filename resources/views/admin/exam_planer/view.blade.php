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
  <h6 class="fw-semibold mb-0">View Exam Plan</h6>
  <ul class="d-flex align-items-center gap-2">
    <li class="fw-medium">
      <a href="{{route('dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
        <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
        Dashboard
      </a>
    </li>
    <li>-</li>
    <li class="fw-medium">Exam Planner List</li>
  </ul>
</div>

      <!-- Display Class Name and Exam Type -->
      <h4 class="fw-bold mb-3">Class: {{ $class_name }} STD</h4>
      <h5 class="fw-semibold mb-4">Exam Type: {{ $exam_planer->exam_type }}</h5>
      <br>
      
     <table class="table table-bordered">
    <thead>
        <tr>
            <th>Subject Name</th>
            <th>Exam Date</th>
            <th>Start Time</th>
            <th>End Time</th>
            <th>Syllabus</th>
        </tr>
    </thead>
    <tbody>
        @for ($i = 1; $i <= 10; $i++)
            @php
                $subject = "subject{$i}";
                $exam_date = "subject{$i}_exam_date";
                $start_time = "subject{$i}_start_time";
                $end_time = "subject{$i}_end_time";
                $syllabus = "subject{$i}_syallbus";
            @endphp
            @if (!empty($exam_planer->$subject))
                <tr>
                    <td>{{ $exam_planer->$subject }}</td>
                    <td>{{ $exam_planer->$exam_date }}</td>
                    <td>{{ $exam_planer->$start_time }}</td>
                    <td>{{ $exam_planer->$end_time }}</td>
                    <td>{{ $exam_planer->$syllabus }}</td>
                </tr>
            @endif
        @endfor
    </tbody>
</table>

    </div>
  
    @include('admin.layouts.footer')
  </main>
  
  @include('admin.layouts.script')
<style>
  table {
    border: 1px solid #ccc; /* Very light black (gray) border */
    border-collapse: collapse;
    width: 100%;
  }
  th, td {
    border: 1px solid #ccc; /* Very light black (gray) border */
    padding: 10px;
    text-align: left;
  }
  h4, h5 {
    font-weight: bold;
  }
</style>

</body>
</html>
