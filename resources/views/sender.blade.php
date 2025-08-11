<!doctype html>
<html>
<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $currentUser }}</title>

  <style>
    body{font-family:Arial;padding:20px}
    #chat{border:1px solid #ddd;height:300px;overflow:auto;padding:8px;margin-bottom:10px}
    .msg {margin:6px 0;padding:6px;border-radius:6px;max-width:70%;}
    .me {background:#dcf8c6;margin-left:auto;text-align:right;}
    .other {background:#f1f0f0;margin-right:auto;}
    .meta{font-size:11px;color:#666}
  </style>
</head>
<body>
  <h3>{{ $currentUser }}</h3>
  <div id="chat">
    @foreach($messages as $m)
      <div class="msg {{ $m->sender === $currentUser ? 'me' : 'other' }}">
        <div class="meta"><strong>{{ $m->sender }}</strong> • {{ $m->created_at->timezone('Asia/Kolkata')->toDateTimeString() }}</div>
        <div>{{ $m->message }}</div>
      </div>
    @endforeach
  </div>

  <!-- Username is fixed to "Sender" -->
  <input id="username" value="{{ $currentUser }}" readonly style="background:#eee" />
  <input id="message" placeholder="Type a message" style="width:50%" />
  <button id="sendBtn">Send</button>

  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/laravel-echo/1.15.0/echo.iife.js"></script>
  <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
  <script>
    axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').content;

    const usernameInput = document.getElementById('username');

    window.Pusher = Pusher;
    window.Echo = new Echo({
      broadcaster: 'pusher',
      key: '{{ env("PUSHER_APP_KEY") }}',
      wsHost: '{{ env("PUSHER_HOST", "127.0.0.1") }}',
      wsPort: '{{ env("PUSHER_PORT", 6001) }}',
      wssPort: '{{ env("PUSHER_PORT", 6001) }}',
      forceTLS: false,
      disableStats: true,
      enabledTransports: ['ws','wss'],
    });

    const chatBox = document.getElementById('chat');

    function appendMessage(username, message, time) {
      const me = (username === usernameInput.value.trim());
      const wrapper = document.createElement('div');
      wrapper.className = 'msg ' + (me ? 'me' : 'other');
      wrapper.innerHTML = `<div class="meta"><strong>${username}</strong> • ${time}</div><div>${message}</div>`;
      chatBox.appendChild(wrapper);
      chatBox.scrollTop = chatBox.scrollHeight;
    }

    Echo.channel('chat').listen('ChatMessage', (e) => {
      appendMessage(e.username, e.message, e.time);
    });

    document.getElementById('sendBtn').addEventListener('click', function() {
      const username = usernameInput.value.trim();
      const message = document.getElementById('message').value.trim();
      if (!message) return;

      axios.post('/send-message', { username, message })
        .then(() => { document.getElementById('message').value = ''; })
        .catch(err => console.error(err));
    });
  </script>
</body>
</html>
