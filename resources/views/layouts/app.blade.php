<!-- resources/views/partials/sidebar.blade.php -->
<div class="col-md-3">
  <div class="list-group">
    <!-- Applicant Menu -->
    <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action">Home</a>
    <a href="{{ route('profile') }}" class="list-group-item list-group-item-action">Profile</a>
    <a href="{{ route('application.form') }}" class="list-group-item list-group-item-action">Application Form</a>
    <a href="{{ route('payment.index') }}" class="list-group-item list-group-item-action">Transactions / Payment</a>
    <a href="{{ route('application.status') }}" class="list-group-item list-group-item-action">Application Status</a>
    <a href="{{ route('admission.card') }}" class="list-group-item list-group-item-action">Admission Card</a>
    <a href="{{ route('support') }}" class="list-group-item list-group-item-action">Support</a>

    <!-- Admin Menu -->
    @if(auth()->user()->isAdmin())
      <hr>
      <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action">Admin: Dashboard</a>
      <a href="{{ route('admin.applications.index') }}" class="list-group-item list-group-item-action">Manage Applications</a>
      <a href="{{ route('admin.payments.index') }}" class="list-group-item list-group-item-action">Verify Transactions</a>
      <a href="{{ route('admin.reports') }}" class="list-group-item list-group-item-action">Reports</a>
    @endif

    <!-- Logout -->
    <a href="{{ route('logout') }}" class="list-group-item list-group-item-action"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
      @csrf
    </form>
  </div>
</div>
