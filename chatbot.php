<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Medical Chatbot</title>
  <style>
    .container {
      padding: 20px;
    }
    
    .back-button {
      display: inline-block;
      padding: 8px 15px;
      background: #0078d7;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      margin-bottom: 20px;
    }
    
    .back-button:hover {
      background: #005bb5;
    }
    
    .chatbot-container {
      width: 350px;
      border: 1px solid #ccc;
      border-radius: 10px;
      font-family: Arial, sans-serif;
      margin: 20px auto;
      overflow: hidden;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .chatbot-header {
      background: #0078d7;
      color: white;
      padding: 15px;
      text-align: center;
    }

    .chatbot-messages {
      height: 400px;
      padding: 10px;
      overflow-y: auto;
      background: #f9f9f9;
    }

    .message {
      margin: 10px 0;
      padding: 8px 12px;
      border-radius: 5px;
      max-width: 80%;
      word-wrap: break-word;
    }

    .user-message {
      background: #e3f2fd;
      margin-left: auto;
      text-align: right;
    }

    .bot-message {
      background: #fff;
      border: 1px solid #ddd;
    }

    .chatbot-input {
      display: flex;
      padding: 10px;
      background: #fff;
      border-top: 1px solid #ddd;
      position: relative;
    }

    #user-input {
      flex: 1;
      padding: 8px;
      border: 1px solid #ddd;
      border-radius: 5px;
    }

    #send-btn {
      margin-left: 10px;
      padding: 8px 15px;
      background: #0078d7;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    #send-btn:hover {
      background: #005bb5;
    }

    /* Emergency messages styling */
    .bot-message[data-emergency="true"] {
      background-color: #ffebee;
      border-left: 4px solid #f44336;
      font-weight: bold;
    }

    /* Search suggestions */
    .suggestions-container {
      position: absolute;
      bottom: 100%;
      left: 10px;
      right: 10px;
      background: white;
      border: 1px solid #ddd;
      border-radius: 5px;
      max-height: 150px;
      overflow-y: auto;
      z-index: 100;
      display: none;
    }

    .suggestion-item {
      padding: 8px 12px;
      cursor: pointer;
      border-bottom: 1px solid #eee;
    }

    .suggestion-item:hover {
      background-color: #f5f5f5;
    }

    .suggestion-item:last-child {
      border-bottom: none;
    }

    .suggestion-category {
      font-weight: bold;
      color: #0078d7;
      padding: 8px 12px;
      background-color: #f0f7ff;
    }

    /* Voice controls */
    .voice-controls {
      display: flex;
      align-items: center;
      padding: 10px;
      background: #f5f5f5;
      border-top: 1px solid #ddd;
    }

    #voice-toggle {
      background: #0078d7;
      color: white;
      border: none;
      border-radius: 5px;
      padding: 8px 15px;
      cursor: pointer;
      margin-right: 10px;
    }

    #voice-toggle:hover {
      background: #005bb5;
    }

    #voice-status {
      font-size: 14px;
      color: #666;
    }

    .speaking {
      background-color: #e3f2fd !important;
    }
    
    /* Voice input styling */
    #voice-input-btn {
      margin-left: 10px;
      padding: 8px;
      background: #4CAF50;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    
    #voice-input-btn:hover {
      background: #3e8e41;
    }
    
    #voice-input-btn.listening {
      background: #f44336;
      animation: pulse 1.5s infinite;
    }
    
    @keyframes pulse {
      0% {
        box-shadow: 0 0 0 0 rgba(244, 67, 54, 0.4);
      }
      70% {
        box-shadow: 0 0 0 10px rgba(244, 67, 54, 0);
      }
      100% {
        box-shadow: 0 0 0 0 rgba(244, 67, 54, 0);
      }
    }
    
    .mic-icon {
      width: 16px;
      height: 16px;
    }
  </style>
