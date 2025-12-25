<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="stylex.css">
  <title>First Aid Emergency Response Search</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 20px;
      padding: 0;
      box-sizing: border-box;
    }
    h1 {
      text-align: center;
      font-size: 2rem;
      margin-bottom: 20px;
    }
    .search-container {
      display: flex;
      align-items: center;
      margin-bottom: 20px;
    }
    #searchBar {
      flex: 1;
      padding: 10px;
      font-size: 16px;
      box-sizing: border-box;
    }
    .voice-search-btn {
      background-color: #007bff;
      color: white;
      border: none;
      padding: 10px 15px;
      margin-left: 5px;
      border-radius: 5px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .voice-search-btn:hover {
      background-color: #0056b3;
    }
    .voice-search-btn.listening {
      background-color: #dc3545;
      animation: pulse 1.5s infinite;
    }
    .voice-search-btn .mic-icon {
      display: inline;
    }
    .voice-search-btn .stop-icon {
      display: none;
    }
    .voice-search-btn.listening .mic-icon {
      display: none;
    }
    .voice-search-btn.listening .stop-icon {
      display: inline;
    }
    .voice-status {
      margin-left: 10px;
      font-size: 14px;
      color: #666;
    }
    #results {
      margin-top: 20px;
    }
    .btnx {
      display: flex;
      justify-content: center;
      gap: 10px;
      margin: 10px;
    }
    .emergency {
      border: 1px solid #ccc;
      padding: 15px;
      margin-bottom: 15px;
      border-radius: 5px;
      background-color: #f9f9f9;
    }
    h3 {
      margin-top: 0;
      font-size: 1.5rem;
    }
    .close-btn, .print-btn, .listen-btn {
      padding: 10px 15px;
      font-size: 14px;
      cursor: pointer;
      border: none;
      border-radius: 5px;
      margin-bottom: 20px;
    }
    .close-btn {
      background-color: #dc3545;
      color: white;
    }
    .close-btn:hover {
      background-color: #c82333;
    }
    .print-btn {
      background-color: #28a745;
      color: white;
    }
    .print-btn:hover {
      background-color: #218838;
    }
    .listen-btn {
      background-color: #ffc107;
      color: black;
      margin-top: 10px;
      position: relative;
      overflow: hidden;
    }
    .listen-btn.pulse {
      animation: pulse 1.5s infinite;
    }
    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.05); }
      100% { transform: scale(1); }
    }
    .listen-btn:hover {
      background-color: #e0a800;
    }
    .emergency-button {
      padding: 10px 15px;
      font-size: 14px;
      cursor: pointer;
      border: none;
      border-radius: 5px;
      background-color: #007bff;
      color: white;
      margin: 5px;
      width: 100%;
      box-sizing: border-box;
    }
    .emergency-button:hover {
      background-color: #0056b3;
    }
    .emergency-image {
      max-width: 100%;
      height: auto;
      max-height: 200px;
      margin-top: 10px;
      border-radius: 5px;
      object-fit: cover;
    }
    #emergency-buttons {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-bottom: 20px;
    }
    .symptoms, .treatment {
      margin-top: 15px;
    }
    .symptoms h4, .treatment h4 {
      margin-bottom: 10px;
      font-size: 1.2rem;
    }
    .symptoms ul, .treatment ol {
      margin: 0;
      padding-left: 20px;
    }

    /* Responsive Design */
    @media (min-width: 600px) {
      h1 {
        font-size: 2.5rem;
      }
      .search-container {
        width: 60%;
        margin: 0 auto 20px;
      }
      .emergency-button {
        width: calc(50% - 10px);
      }
    }

    @media (min-width: 900px) {
      .emergency-button {
        width: calc(33.33% - 10px);
      }
    }
    
    @media (max-width: 600px) {
      .search-container {
        width: 100%;
      }
      #searchBar {
        font-size: 14px;
      }
    }
  </style>
</head>
<body>
<div class="container">
    <a href="index.php" class="back-button">← Back to Home</a>       
</div>
  
