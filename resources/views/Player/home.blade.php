<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="{{ asset('assets/BLCLogoCircle.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BLC Delivery | Player</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div class="player-home-shell">
    <aside class="player-home-sidebar" aria-label="Player dashboard sidebar">
        <a class="player-home-brand" href="/homePlayer" aria-label="BLC Delivery Player Dashboard">
            <span class="player-home-brand-icon" aria-hidden="true">
                <svg viewBox="0 0 64 48"><path d="M4 8h34a4 4 0 0 1 4 4v4h9l9 10v12a3 3 0 0 1-3 3h-4a8 8 0 0 1-16 0H26a8 8 0 0 1-16 0H7a3 3 0 0 1-3-3V8Zm38 12v10h13v-2l-7-8h-6ZM18 44a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm27 0a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/><path d="M10 15h22v4H10zm0 8h17v4H10z" class="player-home-brand-mark"/></svg>
            </span>
            <span class="player-home-brand-copy"><strong>BLC Delivery</strong><small>PLAYER DASHBOARD</small></span>
        </a>

        <div class="player-home-timestamp" aria-label="Tanggal dan waktu saat ini">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a9 9 0 1 0 9 9h-2a7 7 0 1 1-2.05-4.95L14 10h7V3l-2.63 2.63A8.96 8.96 0 0 0 12 3Zm-1 4v6l5 3 .99-1.66L13 12V7h-2Z"/></svg>
            <time id="player-home-timestamp" datetime=""></time>
        </div>

        <a class="player-home-logout" href="/logoutPlayer"><i class="fas fa-sign-out-alt" aria-hidden="true"></i><span>Logout</span></a>
    </aside>

<main class="join-lobby-container">
    <div class="lobby-card">
        <h2 class="lobby-title">Join Room</h2>
        
        @if (session()->has('error'))
            <div class="alert alert-danger fade show">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        @if (session()->has('success'))
            <div class="alert alert-success fade show">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        <form action="/joinRoom" method="POST" id="joinForm">
            @csrf
            <div class="room-code-group">
                <label for="roomCode">Enter Room Code</label>
                <input type="text" 
                       class="room-code-input" 
                       name="roomCode" 
                       id="roomCode" 
                       maxlength="3" 
                       placeholder="XXX"
                       autocomplete="off">
                <div class="room-code-helper">Enter 3-digit room code</div>
            </div>

            <button type="submit" class="join-button">
                <i class="fas fa-sign-in-alt"></i>
                Join Room
            </button>
        </form>
    </div>
</main>
</div>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
}

body {
    margin: 0;
    padding: 0;
}

