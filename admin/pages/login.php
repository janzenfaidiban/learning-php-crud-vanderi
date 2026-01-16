<h2>Login</h2>
<p>Silakan masukkan username dan password Anda untuk masuk ke sistem.</p>

<form action="index.php?page=dashboard" method="POST">
    <div style="margin-bottom: 10px;">
        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username" value="vanderi" required>
    </div>
    
    <div style="margin-bottom: 10px;">
        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" value="12345678" required>
    </div>
    
    <button type="submit" name="login">Login</button>
</form>