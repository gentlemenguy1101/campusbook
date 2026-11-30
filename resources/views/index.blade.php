<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notification Center | CampusBook</title>
    <style>
        :root { --ink:#1b2a41; --muted:#5b6b82; --line:#e3e8ef; --bg:#f5f7fb; --brand:#1f4eb4; --brand-soft:#e8efff; }
        * { box-sizing: border-box; }
        body { margin:0; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; background:var(--bg); color:var(--ink); }
        header { background:#fff; border-bottom:1px solid var(--line); }
        .bar { max-width:880px; margin:0 auto; padding:14px 20px; display:flex; align-items:center; justify-content:space-between; gap:16px; }
        .brand { font-weight:700; font-size:20px; color:var(--brand); letter-spacing:.2px; }
        nav { display:flex; gap:18px; font-size:14px; color:var(--muted); align-items:center; flex-wrap:wrap; }
        nav .active { color:var(--ink); font-weight:600; }
        .badge { background:#d92d20; color:#fff; border-radius:999px; font-size:12px; padding:1px 8px; margin-left:6px; font-weight:600; }
        main { max-width:880px; margin:0 auto; padding:28px 20px 48px; }
        h1 { margin:0 0 4px; font-size:26px; }
        .sub { margin:0 0 20px; color:var(--muted); font-size:15px; }
        .tabs { display:flex; gap:8px; margin-bottom:16px; }
        .tabs a { text-decoration:none; font-size:14px; padding:7px 14px; border-radius:999px; border:1px solid var(--line); color:var(--muted); background:#fff; }
        .tabs a.on { background:var(--brand); border-color:var(--brand); color:#fff; }
        ul { list-style:none; padding:0; margin:0; display:grid; gap:10px; }
        li { background:#fff; border:1px solid var(--line); border-radius:10px; padding:14px 16px; display:grid; grid-template-columns:auto 1fr auto; gap:6px 14px; align-items:start; }
        li.unread { border-left:4px solid var(--brand); background:#fbfcff; }
        .dot { width:10px; height:10px; border-radius:50%; margin-top:6px; background:transparent; }
        li.unread .dot { background:var(--brand); }
        .chip { display:inline-block; font-size:12px; font-weight:600; padding:2px 9px; border-radius:999px; margin-bottom:4px; background:var(--brand-soft); color:var(--brand); }
        .chip.Approved { background:#e6f6ec; color:#0f7a3c; } .chip.Rejected { background:#fdeceb; color:#b42318; }
        .chip.Reminder { background:#fff4e0; color:#a35a00; } .chip.Cancelled { background:#eef0f3; color:#475467; }
        .msg { font-size:15px; line-height:1.45; }
        .time { font-size:13px; color:var(--muted); white-space:nowrap; }
        .empty { background:#fff; border:1px dashed var(--line); border-radius:10px; padding:28px; text-align:center; color:var(--muted); }
        footer { text-align:center; color:var(--muted); font-size:13px; padding:0 20px 28px; }
        @media (max-width:560px) { li { grid-template-columns:auto 1fr; } .time { grid-column:2; } }
    </style>
</head>
<body>
    <header>
        <div class="bar">
            <span class="brand">CampusBook</span>
            <nav>
                <span>Find Facilities</span>
                <span>My Bookings</span>
                <span class="active">Notifications @if ($unreadCount > 0)<span class="badge">{{ $unreadCount }}</span>@endif</span>
            </nav>
        </div>
    </header>

    <main>
        <h1>Notification Center</h1>
        <p class="sub">Updates about your booking requests and reminders. You have {{ $unreadCount }} unread notification(s).</p>

        <div class="tabs">
            <a href="{{ route('notifications.index') }}" class="{{ $filter === 'all' ? 'on' : '' }}">All</a>
            <a href="{{ route('notifications.index', ['filter' => 'unread']) }}" class="{{ $filter === 'unread' ? 'on' : '' }}">Unread</a>
        </div>

        <ul>
            @forelse ($notifications as $n)
                <li class="{{ $n['read'] ? '' : 'unread' }}">
                    <span class="dot"></span>
                    <div>
                        <span class="chip {{ $n['type'] }}">{{ $n['type'] }}</span>
                        <div class="msg">{{ $n['message'] }}</div>
                    </div>
                    <span class="time">{{ $n['time']->diffForHumans() }}</span>
                </li>
            @empty
                <li class="empty" style="display:block">No notifications yet.</li>
            @endforelse
        </ul>
    </main>

    <footer>P-13 Notification Center &middot; UC-11 Receive Notifications &middot; CampusBook, Group 1</footer>
</body>
</html>
