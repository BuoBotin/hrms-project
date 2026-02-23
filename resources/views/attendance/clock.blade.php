@extends('layouts.app')

@section('title', 'Clock In/Out - HRMS')
@section('page-title', 'Attendance Clock')

@section('content')
<div class="max-w-3xl mx-auto space-y-6" x-data="attendanceClock()">
    <!-- Live Clock Display -->
    <x-card>
        <div class="text-center py-8">
            <p class="text-sm text-gray-500 mb-2">Current Time</p>
            <div class="text-6xl font-bold text-gray-800 font-mono" x-text="currentTime"></div>
            <p class="text-lg text-gray-600 mt-2" x-text="currentDate"></p>
        </div>
    </x-card>

    <!-- Today's Status -->
    <x-card>
        <div class="text-center py-8">
            @if($todayAttendance && $todayAttendance->clock_in && !$todayAttendance->clock_out)
                <!-- Clocked In State -->
                <div class="inline-flex items-center justify-center w-32 h-32 rounded-full bg-green-100 mb-6 animate-pulse">
                    <svg class="w-16 h-16 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">You're Clocked In</h3>
                <p class="text-gray-600 mb-2">Started at <span class="font-semibold">{{ \Carbon\Carbon::parse($todayAttendance->clock_in)->format('h:i A') }}</span></p>
                <p class="text-sm text-gray-500 mb-6">IP Address: {{ $todayAttendance->clock_in_ip ?? 'N/A' }}</p>
                
                @if($todayAttendance->status === 'late')
                    <div class="mb-4">
                        <x-badge color="yellow">Late Arrival</x-badge>
                    </div>
                @endif

                <button 
                    @click="clockOut()"
                    :disabled="loading"
                    class="px-8 py-4 bg-red-600 text-white rounded-lg hover:bg-red-700 font-semibold text-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed shadow-lg hover:shadow-xl"
                >
                    <span x-show="!loading">Clock Out</span>
                    <span x-show="loading">
                        <svg class="animate-spin inline h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Processing...
                    </span>
                </button>

                <!-- Work Duration Counter -->
                <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm text-gray-500">Time Worked So Far</p>
                    <p class="text-3xl font-bold text-gray-800 font-mono" x-text="workDuration"></p>
                </div>

            @elseif($todayAttendance && $todayAttendance->clock_out)
                <!-- Clocked Out State -->
                <div class="inline-flex items-center justify-center w-32 h-32 rounded-full bg-blue-100 mb-6">
                    <svg class="w-16 h-16 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Day Complete!</h3>
                
                <div class="grid grid-cols-3 gap-4 max-w-lg mx-auto mb-6">
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500">Clock In</p>
                        <p class="text-lg font-bold text-gray-800">{{ \Carbon\Carbon::parse($todayAttendance->clock_in)->format('h:i A') }}</p>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500">Clock Out</p>
                        <p class="text-lg font-bold text-gray-800">{{ \Carbon\Carbon::parse($todayAttendance->clock_out)->format('h:i A') }}</p>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500">Total Hours</p>
                        <p class="text-lg font-bold text-green-600">{{ number_format($todayAttendance->total_hours ?? 0, 2) }}h</p>
                    </div>
                </div>

                @if($todayAttendance->status === 'late')
                    <div class="mb-4">
                        <x-badge color="yellow">Late Arrival</x-badge>
                    </div>
                @endif

                <p class="text-sm text-gray-500">
                    IP Addresses: {{ $todayAttendance->clock_in_ip ?? 'N/A' }} → {{ $todayAttendance->clock_out_ip ?? 'N/A' }}
                </p>

            @else
                <!-- Not Clocked In State -->
                <div class="inline-flex items-center justify-center w-32 h-32 rounded-full bg-gray-100 mb-6">
                    <svg class="w-16 h-16 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Ready to Start Your Day?</h3>
                <p class="text-gray-600 mb-6">{{ now()->format('l, F d, Y') }}</p>

                @if($isHoliday)
                    <div class="mb-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <p class="text-yellow-800"><strong>Note:</strong> Today is a holiday. Your attendance will be marked as "Holiday".</p>
                    </div>
                @endif

                @if($onLeave)
                    <div class="mb-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <p class="text-blue-800"><strong>Note:</strong> You're on approved leave today. Clock in only if you're working.</p>
                    </div>
                @endif

                <button 
                    @click="clockIn()"
                    :disabled="loading"
                    class="px-8 py-4 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold text-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed shadow-lg hover:shadow-xl"
                >
                    <span x-show="!loading">Clock In</span>
                    <span x-show="loading">
                        <svg class="animate-spin inline h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Processing...
                    </span>
                </button>

                <p class="text-sm text-gray-500 mt-4">Expected clock-in time: 9:00 AM</p>
            @endif
        </div>
    </x-card>

    <!-- Recent Attendance History -->
    <x-card>
        <x-slot name="header">
            <h3 class="text-lg font-semibold text-gray-800">Recent Attendance</h3>
        </x-slot>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Clock In</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Clock Out</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Hours</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($recentAttendance as $attendance)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ \Carbon\Carbon::parse($attendance->date)->format('M d, Y') }}</div>
                                <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($attendance->date)->format('l') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $attendance->clock_in ? \Carbon\Carbon::parse($attendance->clock_in)->format('h:i A') : '-' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $attendance->clock_out ? \Carbon\Carbon::parse($attendance->clock_out)->format('h:i A') : '-' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium {{ $attendance->total_hours && $attendance->total_hours < 8 ? 'text-yellow-600' : 'text-gray-900' }}">
                                    {{ $attendance->total_hours ? number_format($attendance->total_hours, 2) : '-' }}h
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusColors = [
                                        'present' => 'green',
                                        'late' => 'yellow',
                                        'absent' => 'red',
                                        'half_day' => 'blue',
                                        'on_leave' => 'indigo',
                                        'holiday' => 'purple',
                                    ];
                                @endphp
                                <x-badge :color="$statusColors[$attendance->status] ?? 'gray'">
                                    {{ ucfirst(str_replace('_', ' ', $attendance->status)) }}
                                </x-badge>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">No attendance records found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</div>

