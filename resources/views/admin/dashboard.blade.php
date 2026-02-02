<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h2 class="text-3xl font-bold text-gray-800 mb-2">👨‍💼 Admin Dashboard</h2>
                    <p class="text-gray-600">Manage all users and monitor subscription status</p>
                </div>
            </div>

            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
                    <span class="block sm:inline">✅ {{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
                    <span class="block sm:inline">❌ {{ session('error') }}</span>
                </div>
            @endif

            <!-- Filter Buttons -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('admin.dashboard') }}" 
                           class="px-6 py-2 rounded-lg font-semibold transition {{ !request('status') ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                            📊 All Users ({{ $totalUsers }})
                        </a>
                        <a href="{{ route('admin.dashboard', ['status' => 'active']) }}" 
                           class="px-6 py-2 rounded-lg font-semibold transition {{ request('status') === 'active' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                            ✅ Active ({{ $activeCount }})
                        </a>
                        <a href="{{ route('admin.dashboard', ['status' => 'expired']) }}" 
                           class="px-6 py-2 rounded-lg font-semibold transition {{ request('status') === 'expired' ? 'bg-red-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                            ❌ Expired ({{ $expiredCount }})
                        </a>
                        <a href="{{ route('admin.dashboard', ['status' => 'no_subscription']) }}" 
                           class="px-6 py-2 rounded-lg font-semibold transition {{ request('status') === 'no_subscription' ? 'bg-gray-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                            ⚪ No Subscription ({{ $noSubscriptionCount }})
                        </a>
                    </div>
                </div>
            </div>

            <!-- Users Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100 border-b-2 border-gray-200">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">User</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Contact</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Subscription</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Receipt</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($users as $user)
                                @php 
                                    $sub = $user->subscriptions->first();
                                    $isActive = $sub && $sub->status === 'paid' && $sub->ends_at > now();
                                    $daysLeft = $sub ? (int) ceil(now()->diffInDays($sub->ends_at, false)) : null;
                                @endphp
                                <tr class="hover:bg-gray-50 transition">
                                    <!-- User Info -->
                                    <td class="px-4 py-4">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-12 w-12 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white font-bold text-lg">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <div class="ml-3">
                                                <p class="text-sm font-bold text-gray-900">{{ $user->name }}</p>
                                                <p class="text-xs text-gray-500">ID: {{ $user->id }}</p>
                                                <div class="flex items-center gap-2 mt-1">
                                                    @if($user->profile_visible)
                                                        <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded">👁️ Visible</span>
                                                    @else
                                                        <span class="text-xs bg-gray-100 text-gray-700 px-2 py-0.5 rounded">🚫 Hidden</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Contact -->
                                    <td class="px-4 py-4">
                                        <div class="text-sm">
                                            <p class="text-gray-900">📧 {{ $user->email }}</p>
                                            <p class="text-gray-600 font-mono">📱 {{ $user->phone ?? 'N/A' }}</p>
                                        </div>
                                    </td>

                                    <!-- Status -->
                                    <td class="px-4 py-4">
                                        @if($isActive)
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                ✅ Active
                                            </span>
                                        @elseif($sub && $sub->ends_at <= now())
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                                ❌ Expired
                                            </span>
                                        @else
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                                ⚪ No Subscription
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Subscription Details -->
                                    <td class="px-4 py-4">
                                        @if($sub)
                                            <div class="text-sm">
                                                <p class="font-semibold text-gray-900">KES {{ number_format($sub->amount, 2) }}</p>
                                                <p class="text-xs text-gray-600">Expires: {{ $sub->ends_at->format('M d, Y') }}</p>
                                                @if($daysLeft !== null)
                                                    @if($daysLeft > 0)
                                                        <p class="text-xs font-bold text-green-600">⏳ {{ $daysLeft }} days left</p>
                                                    @elseif($daysLeft === 0)
                                                        <p class="text-xs font-bold text-orange-600">⏰ Expires today</p>
                                                    @else
                                                        <p class="text-xs font-bold text-red-600">🚫 {{ abs($daysLeft) }}d ago</p>
                                                    @endif
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-gray-400 text-sm">No subscription</span>
                                        @endif
                                    </td>

                                    <!-- Receipt -->
                                    <td class="px-4 py-4 text-sm">
                                        @if($sub && $sub->mpesa_receipt)
                                            <span class="font-mono text-xs bg-blue-50 text-blue-700 px-2 py-1 rounded border border-blue-200">
                                                {{ $sub->mpesa_receipt }}
                                            </span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-4 py-4">
                                        <div class="flex flex-col gap-2">
                                            @if($sub)
                                                <!-- Update Status -->
                                                <form method="POST" action="{{ route('admin.subscription.update', $sub) }}" class="flex items-center gap-1">
                                                    @csrf
                                                    <select name="status" class="border border-gray-300 rounded px-2 py-1 text-xs focus:ring-blue-500 focus:border-blue-500">
                                                        <option value="paid" @if($sub->status=='paid') selected @endif>✅ Paid</option>
                                                        <option value="expired" @if($sub->status=='expired') selected @endif>❌ Expired</option>
                                                    </select>
                                                    <button type="submit" class="px-2 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700 transition">
                                                        Update
                                                    </button>
                                                </form>

                                                <!-- Extend Subscription -->
                                                <form method="POST" action="{{ route('admin.subscription.extend', $sub) }}" class="flex items-center gap-1">
                                                    @csrf
                                                    <input type="number" name="days" placeholder="Days" min="1" max="365" class="border border-gray-300 rounded px-2 py-1 text-xs w-20 focus:ring-green-500 focus:border-green-500" required>
                                                    <button type="submit" class="px-2 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700 transition">
                                                        ➕ Extend
                                                    </button>
                                                </form>
                                            @else
                                                <!-- Activate Subscription -->
                                                <form method="POST" action="{{ route('admin.user.activate', $user) }}">
                                                    @csrf
                                                    <button type="submit" class="w-full px-3 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700 transition">
                                                        🚀 Activate (7d)
                                                    </button>
                                                </form>
                                            @endif

                                            <!-- Toggle Visibility -->
                                            <form method="POST" action="{{ route('admin.user.toggle-visibility', $user) }}">
                                                @csrf
                                                <button type="submit" class="w-full px-3 py-1 {{ $user->profile_visible ? 'bg-yellow-600 hover:bg-yellow-700' : 'bg-indigo-600 hover:bg-indigo-700' }} text-white text-xs rounded transition">
                                                    {{ $user->profile_visible ? '🚫 Hide' : '👁️ Show' }} Profile
                                                </button>
                                            </form>

                                            <!-- Delete User -->
                                            @if($user->id !== auth()->id())
                                                <form method="POST" action="{{ route('admin.user.delete', $user) }}" onsubmit="return confirm('Are you sure you want to delete {{ $user->name }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="w-full px-3 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-700 transition">
                                                        🗑️ Delete User
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                        <div class="text-4xl mb-2">📭</div>
                                        <p>No users found</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Summary Stats 
            <div class="mt-6 grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="text-blue-600 text-2xl font-bold">{{ $totalUsers }}</div>
                    <div class="text-blue-800 text-sm font-medium">Total Users</div>
                </div>
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="text-green-600 text-2xl font-bold">{{ $activeCount }}</div>
                    <div class="text-green-800 text-sm font-medium">Active Subscriptions</div>
                </div>
                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="text-red-600 text-2xl font-bold">{{ $expiredCount }}</div>
                    <div class="text-red-800 text-sm font-medium">Expired Subscriptions</div>
                </div>
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <div class="text-gray-600 text-2xl font-bold">{{ $noSubscriptionCount }}</div>
                    <div class="text-gray-800 text-sm font-medium">No Subscription</div>
                </div>
            </div>
-->
        </div>
    </div>
</x-app-layout>