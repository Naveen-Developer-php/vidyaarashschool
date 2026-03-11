<div class="navbar-header">
    <div class="row align-items-center justify-content-between">
      <div class="col-auto">
        <div class="d-flex flex-wrap align-items-center gap-4">
          <button type="button" class="sidebar-toggle">
            <iconify-icon icon="heroicons:bars-3-solid" class="icon text-2xl non-active"></iconify-icon>
            <iconify-icon icon="iconoir:arrow-right" class="icon text-2xl active"></iconify-icon>
          </button>
          <button type="button" class="sidebar-mobile-toggle">
            <iconify-icon icon="heroicons:bars-3-solid" class="icon"></iconify-icon>
          </button>
        
        </div>
      </div>
      <div class="col-auto">

        <div class="d-flex flex-wrap align-items-center gap-3">
          <a href="{{route('admission_list')}}"><button type="button" class="btn rounded-pill btn-info-600 radius-8 px-20 py-11">Admission Enquiry</button></a>
          
         <a href="{{route('clear_all_notification')}}" onclick="return confirm('Are you sure you want to Delete your All Notifications?');" >
    <button type="button" class="btn rounded-pill radius-8 px-20 py-11" 
        style="background-color: red; color: white; border: none;"
        onmouseover="this.style.backgroundColor='#cc0000'" 
        onmouseout="this.style.backgroundColor='red'">
        Clear Notification
    </button>
</a>
           
          <button type="button" data-theme-toggle class="w-40-px h-40-px bg-neutral-200 rounded-circle d-flex justify-content-center align-items-center"></button>
          
          
          <div class="dropdown d-none d-sm-inline-block">
          
            
          </div><!-- Language dropdown end -->

        <!-- Message dropdown end -->

          <!-- Notification dropdown end -->

          <div class="dropdown">
            <button class="d-flex justify-content-center align-items-center rounded-circle" type="button" data-bs-toggle="dropdown">
              <img src="{{asset('public/assets/images/user.png')}}" alt="image" class="w-40-px h-40-px object-fit-cover rounded-circle">
            </button>
            <div class="dropdown-menu to-top dropdown-menu-sm">
              <div class="py-12 px-16 radius-8 bg-primary-50 mb-16 d-flex align-items-center justify-content-between gap-2">
                <div>
                  <h6 class="text-lg text-primary-light fw-semibold mb-2">Vidhyaarsh Pulic School</h6>
                  <span class="text-secondary-light fw-medium text-sm">Admin</span>
                </div>
                <button type="button" class="hover-text-danger">
                  <iconify-icon icon="radix-icons:cross-1" class="icon text-xl"></iconify-icon> 
                </button>
              </div>
              <ul class="to-top-list">
                
                  <a class="dropdown-item text-black px-0 py-8 hover-bg-transparent hover-text-danger d-flex align-items-center gap-3" href="{{route('logout_admin')}}" onclick="return confirm('Are you sure you want to Logout your admin?');"> 
                  <iconify-icon icon="lucide:power" class="icon text-xl"></iconify-icon>  Log Out</a>
                </li>
              </ul>
            </div>
          </div><!-- Profile dropdown end -->
        </div>
      </div>
    </div>
  </div> 