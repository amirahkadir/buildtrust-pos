<?php
// Default role & nama pengirim (bisa diatur dari halaman yang memanggil)
$bt_chat_role = $bt_chat_role ?? 'customer';
$bt_chat_name = $bt_chat_name ?? ($bt_chat_role === 'customer' ? 'Pelanggan' : 'Admin Toko');
?>

<style>
  #bt-chat-fab {
    position: fixed; bottom: 20px; right: 165px; z-index: 9998;
    background: #0f172a; color: #fff; border: none; border-radius: 999px;
    padding: 12px 18px; font-weight: 600; font-size: 14px; cursor: pointer;
    box-shadow: 0 8px 20px rgba(0,0,0,0.22); display: flex; align-items: center; gap: 8px;
  }
  #bt-chat-fab:hover { background: #1e293b; }
  #bt-chat-box {
    position: fixed; bottom: 76px; right: 20px; z-index: 9999;
    width: 340px; max-width: calc(100vw - 32px); height: 460px; max-height: 75vh;
    background: #fff; border-radius: 14px; box-shadow: 0 12px 32px rgba(0,0,0,0.24);
    border: 1px solid #e2e8f0; display: none; flex-direction: column; overflow: hidden;
    font-family: system-ui, -apple-system, sans-serif;
  }
  #bt-chat-header {
    background: #0f172a; color: #fff; padding: 12px 14px;
    display: flex; justify-content: space-between; align-items: center;
  }
  #bt-chat-header h4 { margin: 0; font-size: 14px; font-weight: 600; }
  #bt-chat-close { background: none; border: none; color: #cbd5e1; font-size: 18px; cursor: pointer; }
  #bt-chat-rooms {
    display: flex; gap: 6px; padding: 8px 10px; background: #f8fafc;
    border-bottom: 1px solid #e2e8f0; overflow-x: auto;
  }
  .bt-room-btn {
    white-space: nowrap; font-size: 12px; padding: 5px 10px; border-radius: 999px;
    border: 1px solid #cbd5e1; background: #fff; color: #334155; cursor: pointer;
  }
  .bt-room-btn.active { background: #2563eb; color: #fff; border-color: #2563eb; }
  #bt-chat-room-desc {
    font-size: 11px; color: #64748b; padding: 6px 12px; background: #f1f5f9;
    border-bottom: 1px solid #e2e8f0;
  }
  #bt-chat-messages {
    flex: 1; padding: 12px; overflow-y: auto; display: flex; flex-direction: column; gap: 8px;
    background: #ffffff;
  }
  .bt-msg {
    max-width: 82%; padding: 8px 10px; border-radius: 10px; font-size: 13px; line-height: 1.4;
    word-wrap: break-word;
  }
  .bt-msg.other { align-self: flex-start; background: #f1f5f9; color: #0f172a; }
  .bt-msg.me { align-self: flex-end; background: #2563eb; color: #fff; }
  .bt-msg-meta { font-size: 10px; opacity: 0.75; margin-bottom: 2px; font-weight: 600; }
  #bt-chat-form {
    display: flex; flex-direction: column; gap: 6px; padding: 10px;
    border-top: 1px solid #e2e8f0; background: #f8fafc;
  }
  #bt-chat-name {
    width: 100%; box-sizing: border-box; padding: 6px 8px; font-size: 12px;
    border: 1px solid #cbd5e1; border-radius: 8px;
  }
  #bt-chat-input-row { display: flex; gap: 6px; }
  #bt-chat-input {
    flex: 1; padding: 8px 10px; font-size: 13px; border: 1px solid #cbd5e1; border-radius: 8px;
  }
  #bt-chat-send {
    background: #2563eb; color: #fff; border: none; border-radius: 8px;
    padding: 0 14px; font-size: 13px; font-weight: 600; cursor: pointer;
  }
  #bt-chat-send:hover { background: #1d4ed8; }
</style>

<button id="bt-chat-fab" type="button">💬 Komunitas &amp; CS</button>

<div id="bt-chat-box">
  <div id="bt-chat-header">
    <h4>Chat BuildTrust POS</h4>
    <button id="bt-chat-close" type="button" title="Tutup">×</button>
  </div>
  <div id="bt-chat-rooms"></div>
  <div id="bt-chat-room-desc">Memuat ruang chat...</div>
  <div id="bt-chat-messages"></div>
  <form id="bt-chat-form">
    <?php if ($bt_chat_role === 'customer'): ?>
      <input type="text" id="bt-chat-name" placeholder="Nama kamu (contoh: Budi / Mandor Jaya)" value="<?= htmlspecialchars($bt_chat_name) ?>" required>
    <?php else: ?>
      <input type="hidden" id="bt-chat-name" value="<?= htmlspecialchars($bt_chat_name) ?>">
    <?php endif; ?>
    <div id="bt-chat-input-row">
      <input type="text" id="bt-chat-input" placeholder="Tulis pesan..." autocomplete="off" required>
      <button id="bt-chat-send" type="submit">Kirim</button>
    </div>
  </form>
