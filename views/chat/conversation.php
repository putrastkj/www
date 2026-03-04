<div class="h-screen flex flex-col bg-slate-50">
    <!-- Chat Header -->
    <header class="p-6 bg-white border-b border-slate-100 flex items-center space-x-4">
        <a href="javascript:history.back()" class="text-slate-400"><i class="fas fa-chevron-left"></i></a>
        <div class="w-10 h-10 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center font-bold">
            <?php echo substr($contact['full_name'], 0, 1); ?>
        </div>
        <div>
            <h3 class="font-bold text-slate-800 text-sm">
                <?php echo $contact['full_name']; ?>
            </h3>
            <p class="text-[10px] text-emerald-500 font-bold uppercase tracking-widest">Online</p>
        </div>
    </header>

    <!-- Messages Area -->
    <div class="flex-1 overflow-y-auto p-6 space-y-4" id="chat-box">
        <?php foreach ($messages as $msg): ?>
            <div class="flex <?php echo $msg['sender_id'] == $_SESSION['user_id'] ? 'justify-end' : 'justify-start'; ?>">
                <div
                    class="max-w-[80%] rounded-2xl px-4 py-3 <?php echo $msg['sender_id'] == $_SESSION['user_id'] ? 'bg-emerald-600 text-white rounded-tr-none shadow-lg shadow-emerald-100' : 'bg-white text-slate-700 rounded-tl-none border border-slate-100 shadow-sm'; ?>">
                    <?php if ($msg['message_type'] == 'text'): ?>
                        <p class="text-sm">
                            <?php echo $msg['text_content']; ?>
                        </p>
                    <?php else: ?>
                        <div class="flex items-center space-x-2">
                            <button class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center"><i
                                    class="fas fa-play text-xs"></i></button>
                            <div class="w-32 h-1 bg-white/20 rounded-full"></div>
                        </div>
                    <?php endif; ?>
                    <span class="block text-[8px] mt-1 opacity-60 text-right">
                        <?php echo date('H:i', strtotime($msg['created_at'])); ?>
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Chat Input -->
    <div class="p-4 bg-white border-t border-slate-100">
        <form action="/chat/<?php echo $contact_id; ?>" method="POST" class="flex items-center space-x-3">
            <button type="button" class="w-10 h-10 text-slate-400 hover:text-emerald-600 transition"><i
                    class="fas fa-microphone"></i></button>
            <input type="text" name="text_content" placeholder="Ketik pesan..."
                class="flex-1 bg-slate-50 border-none rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
            <input type="hidden" name="message_type" value="text">
            <button type="submit"
                class="w-10 h-10 bg-emerald-600 text-white rounded-xl shadow-lg shadow-emerald-100 flex items-center justify-center transition active:scale-90">
                <i class="fas fa-paper-plane text-xs"></i>
            </button>
        </form>
    </div>
</div>

<script>
    // Scroll to bottom
    const box = document.getElementById('chat-box');
    box.scrollTop = box.scrollHeight;
</script>