@push('scripts')
<script>
function attendanceClock() {
    return {
        currentTime: '',
        currentDate: '',
        loading: false,
        clockInTime: @json($todayAttendance?->clock_in),
        workDuration: '00:00:00',
        
        init() {
            this.updateTime();
            setInterval(() => this.updateTime(), 1000);
            
            if (this.clockInTime) {
                setInterval(() => this.updateWorkDuration(), 1000);
            }
        },
        
        updateTime() {
            const now = new Date();
            this.currentTime = now.toLocaleTimeString('en-US', { 
                hour: '2-digit', 
                minute: '2-digit',
                second: '2-digit',
                hour12: true 
            });
            this.currentDate = now.toLocaleDateString('en-US', { 
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        },
        
        updateWorkDuration() {
            if (!this.clockInTime) return;
            
            const start = new Date(`1970-01-01T${this.clockInTime}Z`);
            const now = new Date();
            const diff = now - start;
            
            const hours = Math.floor(diff / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);
            
            this.workDuration = 
                String(hours).padStart(2, '0') + ':' +
                String(minutes).padStart(2, '0') + ':' +
                String(seconds).padStart(2, '0');
        },
        
        async clockIn() {
            this.loading = true;
            try {
                const response = await fetch('{{ route("attendance.clock-in") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    this.clockInTime = data.clock_in;
                    alert('✓ ' + data.message);
                    window.location.reload();
                } else {
                    alert('✗ ' + data.error);
                }
            } catch (error) {
                alert('Error: ' + error.message);
            } finally {
                this.loading = false;
            }
        },
        
        async clockOut() {
            if (!confirm('Are you sure you want to clock out for the day?')) return;
            
            this.loading = true;
            try {
                const response = await fetch('{{ route("attendance.clock-out") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    alert('✓ ' + data.message + '\nTotal hours worked: ' + data.total_hours + ' hours');
                    window.location.reload();
                } else {
                    alert('✗ ' + data.error);
                }
            } catch (error) {
                alert('Error: ' + error.message);
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
@endpush
@endsection