</head>
<body>
  <div class="container">
    <a href="index.php" class="back-button">← Back to Home</a>
  </div>
  
  <div class="chatbot-container">
    <div class="chatbot-header">
      <h3>First Aid Response Chatbot For Home Emergencies</h3>
    </div>
    <div class="chatbot-messages" id="chatbot-messages">
      <!-- Messages will appear here -->
    </div>
    <div class="voice-controls">
      <button id="voice-toggle">Enable Voice</button>
      <span id="voice-status">Voice is currently disabled</span>
    </div>
    <div class="chatbot-input">
      <input type="text" id="user-input" placeholder="Ask a question...">
      <button id="send-btn">Send</button>
      <button id="voice-input-btn" title="Speak your question">
        <svg class="mic-icon" viewBox="0 0 24 24">
          <path fill="currentColor" d="M12,2A3,3 0 0,1 15,5V11A3,3 0 0,1 12,14A3,3 0 0,1 9,11V5A3,3 0 0,1 12,2M19,11C19,14.53 16.39,17.44 13,17.93V21H11V17.93C7.61,17.44 5,14.53 5,11H7A5,5 0 0,0 12,16A5,5 0 0,0 17,11H19Z" />
        </svg>
      </button>
      <div class="suggestions-container" id="suggestions-container">
        <!-- Suggestions will appear here -->
      </div>
    </div>
  </div>

  <script>
