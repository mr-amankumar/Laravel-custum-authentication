<h2>Forgot Password</h2>
<form method="POST" action="{{ route('password.update') }}">
    @csrf
    <input type="text" name="name" placeholder="Name" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="New Password" required><br>
    <input type="password" name="password_confirmation" placeholder="Confirm Password" required><br>
    <button type="submit">Reset Password</button>
</form>

<a href="{{ route('login.form') }}">Back to Login</a>