</div>

<script>
(() => {
  const role = <?= json_encode($bt_chat_role) ?>;
  const fab = document.getElementById('bt-chat-fab');
  const box = document.getElementById('bt-chat-box');
  const closeBtn = document.getElementById('bt-chat-close');
  const roomsEl = document.getElementById('bt-chat-rooms');
  const descEl = document.getElementById('bt-chat-room-desc');
  const msgsEl = document.getElementById('bt-chat-messages');
  const form = document.getElementById('bt-chat-form');
  const nameInput = document.getElementById('bt-chat-name');
  const msgInput = document.getElementById('bt-chat-input');

  let activeRoomId = null;
  let roomsCache = [];
  let pollTimer = null;

  function escapeHtml(str) {
    return String(str).replace(/[&<>"']/g, s => ({
      '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
    }[s]));
  }

  async function loadRooms() {
    try {
      const res = await fetch('chat_api.php?action=list_rooms');
      const data = await res.json();
      if (!data.ok || !data.rooms.length) {
        descEl.textContent = 'Belum ada room chat.';
        return;
      }
      roomsCache = data.rooms;
      if (!activeRoomId) activeRoomId = roomsCache[0].id;
      renderRooms();
      loadMessages();
    } catch (e) {
      descEl.textContent = 'Gagal memuat room chat.';
    }
  }

  function renderRooms() {
    roomsEl.innerHTML = '';
    roomsCache.forEach(r => {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'bt-room-btn' + (r.id == activeRoomId ? ' active' : '');
      btn.textContent = r.name;
      btn.onclick = () => {
        activeRoomId = r.id;
        renderRooms();
        loadMessages();
      };
      roomsEl.appendChild(btn);
      if (r.id == activeRoomId) {
        descEl.textContent = r.description || r.name;
      }
    });
  }

  async function loadMessages() {
    if (!activeRoomId) return;
    try {
      const res = await fetch('chat_api.php?action=get_messages&room_id=' + encodeURIComponent(activeRoomId));
      const data = await res.json();
      if (!data.ok) return;
      const myName = (nameInput.value || '').trim().toLowerCase();
      if (!data.messages.length) {
        msgsEl.innerHTML = '<div style="text-align:center;color:#94a3b8;font-size:12px;margin-top:20px;">Belum ada pesan. Mulai obrolan dulu!</div>';
        return;
      }
      msgsEl.innerHTML = data.messages.map(m => {
        const isMe = m.sender_role === role && m.sender_name.toLowerCase() === myName;
        const badge = ['admin','owner','kasir'].includes(m.sender_role) ? ' [Toko]' : '';
        return `
          <div class="bt-msg ${isMe ? 'me' : 'other'}">
            <div class="bt-msg-meta">${escapeHtml(m.sender_name)}${badge}</div>
            <div>${escapeHtml(m.message)}</div>
          </div>
        `;
      }).join('');
      msgsEl.scrollTop = msgsEl.scrollHeight;
    } catch (e) {}
  }

  fab.onclick = () => {
    const isOpen = box.style.display === 'flex';
    box.style.display = isOpen ? 'none' : 'flex';
    if (!isOpen) {
      loadRooms();
      if (!pollTimer) pollTimer = setInterval(loadMessages, 3000);
    } else if (pollTimer) {
      clearInterval(pollTimer);
      pollTimer = null;
    }
  };

  closeBtn.onclick = () => {
    box.style.display = 'none';
    if (pollTimer) { clearInterval(pollTimer); pollTimer = null; }
  };

  form.onsubmit = async (e) => {
    e.preventDefault();
    const message = msgInput.value.trim();
    const sender_name = (nameInput.value || 'Pelanggan').trim();
    if (!message || !activeRoomId) return;

    try {
      const res = await fetch('chat_api.php?action=send_message', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          room_id: activeRoomId,
          sender_name,
          sender_role: role,
          message
        })
      });
      const data = await res.json();
      if (data.ok) {
        msgInput.value = '';
        loadMessages();
      }
    } catch (err) {}
  };
})();
</script>