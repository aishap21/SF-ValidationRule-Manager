<!DOCTYPE html>
<html>
<head><title>Salesforce Validation Rules</title></head>
<body>
    <h1>Account Validation Rules</h1>
    <table border="1" cellpadding="8">
        <tr>
            <th>Name</th>
            <th>Active</th>
            <th>Error Message</th>
            <th>Action</th>
        </tr>
        @foreach($rules as $rule)
        <tr>
            <td>{{ $rule['ValidationName'] }}</td>
            <td>{{ $rule['Active'] ? 'Yes' : 'No' }}</td>
            <td>{{ $rule['ErrorMessage'] }}</td>
            <td>
                <form method="POST" action="/validation-rules/{{ $rule['Id'] }}/toggle">
                    @csrf
                    <input type="hidden" name="active" value="{{ $rule['Active'] ? '0' : '1' }}">
                    <button type="submit">{{ $rule['Active'] ? 'Disable' : 'Enable' }}</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>