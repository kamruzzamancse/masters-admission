<nav class="bg-gray-800 text-white w-64 min-h-screen p-4">
    <h2 class="text-xl font-bold mb-6">Dashboard</h2>

    <ul>
        @if(auth()->check() && auth()->user()->isAdmin())
            <!-- Admin Menu -->
            <li class="mb-2"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="mb-2"><a href="{{ route('admin.applications.index') }}">Applications</a></li>
            <li class="mb-2"><a href="{{ route('admin.payments.index') }}">Transactions / Payment</a></li>
            <li class="mb-2"><a href="{{ route('admin.reports') }}">Reports</a></li>
        @else
            <!-- Applicant Menu -->
            <li class="mb-2"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="mb-2"><a href="{{ route('profile') }}">Profile</a></li>
            <li class="mb-2"><a href="{{ route('application.form') }}">Application Form</a></li>
            <li class="mb-2"><a href="{{ route('payment.index') }}">Transactions / Payment</a></li>
            <li class="mb-2"><a href="{{ route('application.status') }}">Application Status</a></li>
            <li class="mb-2"><a href="{{ route('admission.card') }}">Admission Card</a></li>
            <li class="mb-2"><a href="{{ route('support') }}">Support</a></li>
        @endif

        <!-- Logout -->
        <li class="mt-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-4 py-2 bg-red-500 rounded text-white w-full text-left">
                    Logout
                </button>
            </form>
        </li>
    </ul>
</nav>