<h1>Quick Response Search</h1>
<div class="search-container">
  <input type="text" id="searchBar" placeholder="Search for emergency at home (e.g., burns, choking)...">
  <button class="voice-search-btn" id="voiceSearchBtn" title="Voice Search">
    <svg class="mic-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
      <path d="M3.5 6.5A.5.5 0 0 1 4 7v1a4 4 0 0 0 8 0V7a.5.5 0 0 1 1 0v1a5 5 0 0 1-4.5 4.975V15h3a.5.5 0 0 1 0 1h-7a.5.5 0 0 1 0-1h3v-2.025A5 5 0 0 1 3 8V7a.5.5 0 0 1 .5-.5z"/>
      <path d="M10 8a2 2 0 1 1-4 0V3a2 2 0 1 1 4 0v5zM8 0a3 3 0 0 0-3 3v5a3 3 0 0 0 6 0V3a3 3 0 0 0-3-3z"/>
    </svg>
    <svg class="stop-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
      <path d="M5 3.5h6A1.5 1.5 0 0 1 12.5 5v6a1.5 1.5 0 0 1-1.5 1.5H5A1.5 1.5 0 0 1 3.5 11V5A1.5 1.5 0 0 1 5 3.5z"/>
    </svg>
  </button>
</div>
<div class="btnx">
  <button class="close-btn" onclick="clearResults()">Clear Result</button>
  <button class="print-btn" onclick="window.print()">Print Page</button>
</div>
<div id="emergency-buttons"></div>
<div id="results"></div>

