<h1>Mini Event Registration Portal</h1>
<p>Cổng đăng ký tham gia sự kiện nhỏ - demo Secure Form, Validation + PRG, Anti-spam, Login/Session.</p>

<div class="grid">
    <div class="card">
        <h2>Secure Form</h2>
        <p>Đọc input bằng POST, trim dữ liệu, escape output khi hiển thị (chống XSS).</p>
    </div>
    <div class="card">
        <h2>Validation + PRG</h2>
        <p>Validate server-side, hiển thị lỗi đúng field, giữ dữ liệu cũ, redirect sau POST để tránh submit trùng.</p>
    </div>
    <div class="card">
        <h2>Anti-spam</h2>
        <p>Honeypot field ẩn và rate limit theo session (không cho gửi liên tiếp dưới 5 giây).</p>
    </div>
    <div class="card">
        <h2>Login / Session</h2>
        <p>Cookie flags HttpOnly/SameSite/Secure, session_regenerate_id sau login, timeout, logout sạch.</p>
    </div>
</div>

<div class="card">
    <h2>Các route chính</h2>
    <ul>
        <li><a href="/events">GET /events</a> - danh sách đăng ký tham gia sự kiện</li>
        <li><a href="/events/create">GET /events/create</a> - form đăng ký tham gia sự kiện</li>
        <li>POST /events - xử lý đăng ký</li>
        <li><a href="/login">GET /login</a> - đăng nhập</li>
        <li><a href="/dashboard">GET /dashboard</a> - dashboard (yêu cầu đăng nhập)</li>
        <li><a href="/session-demo">GET /session-demo</a> - thông tin session (debug)</li>
    </ul>
</div>
