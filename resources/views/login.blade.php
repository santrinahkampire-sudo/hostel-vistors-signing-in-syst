<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign in - Hostel Visitors Sign-In</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
  <div class="login-page">

    <div class="login-side">
      <h1>Hostel Visitors Sign-In</h1>
      <p>Record every visitor at the gate, keep a secure, searchable history, and see who is inside at any time.</p>
    </div>

    <div class="login-form-side">
      <div class="login-box">
        <h2>Sign in</h2>
        <form method="POST" action="/login">
          @csrf
          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="{{ old('email') }}" required>

          <label for="password">Password</label>
          <input type="password" id="password" name="password" required>

          <p class="error">{{ $errors->first() }}</p>
          <button type="submit">Sign in</button>
        </form>
      </div>
    </div>

  </div>
</body>
</html>
