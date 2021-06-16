<li class="{{isset($page_title) && ($page_title=='Service Config') ? 'active' : ''}} ">
    <a href="{{url('/accounts/services')}}"><i class="clip-cog-2"></i>
        <span class="title"> Deal Near You </span>
        <span class="selected"></span>
    </a>
</li>
<li class="{{isset($page_title) && (strpos($page_title,'Customer List')!== false ) ? 'active' : ''}} ">
    <a href="{{url('/accounts/customer/list')}}"><i class="clip-user-4"></i>
        <span class="title"> Customer </span>
        <span class="selected"></span>
    </a>
</li>
<li class="{{isset($page_title) && (strpos($page_title,'Service Partner List')!== false ) ? 'active' : ''}} ">
    <a href="{{url('/accounts/service/partner/list')}}"><i class="clip-user-5"></i>
        <span class="title"> Tasker </span>
        <span class="selected"></span>
    </a>
</li>

<li class="{{isset($page_title) && (strpos($page_title,'Service Order List')!== false ) ? 'active' : ''}} ">
    <a href="{{url('/accounts/service/partner/order')}}"><i class="fa fa-shopping-cart"></i>
        <span class="title"> Order </span>
        <span class="selected"></span>
    </a>
</li>

<li class="{{isset($page_title) && ($page_title=='Withdrawal Tran List') ? 'active' : ''}} ">
    <a href="{{url('/accounts/withdrawal/transaction/list')}}"><i class="fa fa-credit-card"></i>
        <span class="title"> Withdrawal Tran List </span>
        <span class="selected"></span>
    </a>
</li>

<li class="{{isset($page_title) && ($page_title=='APP Balance Tran List') ? 'active' : ''}} ">
    <a href="{{url('/accounts/app-wallet/transaction/list')}}"><i class="clip-banknote"></i>
        <span class="title"> APP Balance Tran List </span>
        <span class="selected"></span>
    </a>
</li>