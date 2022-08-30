<div class="main-navigation navbar-collapse collapse">
    <!-- start: MAIN MENU TOGGLER BUTTON -->
    @inject('ACL', 'App\Repositories\RolePermissionForBlade')
    {{-- <div class="sideheader navigation-toggler" style="margin-left: 0px;height:0px;width:0px"> --}}
    <div class="sideheader " >
        @if(\Auth::check())
            @if(\Auth::user()->user_type=='admin')
                Administrator
            @endif


            @if(\Auth::user()->user_type=='admin-staff')
                Office Admin
            @endif


            @if(\Auth::user()->user_type=='survey-staff')
                Surveyor
            @endif
            @if(\Auth::user()->user_type=='district-supervisor')
                District Supervisor
            @endif
            @if(\Auth::user()->user_type=='upazila-supervisor')
                Upazila Supervisor
            @endif
        @endif
    </div>
    <!-- end: MAIN MENU TOGGLER BUTTON -->
    <!-- start: MAIN NAVIGATION MENU -->
    <ul class="main-navigation-menu">
        @include('layout.common-sidebar')
    </ul>
    <!-- end: MAIN NAVIGATION MENU -->
</div>
