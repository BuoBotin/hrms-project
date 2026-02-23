<table>
    <thead>
        <tr>
            <th>Employee ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Department</th>
            <th>Position</th>
            <th>Employment Type</th>
            <th>Status</th>
            <th>Hire Date</th>
            <th>Salary</th>
            <th>Manager</th>
        </tr>
    </thead>
    <tbody>
        @foreach($employees as $employee)
        <tr>
            <td>{{ $employee->employee_id }}</td>
            <td>{{ $employee->user->name }}</td>
            <td>{{ $employee->user->email }}</td>
            <td>{{ $employee->user->phone ?? 'N/A' }}</td>
            <td>{{ $employee->department?->name ?? 'N/A' }}</td>
            <td>{{ $employee->position ?? 'N/A' }}</td>
            <td>{{ ucfirst(str_replace('_', ' ', $employee->employment_type)) }}</td>
            <td>{{ ucfirst(str_replace('_', ' ', $employee->status)) }}</td>
            <td>{{ $employee->hire_date?->format('M d, Y') ?? 'N/A' }}</td>
            <td>${{ number_format($employee->salary ?? 0, 2) }}</td>
            <td>{{ $employee->manager?->name ?? 'N/A' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