document.addEventListener('DOMContentLoaded', () => {
  const messagesContainer = document.getElementById('chatbot-messages');
  const userInput = document.getElementById('user-input');
  const sendBtn = document.getElementById('send-btn');
  const suggestionsContainer = document.getElementById('suggestions-container');
  const voiceToggle = document.getElementById('voice-toggle');
  const voiceStatus = document.getElementById('voice-status');
  const voiceInputBtn = document.getElementById('voice-input-btn');

  // Voice synthesis variables
  let voiceEnabled = false;
  let speechSynthesis = window.speechSynthesis;
  let voices = [];
  let currentUtterance = null;
  
  // Speech recognition variables
  let recognition = null;
  let isListening = false;

  // Check for speech recognition support
  const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
  const isSpeechRecognitionSupported = SpeechRecognition != null;

  // Initialize speech recognition
  function initSpeechRecognition() {
    if (!isSpeechRecognitionSupported) {
      voiceInputBtn.style.display = 'none';
      console.warn('Speech recognition not supported in this browser');
      return;
    }
    
    recognition = new SpeechRecognition();
    recognition.continuous = false;
    recognition.interimResults = false;
    recognition.lang = 'en-US';
    
    recognition.onstart = function() {
      isListening = true;
      voiceInputBtn.classList.add('listening');
      voiceStatus.textContent = voiceEnabled ? 'Listening... Speak now' : 'Voice input active (output disabled)';
    };
    
    recognition.onend = function() {
      isListening = false;
      voiceInputBtn.classList.remove('listening');
      updateVoiceStatus();
    };
    
    recognition.onerror = function(event) {
      isListening = false;
      voiceInputBtn.classList.remove('listening');
      updateVoiceStatus();
      console.error('Speech recognition error', event.error);
      
      let errorMessage = 'Error: ' + event.error;
      if (event.error === 'not-allowed') {
        errorMessage = 'Microphone access denied. Please allow microphone access in your browser settings.';
      } else if (event.error === 'no-speech') {
        errorMessage = 'No speech detected. Please try again.';
      }
      
      addMessage(errorMessage, false);
    };
    
    recognition.onresult = function(event) {
      const transcript = event.results[0][0].transcript;
      userInput.value = transcript;
      handleInput();
    };
  }

  // Initialize speech synthesis
  function initSpeechSynthesis() {
    // Load available voices
    voices = speechSynthesis.getVoices();
    
    // Some browsers need this event listener to load voices
    speechSynthesis.onvoiceschanged = function() {
      voices = speechSynthesis.getVoices();
    };
  }

  // Speak a message
  function speakMessage(text) {
    if (!voiceEnabled || !speechSynthesis) return;
    
    // Cancel any current speech
    if (currentUtterance) {
      speechSynthesis.cancel();
    }
    
    const utterance = new SpeechSynthesisUtterance(text);
    
    // Find a suitable voice (prefer female voices for this use case)
    const preferredVoice = voices.find(voice => 
      voice.name.includes('Female') || voice.name.includes('female') || 
      voice.name.includes('Microsoft Zira') || voice.name.includes('Google UK English Female')
    );
    
    if (preferredVoice) {
      utterance.voice = preferredVoice;
    } else if (voices.length > 0) {
      // Fallback to first available voice
      utterance.voice = voices[0];
    }
    
    // Set appropriate rate and pitch for medical information
    utterance.rate = 0.95;
    utterance.pitch = 1.0;
    
    // Highlight the message being spoken
    const messages = document.querySelectorAll('.bot-message');
    const lastMessage = messages[messages.length - 1];
    if (lastMessage) {
      lastMessage.classList.add('speaking');
    }
    
    utterance.onend = function() {
      if (lastMessage) {
        lastMessage.classList.remove('speaking');
      }
      currentUtterance = null;
    };
    
    currentUtterance = utterance;
    speechSynthesis.speak(utterance);
  }

  // Update voice status text
  function updateVoiceStatus() {
    if (isListening) return;
    
    if (voiceEnabled) {
      voiceStatus.textContent = 'Voice is currently enabled';
    } else {
      voiceStatus.textContent = 'Voice is currently disabled';
    }
  }

  // Toggle voice on/off
  function toggleVoice() {
    voiceEnabled = !voiceEnabled;
    
    if (voiceEnabled) {
      voiceToggle.textContent = 'Disable Voice';
      initSpeechSynthesis();
      // Speak a test message when first enabled
      setTimeout(() => {
        speakMessage("Voice assistance is now enabled. How can I help you?");
      }, 300);
    } else {
      voiceToggle.textContent = 'Enable Voice';
      if (currentUtterance) {
        speechSynthesis.cancel();
      }
    }
    
    updateVoiceStatus();
  }

  // Toggle voice input
  function toggleVoiceInput() {
    if (!isSpeechRecognitionSupported) return;
    
    if (isListening) {
      recognition.stop();
    } else {
      try {
        recognition.start();
      } catch (err) {
        console.error('Speech recognition start failed:', err);
        addMessage("Error starting voice input. Please try again.", false);
      }
    }
  }

  // All available topics categorized
  const allTopics = {
    "Emergency Conditions": [
      "heart attack", "choking", "severe bleeding", "burn", 
      "poisoning", "stroke", "broken bone", "allergic reaction",
      "seizure", "unconscious", "drowning", "electric shock",
      "heat stroke", "hypothermia", "snake bite", "head injury",
      "eye injury", "asthma attack", "diabetic emergency"
    ],
    "Common Symptoms": [
      "fever", "headache", "cough", "sore throat",
      "stomach pain", "rash", "fatigue", "dizziness"
    ],
    "First Aid Topics": [
      "CPR", "bandaging", "splinting", "recovery position",
      "treating cuts", "treating burns", "treating sprains"
    ],
    "General Health": [
      "nutrition advice", "exercise tips", "sleep problems",
      "stress management", "weight loss", "healthy diet"
    ]
  };

  // Predefined Q&A including emergency conditions
  const responses = {
    "hello": "Hello! How can I assist you today?",
    "what are the types of diabetes": "The main types are Type 1 (autoimmune), Type 2 (insulin resistance), and Gestational (during pregnancy).",
    "symptoms of heart disease": "Common symptoms include chest pain, shortness of breath, and fatigue.",
    
    // Emergency conditions and first aid guidance
    "heart attack": "🚨 HEART ATTACK EMERGENCY: Have the person sit down, rest, and chew an aspirin if available. Loosen tight clothing. Call emergency services immediately.",
    "choking": "🚨 CHOKING EMERGENCY: If conscious, perform Heimlich maneuver. If unconscious, begin CPR. Call emergency services.",
    "severe bleeding": "🚨 BLEEDING EMERGENCY: Apply direct pressure with a clean cloth. Elevate the wound if possible. Call emergency services if bleeding doesn't stop.",
    "burn": "For minor burns: Cool with running water for 10-15 mins. For severe burns: 🚨 Call emergency services. Don't remove stuck clothing, cover loosely with clean cloth.",
    "poisoning": "🚨 POISON EMERGENCY: Call Poison Control (1-800-222-1222) or 911. Don't induce vomiting unless instructed.",
    "stroke": "🚨 STROKE EMERGENCY (Remember FAST: Face drooping, Arm weakness, Speech difficulty, Call emergency services in you area.",
    "broken bone": "Immobilize the area. Apply ice wrapped in cloth. For severe breaks with deformity or open wound: 🚨 Call emergency services.",
    "allergic reaction": "For mild reactions: Antihistamines may help. For difficulty breathing/swelling: 🚨 Use epinephrine if available and call emergency services.",
    "seizure": "Clear area of hard objects. Don't restrain. Time the seizure. 🚨 Call emergency services if lasts >5 mins, repeats, or if injured/unconscious after.",
    "unconscious": "🚨 Check for breathing. If not breathing, begin CPR. If breathing, place in recovery position. Call emergency services.",
    "drowning": "🚨 Begin CPR if trained. Don't attempt to drain lungs. Keep person warm. Call emergency services.",
    "electric shock": "🚨 Turn off power source before touching victim. Call emergency services. Check breathing and pulse, begin CPR if needed.",
    "heat stroke": "🚨 HEAT EMERGENCY: Move to cool place. Remove excess clothing. Cool with wet cloths/fanning. Call emergency services if confused or unconscious.",
    "hypothermia": "🚨 COLD EMERGENCY: Move to warm place. Remove wet clothing. Warm gradually with blankets. Avoid direct heat. Call emergency services if severe.",
    "snake bite": "Keep calm and still. Remove jewelry near bite. Position below heart level. 🚨 Call emergency services or get to hospital immediately.",
    "head injury": "For serious head trauma with confusion, vomiting, or loss of consciousness: 🚨 Stabilize neck and call emergency services.",
    "eye injury": "🚨 Don't rub the eye. For chemical exposure, flush with water for 15 minutes. For penetrating objects, don't remove. Cover both eyes and seek immediate care.",
    "asthma attack": "🚨 Help person use their inhaler. Sit them upright. Call emergency services if breathing doesn't improve or if lips turn blue.",
    "diabetic emergency": "If conscious: Give sugar (juice, candy). If unconscious: 🚨 Don't give anything by mouth, place in recovery position, call emergency services.",
    
    // Common symptoms
    "fever": "For adults: Rest and drink fluids. Seek care if fever >103°F or lasts >3 days. For infants <3 months with any fever: 🚨 Seek immediate care.",
    "headache": "Rest in quiet, dark room. Hydrate. Use OTC pain relievers if appropriate. 🚨 Seek care for sudden severe headache or with vision/speech changes.",
    "cough": "Stay hydrated. Honey may help. 🚨 Seek care if lasts >3 weeks, produces blood, or with difficulty breathing.",
    "sore throat": "Gargle warm salt water. Stay hydrated. 🚨 Seek care if severe pain, difficulty swallowing, or lasts >1 week.",
    
    // First aid topics
    "CPR": "For adults: Push hard and fast (2 inches, 100-120/min). Give 30 compressions then 2 breaths. Continue until help arrives.",
    "bandaging": "Clean wound first. Use sterile dressing. Wrap firmly but not too tight. Change daily or when wet/dirty.",
    "recovery position": "Kneel beside person. Place nearest arm at right angle. Bend far knee, roll toward you. Tilt head back to keep airway open.",
    
    // General health
    "nutrition advice": "Eat variety of fruits, vegetables, whole grains, lean proteins. Limit processed foods, sugar, excess salt.",
    "exercise tips": "Aim for 150 mins moderate activity weekly. Include strength training 2x/week. Start slow if new to exercise.",
    
    "default": "This does not exist in my database, kindly re-enter home emergency."
  };

  // Add a message to the chat
  function addMessage(text, isUser) {
    const messageDiv = document.createElement('div');
    messageDiv.classList.add('message', isUser ? 'user-message' : 'bot-message');
    
    // Check if this is an emergency response
    if (!isUser && text.includes('🚨')) {
      messageDiv.setAttribute('data-emergency', 'true');
    }
    
    messageDiv.textContent = text;
    messagesContainer.appendChild(messageDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
    
    // Speak the message if it's from the bot and voice is enabled
    if (!isUser && voiceEnabled) {
      speakMessage(text.replace('🚨', 'Emergency alert:'));
    }
  }

  // Show search suggestions
  function showSuggestions(input) {
    suggestionsContainer.innerHTML = '';
    
    if (!input) {
      suggestionsContainer.style.display = 'none';
      return;
    }
    
    input = input.toLowerCase();
    let hasSuggestions = false;
    
    // Search through all categories
    for (const category in allTopics) {
      const matchingItems = allTopics[category].filter(item => 
        item.toLowerCase().includes(input)
      );
      
      if (matchingItems.length > 0) {
        hasSuggestions = true;
        
        // Add category header
        const categoryHeader = document.createElement('div');
        categoryHeader.classList.add('suggestion-category');
        categoryHeader.textContent = category;
        suggestionsContainer.appendChild(categoryHeader);
        
        // Add matching items
        matchingItems.forEach(item => {
          const suggestionItem = document.createElement('div');
          suggestionItem.classList.add('suggestion-item');
          suggestionItem.textContent = item;
          suggestionItem.addEventListener('click', () => {
            userInput.value = item;
            suggestionsContainer.style.display = 'none';
            handleInput();
          });
          suggestionsContainer.appendChild(suggestionItem);
        });
      }
    }
    
    if (hasSuggestions) {
      suggestionsContainer.style.display = 'block';
    } else {
      suggestionsContainer.style.display = 'none';
    }
  }

  // Handle user input
  function handleInput() {
    const text = userInput.value.toLowerCase().trim();
    if (!text) return;

    addMessage(text, true);
    userInput.value = '';
    suggestionsContainer.style.display = 'none';

    // Simulate bot "typing" delay
    setTimeout(() => {
      let reply = responses.default;
      for (const key in responses) {
        if (text.includes(key)) {
          reply = responses[key];
          break;
        }
      }
      addMessage(reply, false);
    }, 500);
  }

  // Event listeners
  sendBtn.addEventListener('click', handleInput);
  userInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') handleInput();
  });
  
  userInput.addEventListener('input', (e) => {
    showSuggestions(e.target.value);
  });
  
  // Close suggestions when clicking outside
  document.addEventListener('click', (e) => {
    if (!e.target.closest('.chatbot-input')) {
      suggestionsContainer.style.display = 'none';
    }
  });

  // Voice toggle button
  voiceToggle.addEventListener('click', toggleVoice);
  
  // Voice input button
  voiceInputBtn.addEventListener('click', toggleVoiceInput);

  // Initial bot greeting
  addMessage("Hi! I'm your medical assistant. Ask me about home emergency situation and receive immediate first aid help.", false);

  // Initialize speech synthesis when the page loads
  if (speechSynthesis) {
    // Some browsers need a short delay before voices are available
    setTimeout(initSpeechSynthesis, 500);
  }
  
  // Initialize speech recognition
  initSpeechRecognition();
});
  </script>
</body>
</html>