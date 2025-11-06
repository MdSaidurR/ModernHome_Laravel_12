
   <div class="myaccount-tab-menu nav">
    <a href="{{ route('user.dashboard') }}"
       class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
        <i class="fa fa-dashboard"></i>
        Dashboard
    </a>

    <a href="{{ route('user.front.order', ['user_id' => Auth::id()]) }}"
        class="{{ request()->routeIs('user.front.order') ? 'active' : '' }}">
        <i class="fa fa-cart-arrow-down"></i>
        Orders
   </a>

    <a href="{{ route('user.front.address', ['user_id' => Auth::id()]) }}"
       class="{{ request()->routeIs('user.front.address') ? 'active' : '' }}">
        <i class="fa fa-map-marker"></i>
        Address
    </a>

    <a href="{{ route('user.front.account', ['id' => Auth::id()]) }}"
       class="{{ request()->routeIs('user.front.account') ? 'active' : '' }}">
        <i class="fa fa-user"></i>
        Account Details
    </a>

    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
       <i class="fa fa-sign-out"></i> Log Out
    </a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
</div>
