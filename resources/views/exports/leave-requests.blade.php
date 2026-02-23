<table>
    <thead>
        <tr>
            <th>Employee</th>
            <th>Leave Type</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Total Days</th>
            <th>Reason</th>
            <th>Status</th>
            <th>Approved By</th>
            <th>Approved At</th>
        </tr>
    </thead>
    <tbody>
        @foreach($leaveRequests as $request)
        <tr>
            <td>{{ $request->employee->user->name }}</td>
            <td>{{ $request->leaveType->name }}</td>
            <td>{{ $request->start_date->format('M d, Y') }}</td>
            <td>{{ $request->end_date->format('M d, Y') }}</td>
            <td>{{ $request->total_days }}</td>
            <td>{{ Str::limit($request->reason, 50) }}</td>
            <td>{{ ucfirst($request->status) }}</td>
            <td>{{ $request->approvedBy?->name ?? 'N/A' }}</td>
            <td>{{ $request->approved_at?->format('M d, Y h:i A') ?? 'N/A' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
