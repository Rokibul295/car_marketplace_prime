function loadChat(sellerId) {
    fetch('get_messages.php?seller_id=' + sellerId)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.text();
        })
        .then(data => {
            const chatBox = document.getElementById('chat_box');
            if (chatBox) {
                chatBox.innerHTML = data;
            }
        })
        .catch(error => {
            console.error('Error loading chat:', error);
        });
    
    // Poll every 5 seconds
    setTimeout(() => loadChat(sellerId), 5000);
}