<script>
  // First aid data for all home emergencies
  const firstAidData = {
    "cuts and scrapes": {
      symptoms: `<ul><li>Bleeding</li><li>Pain</li><li>Redness or swelling</li></ul>`,
      treatment: `
        <ol>
          <li>Clean the wound with water.</li>
          <li>Apply gentle pressure with a clean cloth to stop bleeding.</li>
          <li>Apply an antibiotic ointment.</li>
          <li>Cover with a sterile bandage.</li>
          <li>Seek medical help if the cut is deep, won't stop bleeding, or shows signs of infection.</li>
        </ol>
      `,
      image: "https://img.freepik.com/premium-photo/wounds-scratches-back-small-child-close-up_157402-2649.jpg?ga=GA1.1.1123092259.1741135932&semt=ais_hybrid?w=400"
    },
    "burns": {
      symptoms: `<ul><li>Red or blistered skin</li><li>Pain or burning sensation</li><li>Swelling</li></ul>`,
      treatment: `
        <ol>
          <li>Cool the burn under cool (not cold) running water for 10-15 minutes.</li>
          <li>Cover the burn with a sterile, non-stick dressing.</li>
          <li>Do not apply ice, butter, or ointments.</li>
          <li>Seek medical attention for severe burns (large area, blistering, or charred skin).</li>
        </ol>
      `,
      image: "https://img.freepik.com/free-photo/hands-patient-suffering-from-psoriasis_23-2149329655.jpg?ga=GA1.1.1123092259.1741135932&semt=ais_hybrid?w=400"
    },
    "choking": {
      symptoms: `<ul><li>Difficulty breathing or speaking</li><li>Coughing or wheezing</li><li>Clutching the throat</li></ul>`,
      treatment: `
        <ol>
          <li>Encourage the person to cough if they can breathe.</li>
          <li>Perform the Heimlich maneuver (abdominal thrusts) if they cannot breathe or speak.</li>
          <li>Call emergency services if the obstruction is not cleared.</li>
        </ol>
      `,
      image: "https://image.shutterstock.com/image-photo/man-choking-due-lack-air-260nw-1809948649.jpg?w=400"
    },
    "poisoning": {
      symptoms: `<ul><li>Nausea or vomiting</li><li>Difficulty breathing</li><li>Confusion or dizziness</li></ul>`,
      treatment: `
        <ol>
          <li>Call poison control or emergency services immediately.</li>
          <li>Do not induce vomiting unless instructed by a professional.</li>
          <li>Provide details about the substance ingested (e.g., medication, chemicals).</li>
        </ol>
      `,
      image: "https://img.freepik.com/free-photo/hand-with-medication-dark-style_23-2151459229.jpg?ga=GA1.1.1123092259.1741135932&semt=ais_hybrid?w=400"
    },
    "fractures and sprains": {
      symptoms: `<ul><li>Pain or tenderness</li><li>Swelling or bruising</li><li>Difficulty moving the affected area</li></ul>`,
      treatment: `
        <ol>
          <li>Immobilize the injured area.</li>
          <li>Apply a cold compress to reduce swelling.</li>
          <li>Elevate the injured limb if possible.</li>
          <li>Seek medical attention for suspected fractures.</li>
        </ol>
      `,
      image: "https://img.freepik.com/free-photo/asian-woman-sitting-steps-street-holding-friend-s-ankle_1098-18650.jpg?ga=GA1.1.1123092259.1741135932&semt=ais_hybrid?w=400"
    },
    "nosebleeds": {
      symptoms: `<ul><li>Bleeding from the nose</li><li>Feeling of fluid in the throat</li></ul>`,
      treatment: `
        <ol>
          <li>Sit upright and lean slightly forward.</li>
          <li>Pinch the soft part of the nose for 10-15 minutes.</li>
          <li>Avoid tilting the head back.</li>
          <li>Seek medical help if bleeding persists for more than 20 minutes.</li>
        </ol>
      `,
      image: "https://img.freepik.com/free-photo/lifestyle-adult-with-health-problems_23-2151098590.jpg?ga=GA1.1.1123092259.1741135932&semt=ais_hybrid?w=400"
    },
    "electric shock": {
      symptoms: `<ul><li>Burns or marks on the skin</li><li>Muscle pain or contractions</li><li>Loss of consciousness</li></ul>`,
      treatment: `
        <ol>
          <li>Turn off the power source if safe to do so.</li>
          <li>Do not touch the person directly if they are still in contact with the electrical source.</li>
          <li>Call emergency services.</li>
          <li>Perform CPR if the person is unresponsive and not breathing.</li>
        </ol>
      `,
      image: "https://img.freepik.com/premium-photo/paramedic-performing-lifesaving-cpr-unconscious-person_274679-56960.jpg?ga=GA1.1.1123092259.1741135932&semt=ais_hybrid?w=400"
    },
    "heatstroke or heat exhaustion": {
      symptoms: `<ul><li>High body temperature</li><li>Confusion or dizziness</li><li>Nausea or vomiting</li></ul>`,
      treatment: `
        <ol>
          <li>Move the person to a cooler place.</li>
          <li>Apply cool, wet cloths or ice packs to the skin.</li>
          <li>Hydrate with water (if conscious).</li>
          <li>Seek medical attention if symptoms worsen (e.g., confusion, loss of consciousness).</li>
        </ol>
      `,
      image: "https://img.freepik.com/free-photo/young-depressed-adult-home_23-2149562981.jpg?ga=GA1.1.1123092259.1741135932&semt=ais_hybrid?w=400"
    },
    "allergic reactions (anaphylaxis)": {
      symptoms: `<ul><li>Swelling of the face, lips, or throat</li><li>Difficulty breathing</li><li>Rash or hives</li></ul>`,
      treatment: `
        <ol>
          <li>Administer an epinephrine auto-injector (EpiPen) if available.</li>
          <li>Call emergency services immediately.</li>
          <li>Monitor breathing and perform CPR if necessary.</li>
        </ol>
      `,
      image: "https://img.freepik.com/free-photo/closeup-shot-boy-getting-checkup-by-doctor_181624-34912.jpg?ga=GA1.1.1123092259.1741135932&semt=ais_hybrid?w=400"
    },
    "seizures": {
      symptoms: `<ul><li>Uncontrolled shaking or convulsions</li><li>Loss of consciousness</li><li>Confusion or disorientation</li></ul>`,
      treatment: `
        <ol>
          <li>Clear the area of hard or sharp objects.</li>
          <li>Do not restrain the person.</li>
          <li>Place them on their side to prevent choking.</li>
          <li>Time the seizure and call emergency services if it lasts more than 5 minutes.</li>
        </ol>
      `,
      image: "https://img.freepik.com/premium-photo/colleague-crouching-by-injured-worker-railroad-track_1048944-28579340.jpg?ga=GA1.1.1123092259.1741135932&semt=ais_hybrid?w=400"
    },
    "cardiac arrest": {
      symptoms: `<ul><li>Sudden collapse</li><li>No pulse or breathing</li><li>Loss of consciousness</li></ul>`,
      treatment: `
        <ol>
          <li>Call emergency services immediately.</li>
          <li>Begin CPR (chest compressions and rescue breaths).</li>
          <li>Use an automated external defibrillator (AED) if available.</li>
        </ol>
      `,
      image: "https://img.freepik.com/free-photo/guy-help-woman-african-girl-is-lying-unconscious-providing-first-aid-park_1157-40382.jpg?ga=GA1.1.1123092259.1741135932&semt=ais_hybrid?w=400"
    },
    "eye injuries": {
      symptoms: `<ul><li>Pain or discomfort in the eye</li><li>Redness or swelling</li><li>Blurred vision</li></ul>`,
      treatment: `
        <ol>
          <li>Rinse the eye with clean water for at least 15 minutes.</li>
          <li>Do not rub the eye.</li>
          <li>Cover the eye with a clean cloth and seek medical attention.</li>
        </ol>
      `,
      image: "https://img.freepik.com/premium-photo/swinging-flashlight-test_274689-40315.jpg?ga=GA1.1.1123092259.1741135932&semt=ais_hybrid?w=400"
    },
    "insect bites and stings": {
      symptoms: `<ul><li>Swelling or redness at the site</li><li>Pain or itching</li><li>Allergic reactions (in severe cases)</li></ul>`,
      treatment: `
        <ol>
          <li>Remove the stinger if present.</li>
          <li>Clean the area with soap and water.</li>
          <li>Apply a cold compress to reduce swelling.</li>
          <li>Monitor for signs of an allergic reaction.</li>
        </ol>
      `,
      image: "https://img.freepik.com/premium-photo/black-woman-scratching-red-spots-her-skin_116547-54295.jpg?ga=GA1.1.1123092259.1741135932&semt=ais_hybrid?w=400"
    },
    "fainting": {
      symptoms: `<ul><li>Sudden loss of consciousness</li><li>Dizziness or lightheadedness</li><li>Pale or clammy skin</li></ul>`,
      treatment: `
        <ol>
          <li>Lay the person flat on their back and elevate their legs.</li>
          <li>Loosen tight clothing.</li>
          <li>Monitor breathing and pulse.</li>
          <li>Seek medical attention if they do not regain consciousness quickly.</li>
        </ol>
      `,
      image: "https://img.freepik.com/premium-photo/young-adult-lying-floor-kitchen-after-fainting-with-concerned-friend-beside-them_1271419-13303.jpg?ga=GA1.1.1123092259.1741135932&semt=ais_hybrid?w=400"
    },
    "hypothermia": {
      symptoms: `<ul><li>Shivering</li><li>Slurred speech</li><li>Slow breathing or heart rate</li></ul>`,
      treatment: `
        <ol>
          <li>Move the person to a warm place.</li>
          <li>Remove wet clothing and cover them with blankets.</li>
          <li>Offer warm (not hot) drinks if conscious.</li>
          <li>Seek medical attention.</li>
        </ol>
      `,
      image: "https://img.freepik.com/free-photo/weak-middle-aged-ill-male-wearing-winter-hat-scarf-wrapped-plaid-drinks-tea-from-cup-isolated-olive-green-wall_141793-126333.jpg?ga=GA1.1.1123092259.1741135932&semt=ais_hybrid?w=400"
    },
    "chemical burns": {
      symptoms: `<ul><li>Redness or irritation at the site</li><li>Blisters or peeling skin</li><li>Severe pain</li></ul>`,
      treatment: `
        <ol>
          <li>Rinse the affected area with cool running water for at least 20 minutes.</li>
          <li>Remove contaminated clothing carefully.</li>
          <li>Cover the burn loosely with a sterile dressing.</li>
          <li>Seek immediate medical attention.</li>
        </ol>
      `,
      image: "https://img.freepik.com/premium-photo/skin-disorder-dry-skin-scratches-flaky-skin_1286864-621.jpg?ga=GA1.1.1123092259.1741135932&semt=ais_hybrid?w=400"
    },
    "drowning": {
      symptoms: `<ul><li>Difficulty breathing</li><li>Coughing or gasping</li><li>Unconsciousness</li></ul>`,
      treatment: `
        <ol>
          <li>Remove the person from the water.</li>
          <li>Check for breathing and pulse.</li>
          <li>Begin CPR if the person is unresponsive and not breathing.</li>
          <li>Call emergency services immediately.</li>
        </ol>
      `,
      image: "https://img.freepik.com/premium-photo/drowning-man-sea-asking-help-with-raised-arms_360066-20763.jpg?ga=GA1.1.1123092259.1741135932&semt=ais_hybrid?w=400"
    },
    "snake bites": {
      symptoms: `<ul><li>Puncture marks at the bite site</li><li>Swelling or redness</li><li>Pain or tingling</li></ul>`,
      treatment: `
        <ol>
          <li>Keep the person calm and still.</li>
          <li>Immobilize the affected limb and keep it at or below heart level.</li>
          <li>Remove tight clothing or jewelry near the bite.</li>
          <li>Seek immediate medical attention.</li>
        </ol>
      `,
      image: "https://img.freepik.com/premium-photo/snake-danger_1048944-9792204.jpg?ga=GA1.1.1123092259.1741135932&semt=ais_hybrid?w=400"

      


      
    },
    "dog bites": {
      symptoms: `<ul><li>Puncture wounds</li><li>Bleeding</li><li>Swelling or redness</li></ul>`,
      treatment: `
        <ol>
          <li>Wash the wound gently with soap and water.</li>
          <li>Apply an antibiotic ointment.</li>
          <li>Cover the wound with a sterile bandage.</li>
          <li>Seek medical attention to assess the risk of rabies or infection.</li>
        </ol>
      `,
      image: "https://image.shutterstock.com/image-photo/applying-clean-dressing-disinfected-dog-260nw-2271243865.jpg?w=400"
    },
    "head injury": {
      symptoms: `<ul><li>Headache or dizziness</li><li>Confusion or memory loss</li><li>Nausea or vomiting</li></ul>`,
      treatment: `
        <ol>
          <li>Keep the person still and avoid moving their neck.</li>
          <li>Apply a cold compress to reduce swelling.</li>
          <li>Monitor for signs of confusion, dizziness, or loss of consciousness.</li>
          <li>Seek immediate medical attention.</li>
        </ol>
      `,
      image: "https://img.freepik.com/premium-photo/swinging-flashlight-test_274689-40616.jpg?ga=GA1.1.1123092259.1741135932&semt=ais_hybrid?w=400"
    },
    "asthma attack": {
      symptoms: `<ul><li>Wheezing or coughing</li><li>Shortness of breath</li><li>Tightness in the chest</li></ul>`,
      treatment: `
        <ol>
          <li>Help the person sit upright and use their inhaler.</li>
          <li>Loosen tight clothing.</li>
          <li>Encourage slow, deep breaths.</li>
          <li>Call emergency services if symptoms do not improve.</li>
        </ol>
      `,
      image: "https://img.freepik.com/premium-photo/portrait-man-with-asthma-inhaler-his-hands-asthmatic-attack-concept-treatment-bronchial-asthma-cough-allergies-dyspnea_99433-3600.jpg?ga=GA1.1.1123092259.1741135932&semt=ais_hybrid?w=400"
    },
    "diabetic emergency": {
      symptoms: `<ul><li>Confusion or irritability</li><li>Sweating or trembling</li><li>Loss of consciousness</li></ul>`,
      treatment: `
        <ol>
          <li>If the person is conscious and able to swallow, give them a sugary drink or snack.</li>
          <li>If unconscious, do not give anything by mouth.</li>
          <li>Call emergency services immediately.</li>
        </ol>
      `,
      image: "https://img.freepik.com/free-photo/high-angle-diabetic-woman-checking-her-glucose-level_23-2150775212.jpg?ga=GA1.1.1123092259.1741135932&semt=ais_hybrid?w=400"
    },
    "shock": {
      symptoms: `<ul><li>Pale, cold, or clammy skin</li><li>Rapid breathing or pulse</li><li>Weakness or dizziness</li></ul>`,
      treatment: `
        <ol>
          <li>Lay the person flat and elevate their legs (unless injured).</li>
          <li>Keep them warm with a blanket.</li>
          <li>Do not give them food or drink.</li>
          <li>Call emergency services immediately.</li>
        </ol>
      `,
      image: "https://img.freepik.com/premium-photo/shocked-black-male-says-wow-looks-bugged-eyes-rounded-mouth-being-amazed_262388-119.jpg?ga=GA1.1.1123092259.1741135932&semt=ais_hybrid?w=400"
    }
  };

  const searchBar = document.getElementById('searchBar');
  const resultsDiv = document.getElementById('results');
  const emergencyButtonsDiv = document.getElementById('emergency-buttons');
  const voiceSearchBtn = document.getElementById('voiceSearchBtn');

  // Search functionality
  searchBar.addEventListener('input', function() {
    const query = searchBar.value.toLowerCase().trim();
    emergencyButtonsDiv.innerHTML = '';

    if (query === "") {
      return;
    }

    for (const [emergency, data] of Object.entries(firstAidData)) {
      if (emergency.includes(query)) {
        const button = document.createElement('button');
        button.className = 'emergency-button';
        button.textContent = emergency.toUpperCase();
        button.onclick = () => displayEmergency(emergency, data);
        emergencyButtonsDiv.appendChild(button);
      }
    }
  });

  // Display emergency details
  function displayEmergency(emergency, data) {
    resultsDiv.innerHTML = `
      <div class="emergency">
        <h3>${emergency.toUpperCase()}</h3>
        <img src="${data.image}" alt="${emergency}" class="emergency-image">
        <div class="symptoms">
          <h4>Symptoms:</h4>
          ${data.symptoms}
        </div>
        <div class="treatment">
          <h4>Treatment:</h4>
          ${data.treatment}
          <button class="listen-btn" onclick="toggleSpeech('${data.treatment.replace(/'/g, "\\'").replace(/\n/g, ' ')}')">Click To Listen</button>
        </div>
      </div>
    `;
  }

  // Clear results
  function clearResults() {
    resultsDiv.innerHTML = '';
    emergencyButtonsDiv.innerHTML = '';
    searchBar.value = '';
  }

  // Text-to-speech functionality
  let currentUtterance = null;

  function toggleSpeech(text) {
    if (!currentUtterance || !speechSynthesis.speaking) {
      // Start speaking
      currentUtterance = new SpeechSynthesisUtterance();
      currentUtterance.text = text.replace(/<[^>]*>/g, ''); // Remove HTML tags
      currentUtterance.rate = 1; // Speed of speech (1 is normal)
      currentUtterance.pitch = 1; // Pitch of speech (1 is normal)
      currentUtterance.volume = 1; // Volume (0 to 1)
      currentUtterance.lang = 'en-US'; // Language

      // Add pulse animation to the button
      const listenButton = document.querySelector('.listen-btn');
      listenButton.classList.add('pulse');

      // Handle end of speech
      currentUtterance.onend = () => {
        listenButton.classList.remove('pulse');
      };

      speechSynthesis.speak(currentUtterance);
    } else {
      // Pause or resume speech
      if (speechSynthesis.paused) {
        speechSynthesis.resume();
      } else {
        speechSynthesis.pause();
      }
    }
  }

  // Voice search functionality
  let recognition;
  let isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) || 
              (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);

  voiceSearchBtn.addEventListener('click', function() {
    // Check if already listening
    if (voiceSearchBtn.classList.contains('listening')) {
      stopVoiceRecognition();
      return;
    }
    
    // Check browser support
    if (!('webkitSpeechRecognition' in window) && !('SpeechRecognition' in window)) {
      showVoiceError("Speech recognition not supported in your browser. Try Chrome or Edge on Android, or Safari on iOS.");
      return;
    }
    
    // On mobile devices, we need to ensure the click event comes from user interaction
    if (isIOS) {
      // iOS requires additional user interaction to start audio
      showVoiceMessage("Tap again to start voice search...");
      // Add a one-time click handler for the second tap
      const handler = function() {
        voiceSearchBtn.removeEventListener('click', handler);
        startVoiceRecognition();
      };
      voiceSearchBtn.addEventListener('click', handler, { once: true });
      return;
    }
    
    // For non-iOS devices, proceed directly
    startVoiceRecognition();
  });
  
  function startVoiceRecognition() {
    try {
      // First check if we have microphone permissions
      if (navigator.permissions) {
        navigator.permissions.query({ name: 'microphone' }).then(permissionStatus => {
          if (permissionStatus.state === 'denied') {
            showVoiceError("Microphone access denied. Please enable microphone permissions in your browser settings.");
            return;
          }
          initializeRecognition();
        }).catch(() => {
          // If querying permissions fails, try to initialize anyway
          initializeRecognition();
        });
      } else {
        // If Permissions API is not available, try to initialize anyway
        initializeRecognition();
      }
    } catch (error) {
      showVoiceError("Failed to check microphone permissions: " + error.message);
    }
  }
  
  function initializeRecognition() {
    try {
      recognition = new (window.SpeechRecognition || window.webkitSpeechRecognition)();
      recognition.lang = 'en-US';
      recognition.interimResults = false;
      recognition.maxAlternatives = 1;
      
      voiceSearchBtn.classList.add('listening');
      showVoiceMessage("Listening... Speak now");
      
      recognition.onresult = function(event) {
        const transcript = event.results[0][0].transcript.toLowerCase();
        searchBar.value = transcript;
        showVoiceMessage("Processing...");
        
        // Trigger search after a slight delay
        setTimeout(() => {
          const inputEvent = new Event('input', { bubbles: true });
          searchBar.dispatchEvent(inputEvent);
          showVoiceMessage("");
        }, 300);
      };
      
      recognition.onerror = function(event) {
        let message = "Error occurred";
        if (event.error === 'not-allowed') {
          message = "Microphone access denied. Please allow microphone permissions in your browser settings.";
        } else if (event.error === 'no-speech') {
          message = "No speech detected. Try again.";
        } else if (event.error === 'audio-capture') {
          message = "No microphone found. Ensure a microphone is connected.";
        } else if (event.error === 'network') {
          message = "Network error occurred. Check your internet connection.";
        }
        showVoiceError(message);
      };
      
      recognition.onend = function() {
        if (voiceSearchBtn.classList.contains('listening')) {
          voiceSearchBtn.classList.remove('listening');
          showVoiceMessage("Check your network connection or Allow permissions");
        }
      };
      
      // Start recognition
      recognition.start();
    } catch (error) {
      showVoiceError("Failed to start voice recognition: " + error.message);
    }
  }
  
  function stopVoiceRecognition() {
    if (recognition) {
      recognition.stop();
    }
    voiceSearchBtn.classList.remove('listening');
    showVoiceMessage("");
  }
  
  function showVoiceMessage(message) {
    let statusElement = document.getElementById('voiceStatus');
    if (!statusElement) {
      statusElement = document.createElement('span');
      statusElement.id = 'voiceStatus';
      statusElement.className = 'voice-status';
      voiceSearchBtn.parentNode.insertBefore(statusElement, voiceSearchBtn.nextSibling);
    }
    statusElement.textContent = message;
    statusElement.style.color = '#666';
  }
  
  function showVoiceError(message) {
    showVoiceMessage(message);
    const statusElement = document.getElementById('voiceStatus');
    if (statusElement) {
      statusElement.style.color = 'red';
    }
    
    // Show error for 5 seconds then clear
    setTimeout(() => {
      if (statusElement) statusElement.textContent = '';
    }, 5000);
  }
</script>
</body>
</html>