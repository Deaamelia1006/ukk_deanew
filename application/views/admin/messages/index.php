<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Masuk - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .content-wrapper {
            width: 100%;
            padding: 20px;
            background: #e5ddd5;
            min-height: 100vh;
        }
        
        /* Chat Container */
        .chat-container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .chat-header {
            background: #075e54;
            color: white;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .chat-header h4 {
            margin: 0;
            font-size: 18px;
        }
        
        .stats-bar {
            background: #f0f2f5;
            padding: 15px 20px;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .stat-item {
            text-align: center;
            flex: 1;
        }
        
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #075e54;
        }
        
        .stat-label {
            font-size: 12px;
            color: #666;
        }
        
        /* Chat Messages */
        .chat-messages {
            padding: 20px;
            max-height: 500px;
            overflow-y: auto;
            background: #efeae2;
        }
        
        /* Bubble */
        .message {
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
        }
        
        .message.received {
            align-items: flex-start;
        }
        
        .message.sent {
            align-items: flex-end;
        }
        
        .bubble {
            max-width: 70%;
            padding: 10px 15px;
            border-radius: 18px;
            position: relative;
            word-wrap: break-word;
        }
        
        .message.received .bubble {
            background: white;
            color: #111;
            border-top-left-radius: 4px;
            box-shadow: 0 1px 1px rgba(0,0,0,0.05);
        }
        
        .message.sent .bubble {
            background: #dcf8c5;
            color: #111;
            border-top-right-radius: 4px;
        }
        
        .message-info {
            font-size: 11px;
            color: #888;
            margin-top: 4px;
            margin-left: 12px;
            margin-right: 12px;
        }
        
        .message-sender {
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 4px;
            color: #075e54;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 10px;
            margin-left: 10px;
        }
        
        .status-unread { background: #dc3545; color: white; }
        .status-read { background: #28a745; color: white; }
        .status-replied { background: #17a2b8; color: white; }
        
        /* Reply Form */
        .reply-form {
            padding: 20px;
            background: #f0f2f5;
            border-top: 1px solid #e0e0e0;
            display: none;
        }
        
        .reply-form.active {
            display: block;
        }
        
        .btn-reply {
            background: #075e54;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
        
        .btn-reply:hover {
            background: #054a42;
        }
        
        .btn-send {
            background: #075e54;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
        }
        
        .no-messages {
            text-align: center;
            padding: 40px;
            color: #888;
        }
        
        @media (max-width: 768px) {
            .bubble {
                max-width: 85%;
            }
            .stats-bar {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
<div class="content-wrapper">
    <div class="chat-container">
        <div class="chat-header">
            <i class="fas fa-envelope fa-2x"></i>
            <h4>Pesan Masuk</h4>
        </div>
        
        <!-- Statistik -->
        <div class="stats-bar">
            <div class="stat-item">
                <div class="stat-number"><?= isset($total_messages) ? $total_messages : 0 ?></div>
                <div class="stat-label">Total Pesan</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?= isset($unread_messages) ? $unread_messages : 0 ?></div>
                <div class="stat-label">Belum Dibaca</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?= isset($read_messages) ? $read_messages : 0 ?></div>
                <div class="stat-label">Sudah Dibaca</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?= isset($replied_messages) ? $replied_messages : 0 ?></div>
                <div class="stat-label">Sudah Dibalas</div>
            </div>
        </div>
        
        <!-- Chat Messages -->
        <div class="chat-messages" id="chatMessages">
            <?php if(isset($messages) && !empty($messages)): ?>
                <?php foreach($messages as $msg): ?>
                <div class="message received" data-id="<?= $msg->id ?>" data-email="<?= htmlspecialchars($msg->email ?? '') ?>" data-subject="<?= htmlspecialchars($msg->subject ?? '') ?>" data-message="<?= htmlspecialchars($msg->message ?? '') ?>">
                    <div class="bubble">
                        <div class="message-sender">
                            <?= htmlspecialchars($msg->name ?? '-') ?>
                            <span class="status-badge status-<?= $msg->status ?? 'unread' ?>">
                                <?= ($msg->status ?? '') == 'unread' ? 'Belum Dibaca' : (($msg->status ?? '') == 'read' ? 'Sudah Dibaca' : 'Sudah Dibalas') ?>
                            </span>
                        </div>
                        <div><?= nl2br(htmlspecialchars($msg->message ?? '')) ?></div>
                        <?php if(!empty($msg->reply)): ?>
                            <div style="margin-top: 10px; padding-top: 8px; border-top: 1px solid #ddd; font-size: 13px;">
                                <strong><i class="fas fa-reply"></i> Balasan Anda:</strong><br>
                                <?= nl2br(htmlspecialchars($msg->reply)) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="message-info">
                        <?= date('d/m/Y H:i', strtotime($msg->created_at ?? date('Y-m-d H:i:s'))) ?>
                        <button class="btn-reply" onclick="showReplyForm(this)"><i class="fas fa-reply"></i> Balas</button>
                        <button class="btn-reply btn-danger" onclick="deleteMessage(this)" style="background:#dc3545;"><i class="fas fa-trash"></i> Hapus</button>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-messages">
                    <i class="fas fa-inbox fa-4x mb-3" style="color: #ccc;"></i>
                    <p>Belum ada pesan masuk</p>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Reply Form -->
        <div class="reply-form" id="replyForm">
            <h6><i class="fas fa-reply"></i> Balas Pesan</h6>
            <input type="hidden" id="replyId">
            <div class="mb-2">
                <label>Kepada:</label>
                <input type="text" id="replyEmail" class="form-control" readonly style="background:#f5f5f5;">
            </div>
            <div class="mb-2">
                <label>Subjek:</label>
                <input type="text" id="replySubject" class="form-control" readonly style="background:#f5f5f5;">
            </div>
            <div class="mb-2">
                <label>Pesan Asli:</label>
                <textarea id="originalMessage" class="form-control" rows="2" readonly style="background:#f5f5f5;"></textarea>
            </div>
            <div class="mb-2">
                <label>Balasan Anda:</label>
                <textarea id="replyContent" class="form-control" rows="3" placeholder="Tulis balasan..."></textarea>
            </div>
            <div class="text-end">
                <button class="btn btn-secondary btn-sm" onclick="hideReplyForm()">Batal</button>
                <button class="btn btn-send btn-sm" onclick="sendReply()"><i class="fas fa-paper-plane"></i> Kirim Balasan</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
let currentMessageId = null;

function showReplyForm(btn) {
    const messageDiv = btn.closest('.message');
    currentMessageId = messageDiv.dataset.id;
    $('#replyId').val(messageDiv.dataset.id);
    $('#replyEmail').val(messageDiv.dataset.email);
    $('#replySubject').val('Re: ' + messageDiv.dataset.subject);
    $('#originalMessage').val(messageDiv.dataset.message);
    $('#replyContent').val('');
    $('#replyForm').addClass('active');
    
    // Scroll ke form
    document.getElementById('replyForm').scrollIntoView({ behavior: 'smooth' });
}

function hideReplyForm() {
    $('#replyForm').removeClass('active');
    currentMessageId = null;
}

function sendReply() {
    const replyContent = $('#replyContent').val();
    if (!replyContent.trim()) {
        alert('Balasan tidak boleh kosong!');
        return;
    }
    
    $.ajax({
        url: '<?= base_url("admin/reply_message_ajax") ?>',
        type: 'POST',
        data: {
            message_id: currentMessageId,
            reply_content: replyContent
        },
        dataType: 'json',
        success: function(response) {
            if(response.status == 'success') {
                alert('Balasan berhasil dikirim!');
                location.reload();
            } else {
                alert('Gagal: ' + (response.message || 'Terjadi kesalahan'));
            }
        },
        error: function() {
            alert('Terjadi kesalahan');
        }
    });
}

function deleteMessage(btn) {
    if (!confirm('Yakin ingin menghapus pesan ini?')) return;
    
    const messageDiv = btn.closest('.message');
    const id = messageDiv.dataset.id;
    
    $.ajax({
        url: '<?= base_url("admin/delete_message_ajax") ?>/' + id,
        type: 'POST',
        dataType: 'json',
        success: function(response) {
            if(response.status == 'success') {
                location.reload();
            } else {
                alert('Gagal menghapus pesan');
            }
        },
        error: function() {
            alert('Terjadi kesalahan');
        }
    });
}
</script>
</body>
</html>
