<aside class="sidebar">
  <button type="button" class="sidebar-close-btn">
    <iconify-icon icon="radix-icons:cross-2"></iconify-icon>
  </button>
  <div>
    <a href="{{route('dashboard')}}" class="sidebar-logo">
      <img src="{{asset('public/assets/images/logo.png')}}" alt="site logo" class="light-logo">
      <img src="{{asset('public/assets/images/logo-light.png')}}" alt="site logo" class="dark-logo">
      <img src="{{asset('public/assets/images/logo-icon.png')}}" alt="site logo" class="logo-icon">
    </a>
  </div>
  <div class="sidebar-menu-area">
    <ul class="sidebar-menu" id="sidebar-menu">
      
       <li>
        <a href="{{route('dashboard')}}">
          <iconify-icon icon="solar:home-smile-angle-outline" class="menu-icon"></iconify-icon>
          <span>Dashboard</span>
        </a>
      </li>
    
      <li class="dropdown">
        <a href="javascript:void(0)">
          <iconify-icon icon="flowbite:users-group-outline" class="menu-icon"></iconify-icon>
          <span>Student Info</span> 
        </a>
        <ul class="sidebar-submenu">
          <li>
            <a href="{{route('student_add')}}"><i class="ri-circle-fill circle-icon text-primary-600 w-auto"></i>Add Student</a>
          </li>
          <li>
            <a href="{{route('preview_class')}}"><i class="ri-circle-fill circle-icon text-warning-main w-auto"></i> Student List</a>
          </li>
           <li>
            <a href="{{route('old_student_list')}}"><i class="ri-circle-fill circle-icon text-primary-600 w-auto"></i>Old Student List</a>
          </li>
          </ul>
        </li>
        <li class="dropdown">
        <a href="javascript:void(0)">
          <iconify-icon icon="hugeicons:money-send-square" class="menu-icon"></iconify-icon>
          <span>Fees Details</span> 
        </a>
        <ul class="sidebar-submenu">
          <li>
            <a href="{{route('fees_details')}}"><i class="ri-circle-fill circle-icon text-primary-600 w-auto"></i>Fees</a>
          </li>
          <li>
            <a href="{{route('student_fees_paid_details')}}"><i class="ri-circle-fill circle-icon text-warning-main w-auto"></i>Student Fees List</a>
          </li>
           
          </ul>
        </li>
       <li>
          <li class="dropdown">
        <a href="javascript:void(0)">
          <iconify-icon icon="solar:calendar-outline" class="menu-icon"></iconify-icon>
          <span>Attendance</span> 
        </a>
        <ul class="sidebar-submenu">
          <li>
            <a href="{{route('preview_attendance')}}"><i class="ri-circle-fill circle-icon text-primary-600 w-auto"></i>Attendance Report</a>
          </li>
          <li>
            <a href="{{route('student_attendance_details')}}"><i class="ri-circle-fill circle-icon text-warning-main w-auto"></i>Attendance Maintenance</a>
          </li>
          </ul>
        </li>
        <li>
        <a href="{{route('holiday')}}">
          <iconify-icon icon="mingcute:storage-line" class="menu-icon"></iconify-icon>
          <span>School Holiday</span> 
        </a>
      </li>
         <li class="dropdown">
        <a href="javascript:void(0)">
          <iconify-icon icon="heroicons:document" class="menu-icon"></iconify-icon>
          <span>Exam Planner</span> 
        </a>
        <ul class="sidebar-submenu">
          <li>
            <a href="{{route('exam_planer_add')}}"><i class="ri-circle-fill circle-icon text-primary-600 w-auto"></i>Add Exam</a>
          </li>
          <li>
            <a href="{{route('exam_planer_list')}}"><i class="ri-circle-fill circle-icon text-warning-main w-auto"></i> Exam plan</a>
          </li>
          </ul>
        </li>
        <li>
        <a href="{{route('time_table_list')}}">
          <iconify-icon icon="solar:document-text-outline" class="menu-icon"></iconify-icon>
          <span>Time Table</span> 
        </a>
      </li>
        <li>
        <a href="{{route('home_work_list')}}">
          <iconify-icon icon="solar:document-text-outline" class="menu-icon"></iconify-icon>
          <span>Home Work</span> 
        </a>
      </li>
       <li>
        <a href="{{route('gallery_list')}}">
          <iconify-icon icon="solar:gallery-wide-linear" class="menu-icon"></iconify-icon>
          <span>Gallery</span> 
        </a>
      </li>
        </li>

      <li>
        <a href="{{route('event_list')}}">
          <iconify-icon icon="solar:document-text-outline" class="menu-icon"></iconify-icon>
          <span>Events</span> 
        </a>
      </li>
      <li>
        <a href="{{route('why_vidhyaarsh')}}">
          <iconify-icon icon="hugeicons:invoice-03" class="menu-icon"></iconify-icon>
          <span>Why Vidhyaarsh</span> 
        </a>
      </li>
     
    
        <li>
        <a href="{{route('list_circular')}}">
          <iconify-icon icon="fe:vector" class="menu-icon"></iconify-icon>
          <span>Circular</span> 
        </a>
      </li>
       
         <li>
        <a href="{{route('news_list')}}">
          <iconify-icon icon="bi:chat-dots" class="menu-icon"></iconify-icon>
          <span>News</span> 
        </a>
      </li>
      <li>
        <a href="{{route('banner_list')}}">
          <iconify-icon icon="mage:message-question-mark-round" class="menu-icon"></iconify-icon>
          <span>Frontend Setting</span> 
        </a>
      </li>
      <li class="dropdown">
        <a href="javascript:void(0)">
          <iconify-icon icon="icon-park-outline:setting-two" class="menu-icon"></iconify-icon>
          <span>Master</span> 
        </a>
        <ul class="sidebar-submenu">
          <li>
            <a href="{{route('class_list')}}"><i class="ri-circle-fill circle-icon text-primary-600 w-auto"></i>Classes</a>
          </li>
          <li>
            <a href="{{route('fees_list')}}"><i class="ri-circle-fill circle-icon text-primary-600 w-auto"></i>Fee List</a>
          </li>
          <li>
            <a href="{{route('gallery_academic_list')}}"><i class="ri-circle-fill circle-icon text-primary-600 w-auto"></i>Gallery Academic Year</a>
          </li>
           <li>
            <a href="{{route('exam_plan_list')}}"><i class="ri-circle-fill circle-icon text-primary-600 w-auto"></i>Exam Plan Date</a>
          </li>
          <li>
            <a href="{{route('subject_list')}}"><i class="ri-circle-fill circle-icon text-primary-600 w-auto"></i>Subject List</a>
          </li>
          <li>
            <a href="{{route('change_password')}}"><i class="ri-circle-fill circle-icon text-warning-main w-auto"></i>Change Password</a>
          </li>
           
          </ul>
        </li>
        
      
    </ul>
  </div>
</aside>