.player-home-shell { display:flex; min-height:100vh; }
.player-home-sidebar { position:sticky; top:0; display:flex; flex:0 0 260px; flex-direction:column; min-height:100vh; padding:1.25rem .9rem; background:#fff; border-right:1px solid #e2e8f0; box-shadow:4px 0 16px rgba(15,23,42,.06); z-index:2; }
.player-home-brand { display:flex; align-items:center; gap:.75rem; min-height:4.3rem; padding:.25rem .4rem 1rem; border-bottom:1px solid #e2e8f0; text-decoration:none; }
.player-home-brand-icon { display:grid; place-items:center; width:2.8rem; height:2.8rem; flex:none; color:#3b82f6; filter:drop-shadow(0 3px 5px rgba(34,211,238,.28)); transform:rotate(-8deg); transition:transform .2s ease; }
.player-home-brand:hover .player-home-brand-icon { transform:rotate(-8deg) translateY(-2px) scale(1.06); }
.player-home-brand-icon svg { display:block; width:100%; height:100%; fill:currentColor; }
.player-home-brand-icon .player-home-brand-mark { fill:#06b6d4; }
.player-home-brand-copy { display:flex; flex-direction:column; line-height:1.1; }
.player-home-brand-copy strong { font-size:1.25rem; font-weight:800; letter-spacing:-.03em; background:linear-gradient(90deg,#3b82f6,#06b6d4,#2563eb); -webkit-background-clip:text; background-clip:text; color:transparent; }
.player-home-brand-copy small { margin-top:.3rem; color:#64748b; font-size:.59rem; font-weight:700; letter-spacing:.15em; }
.player-home-timestamp { display:flex; align-items:center; gap:.55rem; margin:.9rem .15rem; padding:.65rem .7rem; border:1px solid #dbeafe; border-radius:.65rem; color:#334155; background:#f1f5f9; font-size:.76rem; font-weight:500; font-variant-numeric:tabular-nums; white-space:nowrap; }
.player-home-timestamp svg { width:1rem; height:1rem; flex:none; fill:#2563eb; }
.player-home-logout { display:flex; align-items:center; gap:.65rem; margin-top:auto; padding:.75rem .7rem; border-radius:.6rem; color:#475569; font-size:.9rem; text-decoration:none; }
.player-home-logout:hover { background:#eff6ff; color:#2563eb; }

.join-lobby-container {
    flex:1;
    min-width:0;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    padding: 20px;
}

.lobby-card {
    background: white;
    padding: 2.5rem;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 400px;
    animation: fadeIn 0.5s ease-out;
}

.lobby-title {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 2rem;
    font-size: 2rem;
    font-weight: 600;
}

.room-code-group {
    margin-bottom: 2rem;
}

.room-code-group label {
    display: block;
    margin-bottom: 0.5rem;
    color: #2c3e50;
    font-weight: 500;
}

.room-code-input {
    width: 100%;
    padding: 1rem;
    font-size: 1.5rem;
    text-align: center;
    letter-spacing: 0.5rem;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    transition: all 0.3s ease;
    text-transform: uppercase;
}

.room-code-input:focus {
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
    outline: none;
}

.room-code-helper {
    font-size: 0.875rem;
    color: #666;
    margin-top: 0.5rem;
    text-align: center;
}

.join-button {
    width: 100%;
    padding: 1rem;
    background: #3498db;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.join-button:hover {
    background: #2980b9;
    transform: translateY(-2px);
}

.join-button:active {
    transform: translateY(0);
}

.create-room-link {
    margin-top: 1.5rem;
    text-align: center;
    color: #666;
}

.create-room-link a {
    color: #3498db;
    text-decoration: none;
    font-weight: 500;
    margin-left: 0.5rem;
}

.create-room-link a:hover {
    text-decoration: underline;
}

.alert {
    padding: 1rem;
    margin-bottom: 1.5rem;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.alert-danger {
    background-color: #fff5f5;
    color: #dc3545;
    border: 1px solid #ffebeb;
}

.alert-success {
    background-color: #f0fff4;
    color: #28a745;
    border: 1px solid #ebfff0;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (max-width: 640px) {
    .player-home-shell { display:block; }
    .player-home-sidebar { position:relative; flex-direction:row; align-items:center; justify-content:space-between; width:100%; min-height:0; padding:.5rem .8rem; border-right:0; border-bottom:1px solid #e2e8f0; }
    .player-home-brand { min-height:0; padding:.2rem 0; border:0; }
    .player-home-brand-icon { width:2.35rem; height:2.35rem; }
    .player-home-brand-copy strong { font-size:1.05rem; }
    .player-home-brand-copy small { font-size:.52rem; }
    .player-home-timestamp { margin:0 .5rem; padding:.5rem; font-size:.68rem; }
    .player-home-logout { margin:0; padding:.6rem; }
    .player-home-logout span { display:none; }
    .join-lobby-container { min-height:calc(100vh - 4rem); }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const timestamp = document.getElementById('player-home-timestamp');
    const updateTimestamp = () => {
        const now = new Date();
        timestamp.dateTime = now.toISOString();
        timestamp.textContent = new Intl.DateTimeFormat('id-ID', {
            dateStyle: 'medium', timeStyle: 'medium'
        }).format(now);
    };
    updateTimestamp();
    window.setInterval(updateTimestamp, 1000);

    const joinForm = document.getElementById('joinForm');
    const roomCodeInput = document.getElementById('roomCode');

    // Auto-format room code input
    roomCodeInput.addEventListener('input', function(e) {
        this.value = this.value.replace(/[^A-Za-z0-9]/g, '').toUpperCase();
    });

    joinForm.addEventListener('submit', function(e) {
        e.preventDefault();

        if (roomCodeInput.value.length !== 3) {
            Swal.fire({
                title: 'Invalid Code',
                text: 'Please enter a valid 3-digit room code',
                icon: 'error',
                confirmButtonColor: '#3498db'
            });
            return;
        }

        Swal.fire({
            title: 'Joining Room',
            text: 'Please wait...',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        setTimeout(() => {
            joinForm.submit();
        }, 500);
    });
});
</script>
</body>
</html> 
