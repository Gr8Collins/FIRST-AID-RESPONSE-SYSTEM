<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Medical Chatbot</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="chatbot-container">
    <div class="chatbot-header">
      <h3>Medical Assistant</h3>
    </div>
    <div class="chatbot-messages" id="chatbot-messages">
      <!-- Messages will appear here -->
    </div>
    <div class="chatbot-input">
      <input type="text" id="user-input" placeholder="Ask a question...">
      <button id="send-btn">Send</button>
    </div>
  </div>
  <script>
document.addEventListener('DOMContentLoaded', () => {
  const messagesContainer = document.getElementById('chatbot-messages');
  const userInput = document.getElementById('user-input');
  const sendBtn = document.getElementById('send-btn');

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
    "stroke": "🚨 STROKE EMERGENCY (Remember FAST: Face drooping, Arm weakness, Speech difficulty, Time to Call emergency services). Call immediately.",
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
    "animal bite": "Wash wound with soap and water for 5 minutes. Apply antibiotic cream. 🚨 Seek medical care for deep wounds or unknown animal vaccination status.",
    "chemical exposure": "🚨 Remove contaminated clothing. Rinse skin with water for 15-20 minutes. For eye exposure, flush eyes while holding lids open. Call Poison Control.",
    "fainting": "Lie down with legs elevated. Loosen tight clothing. 🚨 If doesn't regain consciousness quickly, call emergency services.",
    "nosebleed": "Sit upright, lean forward. Pinch soft part of nose for 10-15 minutes. 🚨 If bleeding lasts >30 minutes or is severe, seek medical help.",
    "tooth injury": "For knocked-out tooth: Handle by crown, rinse with milk or saline, try to reinsert or store in milk. 🚨 See dentist immediately.",
    "sprain": "Follow RICE: Rest, Ice, Compression, Elevation. 🚨 Seek care if unable to bear weight or if severe swelling/pain.",
    "child fever": "For infants <3 months with fever >100.4°F: 🚨 Seek immediate medical care. For older children, monitor and use appropriate fever reducers.",
    "pregnancy emergency": "🚨 For severe abdominal pain, bleeding, decreased fetal movement, or contractions before 37 weeks: Seek immediate medical care.",
    "mental health crisis": "🚨 For suicidal thoughts or severe mental distress: Call crisis hotline (988 in US) or emergency services. Stay with the person.",
    "foreign object in ear/nose": "Don't try to remove with tools. 🚨 For batteries or sharp objects: Seek immediate medical care.",
    "severe vomiting/diarrhea": "Give small sips of clear fluids. 🚨 If signs of dehydration (dry mouth, no urine >8 hrs) or blood in vomit/stool: Seek medical care.",
    "suspected fracture": "Immobilize the area. Apply ice. 🚨 For open fractures, severe pain, or deformed limbs: Seek emergency care.",
    "suffocation": "🚨 Remove obstruction if possible. Begin CPR if not breathing. Call emergency services immediately.",
    "smoke inhalation": "🚨 Move to fresh air immediately. Call emergency services. Monitor for breathing difficulties.",
    "drug overdose": "🚨 Call emergency services immediately. If unconscious, place in recovery position. Don't induce vomiting.",
    "severe headache": "🚨 For 'worst headache ever' or with confusion/vision changes: Could indicate stroke or aneurysm - seek immediate care.",
    "dislocation": "Don't try to relocate joint. Immobilize area. Apply ice. 🚨 Seek emergency medical attention.",
    "shock": "🚨 Lie person down, elevate legs, keep warm. Call emergency services. Treat underlying cause if known.",
    
    "default": "I'm a medical chatbot. For emergencies, call your local emergency number. Ask me about conditions, symptoms, first aid, or treatments."
  };

  // Add a message to the chat
  function addMessage(text, isUser) {
    const messageDiv = document.createElement('div');
    messageDiv.classList.add('message', isUser ? 'user-message' : 'bot-message');
    messageDiv.textContent = text;
    messagesContainer.appendChild(messageDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
  }

  // Handle user input
  function handleInput() {
    const text = userInput.value.toLowerCase().trim();
    if (!text) return;

    addMessage(text, true);
    userInput.value = '';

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

  // Initial bot greeting
  addMessage("Hi! I'm your medical assistant. Ask me about health topics or emergency first aid.", false);
});
  </script>

  <style>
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
  </style>
</body>
</html>