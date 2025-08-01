// Global variables to track application state
        let currentUsername = '';
        let messageInterval;

        // Function to switch to register form
        function showRegister() {
            document.getElementById('loginSection').classList.add('hidden');
            document.getElementById('registerSection').classList.remove('hidden');
            clearErrors();
        }

        // Function to switch to login form
        function showLogin() {
            document.getElementById('registerSection').classList.add('hidden');
            document.getElementById('loginSection').classList.remove('hidden');
            clearErrors();
        }

        // Function to clear all error messages
        function clearErrors() {
            document.getElementById('loginError').textContent = '';
            document.getElementById('registerError').textContent = '';
            document.getElementById('registerSuccess').textContent = '';
        }

        // Event listener for login form submission
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const username = document.getElementById('loginUsername').value;
            const password = document.getElementById('loginPassword').value;
            
            try {
                // Send login request to server
                const response = await fetch('login.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `username=${encodeURIComponent(username)}&password=${encodeURIComponent(password)}`
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Login successful - show chat interface
                    currentUsername = username;
                    document.getElementById('currentUser').textContent = username;
                    document.getElementById('loginSection').classList.add('hidden');
                    document.getElementById('chatSection').classList.remove('hidden');
                    document.querySelector('.container').style.maxWidth = '800px';
                    
                    // Start loading messages
                    loadMessages();
                    // Set up automatic message refresh every 2 seconds
                    messageInterval = setInterval(loadMessages, 2000);
                } else {
                    // Show error message
                    document.getElementById('loginError').textContent = data.message;
                }
            } catch (error) {
                document.getElementById('loginError').textContent = 'Connection error. Please try again.';
            }
        });

        // Event listener for register form submission
        document.getElementById('registerForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const username = document.getElementById('registerUsername').value;
            const email = document.getElementById('registerEmail').value;
            const password = document.getElementById('registerPassword').value;
            
            try {
                // Send registration request to server
                const response = await fetch('register.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `username=${encodeURIComponent(username)}&email=${encodeURIComponent(email)}&password=${encodeURIComponent(password)}`
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Registration successful
                    document.getElementById('registerSuccess').textContent = 'Registration successful! You can now login.';
                    document.getElementById('registerError').textContent = '';
                    // Clear form
                    document.getElementById('registerForm').reset();
                    // Switch to login after 2 seconds
                    setTimeout(showLogin, 2000);
                } else {
                    // Show error message
                    document.getElementById('registerError').textContent = data.message;
                    document.getElementById('registerSuccess').textContent = '';
                }
            } catch (error) {
                document.getElementById('registerError').textContent = 'Connection error. Please try again.';
            }
        });

        // Function to load messages from server
        async function loadMessages() {
            try {
                const response = await fetch('get_messages.php');
                const data = await response.json();
                
                if (data.success) {
                    displayMessages(data.messages);
                }
            } catch (error) {
                console.log('Error loading messages:', error);
            }
        }

        // Function to display messages in the chat container
        function displayMessages(messages) {
            const container = document.getElementById('messagesContainer');
            container.innerHTML = '';
            
            messages.forEach(message => {
                const messageDiv = document.createElement('div');
                messageDiv.className = `message ${message.username === currentUsername ? 'own' : 'other'}`;
                
                messageDiv.innerHTML = `
                    <div class="username">${message.username}</div>
                    <div class="content">${escapeHtml(message.message)}</div>
                    <div class="timestamp">${formatTimestamp(message.created_at)}</div>
                `;
                
                container.appendChild(messageDiv);
            });
            
            // Auto-scroll to bottom
            container.scrollTop = container.scrollHeight;
        }

        // Function to send a new message
        async function sendMessage() {
            const messageInput = document.getElementById('messageInput');
            const message = messageInput.value.trim();
            
            if (message === '') return;
            
            try {
                // Send message to server
                const response = await fetch('send_message.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `username=${encodeURIComponent(currentUsername)}&message=${encodeURIComponent(message)}`
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Clear input and reload messages
                    messageInput.value = '';
                    loadMessages();
                }
            } catch (error) {
                console.log('Error sending message:', error);
            }
        }

        // Function to handle logout
        function logout() {
            // Clear message refresh interval
            if (messageInterval) {
                clearInterval(messageInterval);
            }
            
            // Reset UI to login screen
            currentUsername = '';
            document.getElementById('chatSection').classList.add('hidden');
            document.getElementById('loginSection').classList.remove('hidden');
            document.querySelector('.container').style.maxWidth = '400px';
            
            // Clear forms
            document.getElementById('loginForm').reset();
            clearErrors();
        }

        // Utility function to escape HTML to prevent XSS attacks
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Utility function to format timestamp for display
        function formatTimestamp(timestamp) {
            const date = new Date(timestamp);
            return date.toLocaleTimeString();
        }

        // Allow sending messages with Enter key
        document.getElementById('messageInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });